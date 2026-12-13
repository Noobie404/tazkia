<?php

namespace App\Http\Controllers;

use App\Driver;
use App\Vehicle;
use DataTables;
use Illuminate\Http\Request;

class VehicleController extends Controller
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

            $vehicles = Vehicle::select(['id','truck_type','driver_id','name', 'number_plate', 'capacity_ton', 'in_service']);
            
            return Datatables::of($vehicles)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'VehicleController@edit\', [$id])}}" data-container=".vehicle_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'VehicleController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_vehicle_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan
                        <button type="button" data-href="{{action(\'VehicleController@activateDeactivateVehicle\', [$id])}}" class="btn btn-xs activate-deactivate-vehicle @if($in_service) btn-danger @else btn-success @endif"><i class="fa fa-power-off"></i> @if($in_service) @lang("vehicle.deactivate") @else @lang("vehicle.activate") @endif </button>
                        '

                )
                ->addColumn('driver', function ($row) {
                    return $row->driver->first_name.' '.$row->driver->last_name;
                })
                ->addColumn('truck_type', function($row){
                    return \Str::title(str_replace('-', ' ', $row->truck_type));
                })
                ->removeColumn('id')
                ->rawColumns(['truck_type','action','driver'])
                ->make(true);
        }

        return view('vehicle.index');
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
        $drivers = Driver::forDropdown();
        return view('vehicle.create',compact('drivers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $validator = $request->validate(
        //     [
        //         'name' => 'required|max:255',
        //         'number_plate' => 'required|unique:vehicles',
        //         'capacity_ton' => 'required|numeric',
        //         'in_service' => 'boolean'
        //     ],
        //     [
        //         'name.required' => __('validation.required', ['attribute' => __('vehicle.vehicle_name')]),
        //         'number_plate.required' => __('validation.required', ['attribute' => __('vehicle.number_plate')]),
        //         'capacity_ton.required' => __('validation.required', ['attribute' => __('vehicle.capacity_ton')]),
        //    ]
        // );
            
        $vehicle = new Vehicle();

        $vehicle->name          = $request->name;
        $vehicle->number_plate  = $request->number_plate;
        $vehicle->capacity_ton  = $request->capacity_ton;
        $vehicle->driver_id     = $request->driver_id;
        $vehicle->in_service    = $request->in_service ?? 0;
        $vehicle->truck_type    = $request->truck_type;
        $vehicle->save();

        $output = ['success' => true,
                    'msg' => __("vehicle.vehicle_added")
                ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Vehicle  $vehicle
     * @return \Illuminate\Http\Response
     */
    public function show(Vehicle $vehicle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Vehicle  $vehicle
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $vehicle = Vehicle::findOrFail($id);
        $drivers = Driver::forDropdown();

        return view('vehicle.edit')
                    ->with(compact('vehicle','drivers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Vehicle  $vehicle
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // $validator = $request->validate(
        //     [
        //         'name' => 'required|max:255',
        //         'number_plate' => 'required|max:10',
        //         'capacity_ton' => 'required|numeric',
        //         'in_service' => 'boolean'
        //     ],
        //     [
        //         'name.required' => __('validation.required', ['attribute' => __('vehicle.vehicle_name')]),
        //         'number_plate.required' => __('validation.required', ['attribute' => __('vehicle.number_plate')]),
        //         'capacity_ton.required' => __('validation.required', ['attribute' => __('vehicle.capacity_ton')]),
        //    ]
        // );
        
        if (request()->ajax()) {
            try {
                $vehicle = Vehicle::findOrFail($id);
                $vehicle->name          = $request->name;
                // $vehicle->number_plate  = $request->number_plate;
                $vehicle->capacity_ton  = $request->capacity_ton;
                $vehicle->in_service    = $request->in_service ?? 0;
                $vehicle->driver_id     = $request->driver_id;
                $vehicle->truck_type    = $request->truck_type;
                $vehicle->save();
    
                $output = ['success' => true,
                    'msg' => __("vehicle.vehicle_updated_success")
                ];
            } catch (\Ecxeption $e) {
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
     * @param  \App\Vehicle  $vehicle
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $vehicle = Vehicle::find($id);

                if ($vehicle) {
                    $vehicle->delete();
                    $output = ['success' => true,
                            'msg' => __("vehicle.vehicle_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("vehicle.vehicle_not_found")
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
    
    public function checkNumberPlate(Request $request)
    {
        $number_plate = $request->input('number_plate');
        $valid = 'true';
        if (!empty($number_plate)) {
            $hidden_id = $request->input('hidden_id');

            $query = Vehicle::where('number_plate', $number_plate);
            if (!empty($hidden_id)) {
                $query->where('id', '!=', $hidden_id);
            }
            $count = $query->count();
            if ($count > 0) {
                $valid = 'false';
            }
        }
        echo $valid;
        exit;
    }

    public function activateDeactivateVehicle($vehicle_id)
    {
        if (!auth()->user()->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }
        try {

            $vehicle = Vehicle::findOrFail($vehicle_id);

            $vehicle->in_service = !$vehicle->in_service;
            $vehicle->save();

            $msg = $vehicle->in_service ? __('vehicle.vehicle_activated_successfully') : __('vehicle.vehicle_deactivated_successfully');

            $output = ['success' => true,
                            'msg' => $msg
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
