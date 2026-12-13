<?php

namespace App\Http\Controllers;

use DB;
use DataTables;
use App\Vehicle;
use App\Utils\Util;
use App\ShipmentCharge;
use App\ShipmentVehicle;
use Illuminate\Http\Request;
use App\Http\Requests\ShipmentChargeRequest;

class ShipmentChargeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $util;
    public function __construct(Util $utils) {
        
        $this->util = $utils;
       
    }
    public function index()
    {
        if (!auth()->user()->can('user.view') && !auth()->user()->can('user.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {

            $charges = ShipmentCharge::leftjoin('vehicles','vehicles.id','shipment_charges.vehicle_id')->select(['shipment_charges.id','shipment_charge', 'from_distance', 'to_distance', 'shipment_charges.is_active','vehicles.name','vehicles.number_plate']);
            
            return Datatables::of($charges)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'ShipmentChargeController@edit\', [$id])}}" data-container=".shipment_charge_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'ShipmentChargeController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_shipment_charge_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan
                        <button type="button" data-href="{{action(\'ShipmentChargeController@activateDeactivateShipmentCharge\', [$id])}}" class="btn btn-xs activate-deactivate-shipment-charge @if($is_active == 1) btn-danger @else btn-success @endif"><i class="fa fa-power-off"></i> @if($is_active) @lang("shipment_charge.deactivate") @else @lang("shipment_charge.activate") @endif </button>
                        '
                )
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('shipment_charge.index');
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
        $truck_list = Vehicle::forDropdown(false);
        return view('shipment_charge.create',compact('truck_list'));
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
        //         'from_distance' => 'required',
        //         'to_distance' => 'required',
        //         'cost' => 'required|numeric',
        //         'is_active' => 'boolean'
        //     ],
        //     [
        //         'from_distance.required' => __('validation.required', ['attribute' => __('shipment_charge.from_distance')]),
        //         'to_distance.required' => __('validation.required', ['attribute' => __('shipment_charge.to_distance')]),
        //         'cost.required' => __('validation.required', ['attribute' => __('shipment_charge.cost')]),
        //    ]
        // );
        // dd($request->all());
        $shipmentCharge = new ShipmentCharge();

        // $shipmentCharge->first_seg_from_dis     = $request->first_seg_from_dis;
        // $shipmentCharge->first_seg_to_dis       = $request->first_seg_to_dis;
        // $shipmentCharge->first_seg_cost         = $request->first_seg_cost;
        // $shipmentCharge->second_seg_from_dis    = $request->second_seg_from_dis;
        // $shipmentCharge->second_seg_to_dis      = $request->second_seg_to_dis;
        // $shipmentCharge->second_seg_cost        = $request->second_seg_cost;
        $shipmentCharge->from_distance          = $request->from_distance;
        $shipmentCharge->to_distance            = $request->to_distance;
        $shipmentCharge->shipment_charge        = $request->shipment_charge;
        // $shipmentCharge->vehicle_id             = $request->vehicle_id;
        $shipmentCharge->is_active              = $request->is_active;
        $shipmentCharge->save();

        $output = ['success' => true,
                    'msg' => __("shipment_charge.shipment_charge_added")
                ];

        return $output;
    }

    public function show(Vehicle $shipmentCharge)
    {
        //
    }

    public function edit($id)
    {
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }
        $truck_list = Vehicle::forDropdown(false);

        $shipmentCharge = ShipmentCharge::findOrFail($id);

        return view('shipment_charge.edit')->with(compact('shipmentCharge','truck_list'));
    }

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
                $shipmentCharge = ShipmentCharge::findOrFail($id);

                // $shipmentCharge->first_seg_from_dis     = $request->first_seg_from_dis;
                // $shipmentCharge->first_seg_to_dis       = $request->first_seg_to_dis;
                // $shipmentCharge->first_seg_cost         = $request->first_seg_cost;
                // $shipmentCharge->second_seg_from_dis    = $request->second_seg_from_dis;
                // $shipmentCharge->second_seg_to_dis      = $request->second_seg_to_dis;
                // $shipmentCharge->second_seg_cost        = $request->second_seg_cost;
                $shipmentCharge->from_distance          = $request->from_distance;
                $shipmentCharge->to_distance            = $request->to_distance;
                $shipmentCharge->shipment_charge        = $request->shipment_charge;
                // $shipmentCharge->vehicle_id             = $request->vehicle_id;
                $shipmentCharge->is_active              = $request->is_active;
                $shipmentCharge->save();
    
                $output = ['success' => true,
                    'msg' => __("shipment_charge.shipment_charge_updated_success")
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
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $shipmentCharge = ShipmentCharge::find($id);

                if ($shipmentCharge) {
                    $shipmentCharge->delete();
                    $output = ['success' => true,
                            'msg' => __("shipment_charge.shipment_charge_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("shipment_charge.shipment_charge_not_found")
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

    public function activateDeactivateShipmentCharge($shipment_charge_id)
    {
        if (!auth()->user()->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }
        try {

            $shipmentCharge = ShipmentCharge::findOrFail($shipment_charge_id);

            $shipmentCharge->is_active = !$shipmentCharge->is_active;
            $shipmentCharge->save();

            $msg = $shipmentCharge->is_active == 0 ? __('shipment_charge.shipment_charge_deactivated_successfully') : __('shipment_charge.shipment_charge_activated_successfully');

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

    public function getChargeforDistance($distance)
    {
        try {
            $shipmentCharge = ShipmentCharge::select('shipment_charge')->where('is_active',1)->whereRaw("$distance BETWEEN from_distance AND to_distance");
            $output = [
                'success' => true,
                'cost' => $shipmentCharge->value('shipment_charge') ?? 0
            ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function shipmentSchedule($total_qty,$shipment_count,$vehicle_id,$start_date=null)
    {
        try {
            $free_dates = [];
            $booked_dates = [];
            $is_new_qty = 0;
            $new_qty = 0;
            $scheduled_vehicles = DB::table('time_dimension')
                                ->leftJoin('shipment_vehicles', function($join) use ($vehicle_id)
                                {
                                    $join->on('time_dimension.db_date', '=', 'shipment_vehicles.from_time');
                                    $join->where('shipment_vehicles.vehicle_id',$vehicle_id);
                                    $join->whereNotIn('shipment_vehicles.status',array('cancelled','shipped'));
                                });                           
                                if ($start_date) {
                                    $scheduled_vehicles->where('time_dimension.db_date','>=',$start_date);
                                }else{
                                    $scheduled_vehicles->where('time_dimension.db_date','>',date('Y-m-d'));
                                }

                                $scheduled_vehicles->whereNull('shipment_vehicles.id')
                                ->groupBy('time_dimension.db_date')
                                ->orderBy('time_dimension.db_date', 'ASC')
                                ->limit(200);
                                $scheduled_vehicles = $scheduled_vehicles->pluck('time_dimension.db_date')->toArray();
            // dd($scheduled_vehicles);
            // check if capacity exeeded // if so, then split shipments accordingly
            $vehicle_info = Vehicle::find($vehicle_id);
            $capacity = $total_qty/$vehicle_info->capacity_ton;
            // dd($total_qty);
            $capacity = ceil($capacity);

            if($capacity > $shipment_count){
                $is_new_qty = 1;
                $shipment_count = $capacity;
                $new_qty = $capacity;
            }
            // foreach ($booked_vehicles as $key => $value) {
            //     array_push($booked_dates,$value);
            // }
            // // 
            // for ($i=0; $i < $shipment_count+count($booked_vehicles); $i++) { 
            //     $count =  $i+1;
            //     $next_day = date('Y-m-d', strtotime(' +'.$count.' day'));
            //     if (!in_array($next_day,$booked_dates)) {
            //         array_push($free_dates,$next_day);
            //     }
            // }
            // sort($free_dates);
            // if ($shipment_count > count($booked_vehicles)) {
            // }else{
            //     $free_dates = array_slice($booked_vehicles,0,$shipment_count);
            // }
            $free_dates = array_slice($scheduled_vehicles,0,$shipment_count);

            $vehicles = Vehicle::forDropdown(false);
            $tot_rounded_qty = 0;
            $is_fraction_qty = 0;
            $qty = 0;
            $html = '';
            $tot_qty = $total_qty;
            for ($i = 0; $i < $shipment_count; $i++) {
                // $day = date('d', strtotime(' +'.$i.' day'));
                // $fulldate = date('m').'/'.$day.'/'.date('Y');
                // $fulldate = $day.'/'.date('m').'/'.date('Y');

                if (($tot_qty > 0) && ($tot_qty - $vehicle_info->capacity_ton > 0)) {
                    $qty = $vehicle_info->capacity_ton;
                }elseif ($tot_qty < 0) {
                    $qty = 0;
                    $tot_qty = 0;
                }else{
                    $qty = $tot_qty;
                }
                if ($tot_qty < $vehicle_info->capacity_ton) {
                    $is_fraction_qty = 1;
                }
                $tot_qty -= $vehicle_info->capacity_ton;

                // $qty = $this->rounded($total_qty,$shipment_count,$i);
                // $tot_rounded_qty += $qty;
                // if ($shipment_count == $i+1) {
                //     if ($total_qty > $tot_rounded_qty) {
                //         $qty += $total_qty-$tot_rounded_qty;
                //     }else if($total_qty < $tot_rounded_qty){
                //         $qty = 0;
                //     }
                // }
                $data['iteration'] = $i;
                $data['qty'] = $qty;
                $data['fulldate'] = $free_dates[$i];
                $data['vehicles'] = $vehicles;
                $data['selectedvehicle'] = $vehicle_id;
                $html .= view('sell.partials.shipment_schedule')->withData($data)->render();
            }

            $output = [
                'success'       => true,
                'html'          => $html,
                'is_new_qty'    => $is_new_qty,
                'new_qty'       => $new_qty,
                'is_fraction_qty' => $is_fraction_qty
            ];
            if ($output['success']) {
                // $vehicle_list = '';
                // if (!empty($vehicles)) {
                //     foreach ($vehicles as $key => $vehicle) {
                //         if($key == $vehicle_id){
                //             $selected = 'selected';
                //         }else{
                //             $selected = '';
                //         }
                //         $vehicle_list .= '<option value="' . $key .'" '.$selected.'>' .$vehicles[$key] . '</option>';
                //     }

                // }
                $output['distances'] = $this->distancebyVehicle($vehicle_id);
                // $output['vehicle_list'] = $vehicle_list;
            }
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function partialShipmentSchedule($qty,$date,$vehicle_id)
    {
        try {
            // check availability
            $check = ShipmentVehicle::where('vehicle_id',$vehicle_id)->where('from_time',$date)->count();
            if ($check > 0) {
                $output = [
                    'success' => false,
                    'msg' => __("shipment_charge.vehicle_not_available_for_this_day")
                ];
                return $output;
            }
            // check capacity
            $vehicle_info = Vehicle::find($vehicle_id);
            if ($qty > $vehicle_info->capacity_ton) {
                $output = [
                    'success' => false,
                    'msg' => __("shipment_charge.capacity_exeeded")
                ];
                return $output;
            }
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
    }

    public function vehiclesbyType($vehicle_type,$total_qty,$shipment_count)
    {
        try {
            $vehicle_list = Vehicle::forDropdownByTypeHtml($vehicle_type,true);
            if (empty($vehicle_list)) {
                $output = [
                    'success' => false,
                    'msg' => __("shipment_charge.no_vehicle_found_for_this_type")
                ];
                return $output;
            }
            // check for earliest free vehicle
            $output = $this->getRecentVacantVehicle($vehicle_type,$total_qty,$shipment_count);
            // $this->shipmentSchedule($total_qty,$shipment_count,$vehicle_id);
            // dd($output);
            // if ($output['status']) {
            //     $output['vehicle_list'] = $vehicle_list;
            // }
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function distancebyVehicle($vehicle_id)
    {
        try {
            $charge_list = ShipmentCharge::forDropdownByVehicleHtml($vehicle_id,true);
            if (empty($charge_list)) {
                $output = [
                    'success' => false,
                    'msg' => __("shipment_charge.no_distance_found_for_this_vehicle")
                ];
                return $output;
            }
            $output = [
                'success' => true,
                'html' => $charge_list
            ];
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function getRecentVacantVehicle($vehicle_type,$total_qty,$shipment_count)
    {
        $vehicles = Vehicle::where('truck_type',$vehicle_type)->select(DB::raw('CONCAT(name, " (", number_plate, ")") as name'), 'id')->pluck('name', 'id')->toArray();

        $vehicle_keys = array_keys($vehicles);

        $assigned_vehicles = DB::table('shipment_vehicles')
        ->where('shipment_vehicles.from_time','>',date('Y-m-d'))
        ->whereNotIn('shipment_vehicles.status',array('cancelled','shipped'))
        ->groupBy('shipment_vehicles.from_time')
        ->orderBy('shipment_vehicles.from_time', 'ASC')
        ->select('shipment_vehicles.from_time',DB::raw('(group_concat(shipment_vehicles.vehicle_id)) as vehicle_ids'))
        ->get();

        foreach ($assigned_vehicles as $key => $value) {
            $vehicle_assigned_array = explode(',',$value->vehicle_ids);
            if (count($vehicle_assigned_array) < count($vehicle_keys)) { // atleast one vehicle is free
                $free_vehicles = array_diff($vehicle_keys,$vehicle_assigned_array);
                $free_vehicles = array_values($free_vehicles);
                $free_vehicle = $free_vehicles[0]; // get only one vehicle 
                $start_date = $value->from_time;
                break;
            }
        }
        if(!isset($free_vehicle) ){ // all vehicles are free in this day after
            $free_vehicle = $vehicle_keys[0]; // get only one vehicle 
            $start_date = date('Y-m-d', strtotime(' +1 day'));
        }
        // get scheduling
        $output = $this->shipmentSchedule($total_qty,$shipment_count,$free_vehicle,$start_date);

        $vehicle_list = '';
        if (!empty($vehicles)) {
            foreach ($vehicles as $key => $vehicle) {
                if($key == $free_vehicle){
                    $selected = 'selected';
                }else{
                    $selected = '';
                }
                $vehicle_list .= '<option value="' . $key .'" '.$selected.'>' .$vehicles[$key] . '</option>';
            }

        }
        $output['vehicle_list'] = $vehicle_list;
        return $output;
    }

    public function rounded($total_qty,$shipment_count,$i) {
        if($total_qty%$shipment_count == 0){
            return $total_qty/$shipment_count;
        }else{
            if ($i%2 == 1) {
                return ceil($total_qty/$shipment_count);
            }else{
                return floor($total_qty/$shipment_count);
            }
        }
    }

    public function postVehiclesbyType(Request $request)
    {
        try {
            $vehicle_list = Vehicle::forDropdownByTypeHtml($request->vehicle_type,true);
            if (empty($vehicle_list)) {
                $output = [
                    'success' => false,
                    'msg' => __("shipment_charge.no_vehicle_found_for_this_type")
                ];
                return $output;
            }
            // check for earliest free vehicle
            // dd((object)$request->all());
            $output = $this->editRecentVacantVehicle((object)$request->all());
            // $this->shipmentSchedule($total_qty,$shipment_count,$vehicle_id);
            // dd($output);
            // if ($output['status']) {
            //     $output['vehicle_list'] = $vehicle_list;
            // }
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function editShipmentSchedule(Request $request,$start_date=null)
    {
        try {
            $tot_qty_diff       = 0;
            $shipment_qty_diff  = 0;
            $total_qty          = $request->tot;
            $old_total_qty      = $request->old_tot;
            $shipment_count     = $request->shipment_qty;
            $old_shipment_count = $request->old_shipment_qty;
            $vehicle_id         = $request->vehicle_id;

            $free_dates = [];
            $is_new_qty = 0;
            $new_qty = 0;
            $scheduled_vehicles = DB::table('time_dimension')
                                ->leftJoin('shipment_vehicles', function($join) use ($vehicle_id)
                                {
                                    $join->on('time_dimension.db_date', '=', 'shipment_vehicles.from_time');
                                    $join->where('shipment_vehicles.vehicle_id',$vehicle_id);
                                    $join->whereNotIn('shipment_vehicles.status',array('cancelled','shipped'));
                                });                           
                                if ($start_date) {
                                    $scheduled_vehicles->where('time_dimension.db_date','>=',$start_date);
                                }else{
                                    $scheduled_vehicles->where('time_dimension.db_date','>',date('Y-m-d'));
                                }

                                $scheduled_vehicles->whereNull('shipment_vehicles.id')
                                ->groupBy('time_dimension.db_date')
                                ->orderBy('time_dimension.db_date', 'ASC')
                                ->limit(200);
                                $scheduled_vehicles = $scheduled_vehicles->pluck('time_dimension.db_date')->toArray();
                            
            // dd($scheduled_vehicles);
            // check if capacity exeeded // if so, then split shipments accordingly

            $tot_qty_diff       = $request->tot - $request->old_tot;
            $tot_qty_diff       = $tot_qty_diff < 0 ? 0 : $tot_qty_diff;
            $shipment_qty_diff  = $request->shipment_qty - $request->old_shipment_qty;
            $shipment_qty_diff  = $shipment_qty_diff < 0 ? 0 : $shipment_qty_diff;

            $vehicle_info = Vehicle::find($vehicle_id);
            $capacity = $tot_qty_diff/$vehicle_info->capacity_ton;
            $capacity = ceil($capacity);

            if($capacity > $shipment_qty_diff){
                $is_new_qty = 1;
                $shipment_count += $capacity;
                $new_qty = $shipment_count;
            }
            $free_dates = array_slice($scheduled_vehicles,0,$shipment_count);

            $vehicles = Vehicle::forDropdown(false);
            $qty = 0;
            $is_fraction_qty = 0;
            $free_date_index = 0;
            $html = '';
            $tot_qty = $tot_qty_diff;
            for ($i = 0; $i < $shipment_count; $i++) {
                if ($i >= $old_shipment_count) {
                    if (($tot_qty > 0) && ($tot_qty - $vehicle_info->capacity_ton > 0)) {
                        $qty = $vehicle_info->capacity_ton;
                    }elseif ($tot_qty < 0) {
                        $qty = 0;
                        $tot_qty = 0;
                    }else{
                        $qty = $tot_qty;
                    }
                    if ($tot_qty < $vehicle_info->capacity_ton) {
                        $is_fraction_qty = 1;
                    }
                    $tot_qty -= $vehicle_info->capacity_ton;
                    $data['iteration'] = $i;
                    $data['qty'] = $qty;
                    $data['fulldate'] = $free_dates[$free_date_index];
                    $data['vehicles'] = $vehicles;
                    $data['selectedvehicle'] = $vehicle_id;
                    $html .= view('sell.partials.shipment_schedule')->withData($data)->render();
                    $free_date_index++;
                }
            }

            $output = [
                'success' => true,
                'html' => $html,
                'is_new_qty' => $is_new_qty,
                'new_qty' => $new_qty,
                'is_fraction_qty' => $is_fraction_qty
            ];
            if ($output['success']) {
                $output['distances'] = $this->distancebyVehicle($vehicle_id);
            }
        } catch (\Exception $e) {
            dd($e);
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = [
                'success' => false,
                'msg' => __("messages.something_went_wrong")
            ];
        }
        return $output;
    }

    public function editRecentVacantVehicle($request)
    {
        $vehicles = Vehicle::where('truck_type',$request->vehicle_type)->select(DB::raw('CONCAT(name, " (", number_plate, ")") as name'), 'id')->pluck('name', 'id')->toArray();
        // dd($request);
        $vehicle_keys = array_keys($vehicles);

        $assigned_vehicles = DB::table('shipment_vehicles')
        ->where('shipment_vehicles.from_time','>',date('Y-m-d'))
        ->whereNotIn('shipment_vehicles.status',array('cancelled','shipped'))
        ->groupBy('shipment_vehicles.from_time')
        ->orderBy('shipment_vehicles.from_time', 'ASC')
        ->select('shipment_vehicles.from_time',DB::raw('(group_concat(shipment_vehicles.vehicle_id)) as vehicle_ids'))
        ->get();

        foreach ($assigned_vehicles as $key => $value) {
            $vehicle_assigned_array = explode(',',$value->vehicle_ids);
            if (count($vehicle_assigned_array) < count($vehicle_keys)) { // atleast one vehicle is free
                $free_vehicles = array_diff($vehicle_keys,$vehicle_assigned_array);
                $free_vehicles = array_values($free_vehicles);
                $free_vehicle = $free_vehicles[0]; // get only one vehicle 
                $start_date = $value->from_time;
                break;
            }
        }
        if(!isset($free_vehicle) ){ // all vehicles are free in this day after
            $free_vehicle = $vehicle_keys[0]; // get only one vehicle 
            $start_date = date('Y-m-d', strtotime(' +1 day'));
        }
        // get scheduling
        $request->vehicle_id = $free_vehicle;
        $newRequest = new \Illuminate\Http\Request();
        $newRequest->setMethod('POST');
        $newRequest->request->add(['tot' => $request->tot,'shipment_qty' => $request->shipment_qty, 'old_shipment_qty' => $request->old_shipment_qty, 'old_tot' => $request->old_tot, 'vehicle_type' => $request->vehicle_type,'vehicle_id' => $request->vehicle_id ]);

        $output = $this->editShipmentSchedule($newRequest,$start_date);

        $vehicle_list = '';
        if (!empty($vehicles)) {
            foreach ($vehicles as $key => $vehicle) {
                if($key == $free_vehicle){
                    $selected = 'selected';
                }else{
                    $selected = '';
                }
                $vehicle_list .= '<option value="' . $key .'" '.$selected.'>' .$vehicles[$key] . '</option>';
            }

        }
        $output['vehicle_list'] = $vehicle_list;
        return $output;
    }
}
