<?php

namespace App\Http\Controllers;

use App\Territory;
use App\Utils\Util;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class TerritoryController extends Controller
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
            $territory = Territory::get();
            return DataTables::of($territory)
                ->addColumn(
                    'action',
                    '@can("user.update")
                    <button type="button" data-href="{{action(\'TerritoryController@edit\', [$id])}}" data-container=".territory_info_modal" class="btn btn-xs btn-modal btn-primary"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                        @endcan
                        @can("user.delete")
                        <button data-href="{{action(\'TerritoryController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_territory_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('territory.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('territory.create')) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('territory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Territory::Create([
            'name' => $request->name
        ]);

        $output = [
            'success' => true,
            'msg' => __("contact.territory_added")
        ];

        return $output;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\territory  $territory
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('territory.update')) {
            abort(403, 'Unauthorized action.');
        }

        $territory = Territory::findOrFail($id);

        return view('territory.edit')
                    ->with(compact('territory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\territory  $territory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $territory = Territory::findOrFail($id);
                $territory->name     = $request->name;
                $territory->save();
    
                $output = ['success' => true,
                    'msg' => __("contact.territory_updated")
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
     * @param  \App\territory  $territory
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('territory.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {

                $territory = Territory::find($id);

                if ($territory) {
                    $territory->delete();
                    $output = ['success' => true,
                            'msg' => __("contact.territory_deleted")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("contact.territory_not_found")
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
