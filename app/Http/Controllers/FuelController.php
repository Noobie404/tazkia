<?php

namespace App\Http\Controllers;

use App\FuelPrice;
use App\Vehicle;
use App\Utils\Util;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FuelController extends Controller
{
    protected $commonUtil;

    /**
     * Constructor
     *
     * @param Util $commonUtil
     * @return void
     */
    public function __construct( Util $commonUtil) {
        $this->commonUtil = $commonUtil;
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

            $fuelInfos = FuelPrice::with('vehicle')->get();
            return Datatables::of($fuelInfos)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'FuelController@edit\', [$id])}}" data-container=".fuel_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'FuelController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_fuel_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->addColumn('total_price', function ($row) {
                    $tot = 0;
                    $tot = $row->litre_purchased*$row->price_per_unit;
                    return $tot;
                })
                ->addColumn('vehicle_name', function ($row) {

                    $vehicle_name = $row->vehicle->name.' ('.$row->vehicle->number_plate.')';
                    
                    return $vehicle_name;
                })
                ->removeColumn(['id'])
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('fuel.index');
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
        
        $vehicles= Vehicle::forDropdown(true);
        return view('fuel.create')->with(compact('vehicles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        FuelPrice::Create([
            'fuel_name'=>$request->fuel_name,
            'litre_purchased'=>$request->litre_purchased,
            'price_per_unit'=>$request->price_per_unit,
            'date'=>$this->commonUtil->uf_date($request->date),
            'vehicle_id'=>  $request->vehicle_id,
            'receipt_image'=> $this->commonUtil->uploadFile($request, 'receipt_image', config('constants.product_img_path'), 'image'),
        ]);
        $output = [
            'success' => true,
            'msg' => __("fuel.fuel_added")
        ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\FuelPrice  $fuelPrice
     * @return \Illuminate\Http\Response
     */
    public function show(FuelPrice $fuelPrice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\FuelPrice  $fuelPrice
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $fuel_info = FuelPrice::with('vehicle')->findOrFail($id);
        $vehicles= Vehicle::forDropdown(true);

        return view('fuel.edit')
                    ->with(compact('fuel_info','vehicles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\FuelPrice  $fuelPrice
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $fuelInfo = FuelPrice::findOrFail($id);
        
                $fuelInfo->fuel_name     = $request->fuel_name;
                $fuelInfo->litre_purchased  = $request->litre_purchased;
                $fuelInfo->price_per_unit  = $request->price_per_unit;
                $fuelInfo->date  = $request->date;
                $fuelInfo->vehicle_id  = $request->vehicle_id;
                if ($request->hasFile('receipt_image')) {
                    $fuelInfo->receipt_image = $this->commonUtil->uploadFile($request, 'receipt_image', config('constants.product_img_path'), 'image');
                }
                $fuelInfo->save();
    
                $output = ['success' => true,
                    'msg' => __("fuel.fuel_updated_success")
                ];
            } catch (\Exception $e) {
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
     * @param  \App\FuelPrice  $fuelPrice
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $fuel = FuelPrice::find($id);

                if ($fuel->delete()) {
                    $output = ['success' => true,
                            'msg' => __("fuel.fuel_deleted")
                            ];
                } else {
                    $output = ['success' => false,
                            'msg' => __("fuel.fuel_not_found")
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
