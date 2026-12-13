<?php

namespace App\Http\Controllers;

use Yajra\DataTables\Facades\DataTables;
use App\ProductionPerDay;
use Illuminate\Http\Request;

class ProductionPerDayController extends Controller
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
        $pro_rates = ProductionPerDay::get();
        if (request()->ajax()) {

            return Datatables::of($pro_rates)
                ->addColumn(
                    'action',
                    '@can("user.update")
                        <button type="button" data-href="{{action(\'ProductionPerDayController@edit\', [$id])}}" data-container=".ppd_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        '
                )
                ->removeColumn('id')
                ->removeColumn('updated_at')
                ->removeColumn('created_at')
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('production_per_day.index')->with(compact('pro_rates'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }

        return view('production_per_day.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            ProductionPerDay::Create([
                'ppd'=>$request->ppd,
                'from_date'=>$request->from_date,
                'to_date'=>$request->to_date
            ]);
            $output = [
                        'success' => true,
                        'msg' => __("office.ppd_added")
                    ];
        } catch (\Throwable $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        
            $output = ['success' => false,
                        'msg' => __("messages.something_went_wrong")
                    ];
        }
        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\ProductionPerDay  $productionPerDay
     * @return \Illuminate\Http\Response
     */
    public function show(ProductionPerDay $productionPerDay)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\ProductionPerDay  $productionPerDay
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $ppd = ProductionPerDay::findOrFail($id);
        
        return view('production_per_day.edit')
                    ->with(compact('ppd'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\ProductionPerDay  $productionPerDay
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        if (request()->ajax()) {
            try {
                $rate = ProductionPerDay::findOrFail($id);
                $rate->ppd  = $request->ppd;
                $rate->from_date  = $request->from_date;
                $rate->to_date  = $request->to_date;
                $rate->save();
    
                $output = ['success' => true,
                    'msg' => __("office.ppd_updated")
                ];
            } catch (\Throwable $th) {
                \Log::emergency("File:" . $th->getFile(). "Line:" . $th->getLine(). "Message:" . $th->getMessage());
            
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
     * @param  \App\ProductionPerDay  $productionPerDay
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductionPerDay $productionPerDay)
    {
        //
    }
}
