<?php

namespace App\Http\Controllers;

use App\assignProduct;
use App\Employee;
use App\Product;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!auth()->user()->can('user.view') && !auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $assignedProducts = assignProduct::with('employee','product')->get();
            return DataTables::of($assignedProducts)
                ->addColumn('prod_name', function ($row) {
                    
                    return $row->product->name;
                })
                ->addColumn('emp_name', function ($row) {

                    return $row->employee->first_name.' '.$row->employee->last_name;
                })
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('assign_product.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $products= Product::forDropdown(true);
        $employees = Employee::forDropdown(true);

        return view('assign_product.create')
                    ->with(compact('products','employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        assignProduct::Create([
            'quantity'=>$request->quantity,
            'product_id'=>$request->product_id,
            'employee_id'=>$request->employee_id
        ]);

        DB::table('variation_location_details')->where('product_id',$request->product_id)->decrement('qty_available', $request->quantity);

        $output = [
            'success' => true,
            'msg' => __("office.product_assigned")
        ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\assignProduct  $assignProduct
     * @return \Illuminate\Http\Response
     */
    public function show(assignProduct $assignProduct)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\assignProduct  $assignProduct
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $products= Product::forDropdown(true);
        $employees = Employee::forDropdown(true);
        $productAssigned = assignProduct::findOrFail($id);

        return view('assign_product.edit')
                    ->with(compact('products','employees','productAssigned'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\assignProduct  $assignProduct
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {

                $assignedProduct = assignProduct::findOrFail($id);
                $assignedProduct->quantity  = $request->quantity;
                $assignedProduct->save();
    
                $output = ['success' => true,
                    'msg' => __("office.updated_success")
                ];
            } catch (\Throwable $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = [
                            'success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }
            return $output;
        }
    }

}