<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use DataTables;
class BrandController extends Controller
{
    public function index(){
        return view('admin.brand.index');
    }

    public function BrandGetData(Request $request)
    {
        $brand = Brand::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($brand)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_brand" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_brand" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function BrandstoreAndUpdate(Request $request){

        $brand_id = $request->brand_id;
        $exists = Brand::where('name', $request->brand_name)->exists();
        if($brand_id){
            $createData = Brand::find($brand_id);
        }else{
            if ($exists) {
                return response()->json(['result' => false, 'message' => 'Brand name already exists.']);
            }
            $createData = new Brand();
        }

        $createData->name = $request->brand_name;
        $createData->status = $request->brand_status;
        $createData->save();

        return response()->json([
            'result' => true,
            'message' => $brand_id ? "Brand Updated Successfully" : "Brand Created Successfully.",
        ]);
    }

    public function edit($id){
        $get_data = Brand::find($id);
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
        $get_data = Brand::find($id);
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
