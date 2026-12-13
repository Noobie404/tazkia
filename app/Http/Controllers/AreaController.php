<?php

namespace App\Http\Controllers;

use App\Area;
use App\Region;
use App\Utils\Util;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class AreaController extends Controller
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
            $area = Area::get();
            return DataTables::of($area)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'AreaController@edit\', [$id])}}" data-container=".area_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'AreaController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_area_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->addColumn('region', function ($row) {
                    return $row->region->name ?? '';
                })
                ->rawColumns(['action','region'])
                ->make(true);
        }
        return view('area.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('area.create')) {
            abort(403, 'Unauthorized action.');
        }
        $regions = Region::forDropdown();

        return view('area.create',compact('regions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Area::Create([
            'name' => $request->name,
            'region_id' => $request->region_id
        ]);

        $output = [
            'success' => true,
            'msg' => __("contact.area_added")
        ];

        return $output;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\area  $area
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('area.update')) {
            abort(403, 'Unauthorized action.');
        }

        $area = Area::findOrFail($id);
        $regions = Region::forDropdown();

        return view('area.edit')
                    ->with(compact('area','regions'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\area  $area
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $area = Area::findOrFail($id);
                $area->name     = $request->name;
                $area->region_id = $request->region_id;
                $area->save();
    
                $output = ['success' => true,
                    'msg' => __("contact.area_updated")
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
     * @param  \App\area  $area
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('area.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $area = Area::find($id);

                if ($area) {
                    $area->delete();
                    $output = ['success' => true,
                            'msg' => __("contact.area_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("contact.area_not_found")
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
