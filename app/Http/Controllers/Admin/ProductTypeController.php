<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductType;
use DataTables;
class ProductTypeController extends Controller
{
    public function index(){
        return view('admin.product_type.index');
    }

    public function ProductTypeGetData(Request $request)
    {
        $product_type = ProductType::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($product_type)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_product_type" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_product_type" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function ProductTypeGetDatastoreAndUpdate(Request $request){

        $product_type_id = $request->product_type_id;
        $exists = ProductType::where('name', $request->product_type_name)->exists();
        if($product_type_id){
            $createData = ProductType::find($product_type_id);
        }else{
            if ($exists) {
                return response()->json(['result' => false, 'message' => 'product type name already exists.']);
            }
            $createData = new ProductType();
        }

        $createData->name = $request->product_type_name;
        $createData->status = $request->product_type_status;
        $createData->save();

        return response()->json([
            'result' => true,
            'message' => $product_type_id ? "Product Type Updated Successfully" : "Product Type Created Successfully.",
        ]);
    }

    public function edit($id){
        $get_data = ProductType::find($id);
        if(empty($get_data)){
            return response()->json([
                'result' => false,
                'message' => "Data Not Found",
            ]);
        }

        return response()->json([
            'result' => true,
            "message" => "Data Found",
            "data" => $get_data,
        ]); 
    }

    public function destroy($id){
        $get_data = ProductType::find($id);
        if(empty($get_data)){
            return response()->json([
                'result' => false,
                'message' => "Data Not Found",
            ]);
        }
        $get_data->delete();
        return response()->json([
            'result' => true,
            "message" => "Data Deleted Successfully.",
        ]); 
    }
}
