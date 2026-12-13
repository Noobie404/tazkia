<?php

namespace App\Http\Controllers;

use App\DefectiveProduct;
use App\Product;
use App\Utils\Util;
use App\Region;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class DefectiveController extends Controller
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
        if (!auth()->user()->can('defective.view') && !auth()->user()->can('defective.create')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            $defect = DefectiveProduct::leftJoin('users as u', 'u.id', 'defective_products.created_by')
            ->join('products as p', 'p.id', 'defective_products.product_id')
            ->leftJoin('users as r', 'r.id', 'defective_products.requested_by')
            ->select('defective_products.*', 'p.name as product_name');
            return DataTables::of($defect)
                ->addColumn(
                    'action',
                    '
                        @can("user.delete")
                        <button data-href="{{action(\'DefectiveController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_defective_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                        @endcan'
                )
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('defective_product.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!auth()->user()->can('defective.create')) {
            abort(403, 'Unauthorized action.');
        }
        $products = Product::forDropdownAll(true);
        return view('defective_product.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('defective.create')) {
            abort(403, 'Unauthorized action.');
        }
        if(DefectiveProduct::where('product_id', $request->product_id)->where('barcode', $request->barcode)->exists()){
            $output = [
                'success' => false,
                'msg' => 'Barcode already exists for this product'
            ];
        }else{
            DefectiveProduct::Create([
                'product_id' => $request->product_id,
                'barcode' => $request->barcode,
                'comment' => $request->comment,
                'created_by' => auth()->user()->id,
            ]);
    
            $output = [
                'success' => true,
                'msg' => 'Product added successfully'
            ];
        }

        return redirect()->back()->with('status', $output);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\region  $region
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!auth()->user()->can('region.update')) {
            abort(403, 'Unauthorized action.');
        }

        $region = Region::findOrFail($id);

        return view('region.edit')
                    ->with(compact('region'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\region  $region
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            try {
                $region = Region::findOrFail($id);
                $region->name     = $request->name;
                $region->save();
    
                $output = ['success' => true,
                    'msg' => __("contact.region_updated")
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
     * @param  \App\region  $region
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!auth()->user()->can('defective.delete')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            try {
                $defective = DefectiveProduct::find($id);
                if ($defective) {
                    $defective->delete();
                    $output = ['success' => true,
                            'msg' => __("lang_v1.deleted_success")
                            ];
                } else {
                    $output = ['success' => 0,
                            'msg' => __("contact.region_not_found")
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
