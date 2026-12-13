<?php

namespace App\Http\Controllers;

use App\Utils\Util;
use App\DepositeBank;
use App\Utils\ModuleUtil;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class DepositeBankController extends Controller
{
    protected $commonUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param Util $commonUtil
     * @return void
     */
    public function __construct( Util $commonUtil, ModuleUtil $moduleUtil) {
        $this->commonUtil = $commonUtil;
        $this->moduleUtil = $moduleUtil;
    }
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
            $depositeBank = DepositeBank::get();
            return DataTables::of($depositeBank)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'DepositeBankController@edit\', [$id])}}" data-container=".deposite_bank_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'DepositeBankController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_deposite_bank_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('deposite_bank.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('deposite_bank.create')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);

        return view('deposite_bank.create', compact('accounts'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DepositeBank::Create([
            'name' => $request->name,
            'account_id' => $request->account_id
        ]);

        $output = [
            'success' => true,
            'msg' => __("contact.deposite_bank_added")
        ];

        return $output;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\DepositeBank  $depositeBank
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('deposite_bank.update')) {
            abort(403, 'Unauthorized action.');
        }
        $business_id = request()->session()->get('user.business_id');
        $deposite_bank = DepositeBank::findOrFail($id);
        $accounts = $this->moduleUtil->accountsDropdown($business_id, true, false, true);

        return view('deposite_bank.edit')
                    ->with(compact('deposite_bank', 'accounts'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\depositeBank  $depositeBank
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $depositeBank = DepositeBank::findOrFail($id);
                $depositeBank->name     = $request->name;
                $depositeBank->account_id = $request->account_id;
                $depositeBank->save();
                $output = ['success' => true,
                    'msg' => __("contact.deposite_bank_updated")
                ];
            } catch (\Throwable $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }
            return $output;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\DepositeBank  $depositeBank
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('deposite_bank.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $depositeBank = DepositeBank::find($id);

                if ($depositeBank) {
                    $depositeBank->delete();
                    $output = ['success' => true,
                            'msg' => __("contact.deposite_bank_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("contact.deposite_bank_not_found")
                        ];
                }
            } catch (\Exception $e) {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
                $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
            }

            return $output;
        }
    }
}
