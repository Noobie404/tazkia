<?php

namespace App\Http\Controllers;

use App\Driver;
use App\Utils\Util;
use App\Vehicle;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DriverController extends Controller
{
    
    private $util;
        
    public function __construct()
    {
        $this->util = new Util;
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

            $driver = Driver::select(['id','first_name', 'last_name', 'email', 'mobile_no','image', 'driving_license', 'national_id_card', 'address']);
            
            return Datatables::of($driver)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'DriverController@edit\', [$id])}}" data-container=".driver_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'DriverController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_driver_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->filterColumn('first_name', function ($query, $keyword) {
                    $query->whereRaw("CONCAT(COALESCE(first_name, ''), ' ', COALESCE(last_name, '')) like ?", ["%{$keyword}%"]);
                })
                ->editColumn('image', function ($row) {
                    return '<div style="display: flex;"><img src="' . $row->image_url . '" alt="Driver image" class="product-thumbnail-small"></div>';
                })
                ->editColumn('driving_license', function ($row) {
                    return '<a href="' . $row->license_url . '" target="_blank" class="product-thumbnail-small">Link</a>';
                })
                ->editColumn('national_id_card', function ($row) {
                    return '<a href="' . $row->id_url . '" target="_blank" class="product-thumbnail-small">Link</a>';
                })
                ->removeColumn(['id','last_name'])
                ->rawColumns(['action','image','driving_license','national_id_card'])
                ->make(true);
        }

        return view('driver.index');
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
        return view('driver.create')->with(compact('vehicles'));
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
        //         'first_name' => 'max:255',
        //         'last_name' => 'max:255',
        //         'email' => 'email',
        //         'mobile_no' => 'boolean',
        //         'image' => 'required|max:255',
        //         'driving_license' => 'required',
        //         'national_id_card' => 'required',
        //         'address' => 'boolean'
        //     ],
        //     [
        //         'name.required' => __('validation.required', ['attribute' => __('vehicle.vehicle_name')]),
        //         'number_plate.required' => __('validation.required', ['attribute' => __('vehicle.number_plate')]),
        //         'capacity_ton.required' => __('validation.required', ['attribute' => __('vehicle.capacity_ton')]),
        //    ]
        // );
        $driver = new Driver();

        $driver->first_name     = $request->first_name;
        $driver->last_name  = $request->last_name;
        $driver->email  = $request->email;
        $driver->mobile_no  = $request->mobile_no;
        $driver->image     = $this->util->uploadFile($request, 'image', config('constants.product_img_path'), 'image');
        $driver->driving_license     = $this->util->uploadFile($request, 'driving_license', config('constants.product_img_path'), 'image');
        $driver->national_id_card     = $this->util->uploadFile($request, 'national_id_card', config('constants.product_img_path'), 'image');
        $driver->address  = $request->address;
        $driver->save();
        $driver->vehicles()->sync($request->vehicle_id);

        $output = [
                    'success' => true,
                    'msg' => __("driver.driver_added")
                ];

        return $output;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function show(Driver $driver)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        if (!auth()->user()->can('user.update')) {
            abort(403, 'Unauthorized action.');
        }

        $driver = Driver::with('vehicles')->findOrFail($id);
        $vehicles= Vehicle::forDropdown(true);

        return view('driver.edit')
                    ->with(compact('driver','vehicles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        if (request()->ajax()) {
            try {
                $driver = Driver::findOrFail($id);
        
                $driver->first_name     = $request->first_name;
                $driver->last_name  = $request->last_name;
                $driver->email  = $request->email;
                $driver->mobile_no  = $request->mobile_no;
                if ($request->hasFile('image')) {
                    $driver->image     = $this->util->uploadFile($request, 'image', config('constants.product_img_path'), 'image');
                }
                if ($request->hasFile('driving_license')) {
                    $driver->driving_license     = $this->util->uploadFile($request, 'driving_license', config('constants.product_img_path'), 'image');
                }
                if ($request->hasFile('national_id_card')) {
                    $driver->national_id_card     = $this->util->uploadFile($request, 'national_id_card', config('constants.product_img_path'), 'image');
                }
                $driver->address  = $request->address;
                $driver->save();
                if ($request->vehicle_id) {
                    $driver->vehicles()->sync($request->vehicle_id);
                }
    
                $output = ['success' => true,
                    'msg' => __("driver.driver_updated_success")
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
     * @param  \App\Driver  $driver
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('roles.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $driver = Driver::find($id);

                if ($driver) {
                    $driver->delete();
                    $output = ['success' => true,
                            'msg' => __("driver.driver_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("driver.driver_not_found")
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
