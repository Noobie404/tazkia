<?php

namespace App\Http\Controllers;

use App\Vehicle;
use App\VehiclePartsInfo;
use Illuminate\Http\Request;
use App\Utils\Util;
use Yajra\DataTables\Facades\DataTables;

class VehiclePartsController extends Controller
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

            $partsInfos = VehiclePartsInfo::with('vehicle')->get();
            // dd($partsInfos);
            return DataTables::of($partsInfos)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'VehiclePartsController@edit\', [$id])}}" data-container=".parts_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'VehiclePartsController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_parts_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->addColumn('vehicle_name', function ($row) {

                    $vehicle_name = $row->vehicle->name.' ('.$row->vehicle->number_plate.')';
                    
                    return $vehicle_name;
                })
                ->removeColumn(['id'])
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('parts_info.index');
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
        return view('parts_info.create')->with(compact('vehicles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        VehiclePartsInfo::Create([
            'parts_name'=>$request->parts_name,
            'cost'=>$request->cost,
            'purchase_date'=>$this->commonUtil->uf_date($request->purchase_date),
            'receipt_image'=> $this->commonUtil->uploadFile($request, 'receipt_image', config('constants.product_img_path'), 'image'),
            'vehicle_id'=>$request->vehicle_id
        ]);
        $output = [
            'success' => true,
            'msg' => __("vehicle.parts_added")
        ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\VehiclePartsInfo  $vehiclePartsInfo
     * @return \Illuminate\Http\Response
     */
    public function show(VehiclePartsInfo $vehiclePartsInfo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\VehiclePartsInfo  $vehiclePartsInfo
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $parts_info = VehiclePartsInfo::with('vehicle')->findOrFail($id);
        $vehicles= Vehicle::forDropdown(true);

        return view('parts_info.edit')
                    ->with(compact('parts_info','vehicles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\VehiclePartsInfo  $vehiclePartsInfo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $parts_info = VehiclePartsInfo::findOrFail($id);
        
                $parts_info->parts_name     = $request->parts_name;
                $parts_info->cost  = $request->cost;
                $parts_info->purchase_date  = $request->purchase_date;
                $parts_info->vehicle_id  = $request->vehicle_id;
                if ($request->hasFile('receipt_image')) {
                    $parts_info->receipt_image = $this->commonUtil->uploadFile($request, 'receipt_image', config('constants.product_img_path'), 'image');
                }
                $parts_info->save();
    
                $output = ['success' => true,
                    'msg' => __("vehicle.parts_info_updated")
                ];
            } catch (\Exception $e) {
                dd($e);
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
     * @param  \App\VehiclePartsInfo  $vehiclePartsInfo
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $parts_info = VehiclePartsInfo::find($id);

                if ($parts_info) {
                    $parts_info->delete();
                    $output = ['success' => true,
                            'msg' => __("vehicle.parts_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("vehicle.parts_not_found")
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
