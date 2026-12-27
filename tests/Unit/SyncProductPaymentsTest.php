<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Utils\TransactionUtil;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Runs on an in-memory sqlite database, never on the app database.
 */
class SyncProductPaymentsTest extends TestCase
{
    private $util;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.connections.sync_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            'database.default' => 'sync_test',
        ]);
        DB::purge('sync_test');

        Schema::create('transaction_sell_lines', function (Blueprint $t) {
            $t->increments('id');
            $t->integer('transaction_id');
            $t->integer('product_id');
            $t->integer('parent_sell_line_id')->nullable();
            $t->decimal('quantity', 22, 4);
            $t->decimal('unit_price_before_discount', 22, 4);
            $t->string('line_discount_type')->nullable();
            $t->decimal('line_discount_amount', 22, 4)->default(0);
            $t->decimal('item_tax', 22, 4)->default(0);
            $t->decimal('paid_amount', 22, 4)->default(0);
            $t->timestamps();
        });
        Schema::create('transaction_payments', function (Blueprint $t) {
            $t->increments('id');
            $t->integer('transaction_id');
            $t->decimal('amount', 22, 4);
            $t->boolean('is_return')->default(0);
            $t->timestamps();
        });
        Schema::create('product_payments', function (Blueprint $t) {
            $t->increments('id');
            $t->integer('transaction_id');
            $t->integer('payment_id');
            $t->integer('product_id');
            $t->decimal('quantity', 22, 4)->default(0);
            $t->decimal('amount', 22, 4);
            $t->timestamp('created_at')->nullable();
        });

        $this->util = app(TransactionUtil::class);
    }

    private function line($id, $product_id, $qty, $price, $paid = 0, $parent = null)
    {
        DB::table('transaction_sell_lines')->insert([
            'id' => $id, 'transaction_id' => 1, 'product_id' => $product_id, 'parent_sell_line_id' => $parent,
            'quantity' => $qty, 'unit_price_before_discount' => $price, 'paid_amount' => $paid,
        ]);
    }

    private function payment($id, $amount, $is_return = 0)
    {
        DB::table('transaction_payments')->insert(['id' => $id, 'transaction_id' => 1, 'amount' => $amount, 'is_return' => $is_return]);
    }

    private function productPayment($payment_id, $product_id, $amount, $qty = 0)
    {
        DB::table('product_payments')->insert(['transaction_id' => 1, 'payment_id' => $payment_id, 'product_id' => $product_id, 'quantity' => $qty, 'amount' => $amount]);
    }

    private function paidByProduct()
    {
        return DB::table('product_payments')->groupBy('product_id')
            ->selectRaw('product_id, ROUND(SUM(amount), 2) as total')->pluck('total', 'product_id')
            ->map(function ($v) {
                return (float) $v;
            })->toArray();
    }

    private function paidAmounts()
    {
        return DB::table('transaction_sell_lines')->pluck('paid_amount', 'id')->map(function ($v) {
            return round((float) $v, 2);
        })->toArray();
    }

    /** Every payment's rows add up to it and paid_amount matches the net paid. */
    private function assertConsistent()
    {
        $net = 0;
        foreach (DB::table('transaction_payments')->get() as $p) {
            if ($p->is_return) {
                $net -= $p->amount;
                continue;
            }
            $net += $p->amount;
        }
        $rows = (float) DB::table('product_payments')->sum('amount');
        $lines = (float) DB::table('transaction_sell_lines')->whereNull('parent_sell_line_id')->sum('paid_amount');
        $this->assertEqualsWithDelta($net, $rows, 0.0001, 'product_payments must sum to net paid');
        $this->assertEqualsWithDelta($net, $lines, 0.0001, 'paid_amount must sum to net paid');
    }

    public function testInvoice60702QuantityReducedAfterPayment()
    {
        //TSH was 125 when paid, edited to 50
        $this->line(116359, 105, 50, 135, 9597.16);
        $this->line(116360, 104, 25, 190, 2701.42);
        $this->line(116361, 119, 25, 190, 2701.42);
        $this->payment(72242, 15000);
        $this->productPayment(72242, 105, 9597.16, 125);
        $this->productPayment(72242, 104, 2701.42, 25);
        $this->productPayment(72242, 119, 2701.42, 25);

        $this->util->syncProductPayments(1);

        $this->assertEquals([105 => 6750.0, 104 => 4125.0, 119 => 4125.0], $this->paidByProduct());
        $this->assertEquals([116359 => 6750.0, 116360 => 4125.0, 116361 => 4125.0], $this->paidAmounts());
        $this->assertEquals(50, (float) DB::table('product_payments')->where('product_id', 105)->value('quantity'));
        $this->assertConsistent();
    }

    public function testValidManualSplitIsKept()
    {
        //Proportional split from the manual SQL fix, already valid
        $this->line(1, 105, 50, 135, 6230.77);
        $this->line(2, 104, 25, 190, 4384.62);
        $this->line(3, 119, 25, 190, 4384.61);
        $this->payment(10, 15000);
        $this->productPayment(10, 105, 6230.77);
        $this->productPayment(10, 104, 4384.62);
        $this->productPayment(10, 119, 4384.61);

        $this->util->syncProductPayments(1);

        $this->assertEquals([105 => 6230.77, 104 => 4384.62, 119 => 4384.61], $this->paidByProduct());
        $this->assertConsistent();
    }

    public function testQuantityIncreasedKeepsRows()
    {
        $this->line(1, 1, 20, 100, 1000);
        $this->line(2, 2, 10, 100, 500);
        $this->payment(10, 1500);
        $this->productPayment(10, 1, 1000);
        $this->productPayment(10, 2, 500);

        $this->util->syncProductPayments(1);

        $this->assertEquals([1 => 1000.0, 2 => 500.0], $this->paidByProduct());
        $this->assertConsistent();
    }

    public function testRemovedProductMovesItsAmount()
    {
        //Product 3 was removed from the sale
        $this->line(1, 1, 10, 100, 500);
        $this->line(2, 2, 10, 100, 500);
        $this->payment(10, 1500);
        $this->productPayment(10, 1, 500);
        $this->productPayment(10, 2, 500);
        $this->productPayment(10, 3, 500);

        $this->util->syncProductPayments(1);

        $this->assertEquals([1 => 750.0, 2 => 750.0], $this->paidByProduct());
        $this->assertEquals(0, DB::table('product_payments')->where('product_id', 3)->count());
        $this->assertConsistent();
    }

    public function testTwoPaymentsOlderKeptFirst()
    {
        $this->line(1, 1, 10, 100);
        $this->line(2, 2, 10, 100);
        $this->payment(10, 800);
        $this->payment(11, 800);
        $this->productPayment(10, 1, 800);
        $this->productPayment(11, 1, 800);

        $this->util->syncProductPayments(1);

        $rows = DB::table('product_payments')->get();
        $this->assertEqualsWithDelta(800, $rows->where('payment_id', 10)->sum('amount'), 0.0001);
        $this->assertEqualsWithDelta(800, $rows->where('payment_id', 11)->sum('amount'), 0.0001);
        $this->assertEquals([1 => 1000.0, 2 => 600.0], $this->paidByProduct());
        $this->assertConsistent();
    }

    public function testPaymentWithoutRowsIsNotLost()
    {
        //Proportional payment from store() only incremented paid_amount
        $this->line(1, 1, 10, 100, 300);
        $this->line(2, 2, 10, 100, 300);
        $this->payment(10, 600);

        $this->util->syncProductPayments(1);

        $this->assertEquals([1 => 300.0, 2 => 300.0], $this->paidByProduct());
        $this->assertConsistent();
    }

    public function testSameProductOnSeveralLinesNotDoubleCounted()
    {
        $this->line(1, 1, 10, 100);
        $this->line(2, 1, 5, 100);
        $this->line(3, 2, 10, 100);
        $this->payment(10, 1200);
        $this->productPayment(10, 1, 1200);

        $this->util->syncProductPayments(1);

        //Product 1 can take 1500 over two lines, so the 1200 stays on it, filled in line order
        $this->assertEquals([1 => 1000.0, 2 => 200.0, 3 => 0.0], $this->paidAmounts());
        $this->assertConsistent();
    }

    public function testSaleReducedBelowPaidKeepsMoney()
    {
        $this->line(1, 1, 5, 100);
        $this->line(2, 2, 5, 100);
        $this->payment(10, 1500);
        $this->productPayment(10, 1, 1000);
        $this->productPayment(10, 2, 500);

        $this->util->syncProductPayments(1);

        $this->assertEquals([1 => 750.0, 2 => 750.0], $this->paidByProduct());
        $this->assertConsistent();
    }

    public function testReturnedChangeIsNetted()
    {
        $this->line(1, 1, 10, 100);
        $this->payment(10, 1200);
        $this->payment(11, 200, 1);
        $this->productPayment(10, 1, 1200);

        $this->util->syncProductPayments(1);

        $this->assertEquals([1 => 1000.0], $this->paidByProduct());
        $this->assertEquals([1 => 1000.0], $this->paidAmounts());
        $this->assertConsistent();
    }

    public function testNoOpEditChangesNothing()
    {
        $this->line(1, 1, 10, 100, 700);
        $this->line(2, 2, 10, 100, 300);
        $this->payment(10, 1000);
        $this->productPayment(10, 1, 700, 10);
        $this->productPayment(10, 2, 300, 10);
        $before = DB::table('product_payments')->orderBy('id')->get()->toArray();

        $this->util->syncProductPayments(1);

        $this->assertEquals($before, DB::table('product_payments')->orderBy('id')->get()->toArray());
        $this->assertEquals([1 => 700.0, 2 => 300.0], $this->paidAmounts());
    }

    public function testUnpaidSaleIsLeftAlone()
    {
        $this->line(1, 1, 10, 100);

        $this->util->syncProductPayments(1);

        $this->assertEquals(0, DB::table('product_payments')->count());
        $this->assertEquals([1 => 0.0], $this->paidAmounts());
    }
}
