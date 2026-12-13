<?php

namespace App\Http\Controllers;

use App\ProductModel;
use App\Utils\ModuleUtil;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductModelController extends Controller
{
    protected $moduleUtil;

    public function __construct(ModuleUtil $moduleUtil)
    {
        $this->moduleUtil = $moduleUtil;
    }

    public function index()
    {
        if (!auth()->user()->can('product_model.view') && !auth()->user()->can('product_model.create')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');

            $models = ProductModel::where('business_id', $business_id)
                        ->select(['name', 'description', 'id']);

            return Datatables::of($models)
                ->addColumn(
                    'action',
                    '@can("product_model.update")
                    <button data-href="{{action(\'ProductModelController@edit\', [$id])}}" class="btn btn-xs btn-primary edit_product_model_button"><i class="glyphicon glyphicon-edit"></i> @lang("messages.edit")</button>
                        &nbsp;
                    @endcan
                    @can("product_model.delete")
                        <button data-href="{{action(\'ProductModelController@destroy\', [$id])}}" class="btn btn-xs btn-danger delete_product_model_button"><i class="glyphicon glyphicon-trash"></i> @lang("messages.delete")</button>
                    @endcan'
                )
                ->removeColumn('id')
                ->rawColumns([2])
                ->make(false);
        }

        return view('product_model.index');
    }

    public function create()
    {
        if (!auth()->user()->can('product_model.create')) {
            abort(403, 'Unauthorized action.');
        }

        $quick_add = false;
        if (!empty(request()->input('quick_add'))) {
            $quick_add = true;
        }

        return view('product_model.create')
                ->with(compact('quick_add'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->can('product_model.create')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only(['name', 'description']);
            $business_id = $request->session()->get('user.business_id');
            $input['business_id'] = $business_id;
            $input['created_by'] = $request->session()->get('user.id');

            $model = ProductModel::create($input);
            $output = ['success' => true,
                            'data' => $model,
                            'msg' => __("product_model.added_success")
                        ];
        } catch (\Exception $e) {
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            
            $output = ['success' => false,
                            'msg' => __("messages.something_went_wrong")
                        ];
        }

        return $output;
    }

    public function edit($id)
    {
        if (!auth()->user()->can('product_model.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $business_id = request()->session()->get('user.business_id');
            $model = ProductModel::where('business_id', $business_id)->find($id);

            return view('product_model.edit')
                ->with(compact('model'));
        }
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()->can('product_model.update')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['name', 'description']);
                $business_id = $request->session()->get('user.business_id');

                $model = ProductModel::where('business_id', $business_id)->findOrFail($id);
                $model->name = $input['name'];
                $model->description = $input['description'];
                $model->save();

                $output = ['success' => true,
                            'msg' => __("product_model.updated_success")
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
        if (!auth()->user()->can('product_model.delete')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $business_id = request()->user()->business_id;

                $model = ProductModel::where('business_id', $business_id)->findOrFail($id);
                $model->delete();

                $output = ['success' => true,
                            'msg' => __("product_model.deleted_success")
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
}
