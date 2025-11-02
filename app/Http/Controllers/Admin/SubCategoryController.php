<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use DataTables;
class SubCategoryController extends Controller
{
    public function index(){
        return view('admin.sub_category.index');
    }

    public function SubCategoryGetData(Request $request) 
    {
        $categories = SubCategory::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($categories)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_sub_category" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_sub_category" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function SubCategorystoreAndUpdate(Request $request){
        
        $sub_category_id = $request->sub_category_id;
        $exists = SubCategory::where('name', $request->sub_category_name)->exists();
        if($sub_category_id){
            $createData = SubCategory::find($sub_category_id);
        }else{
            if ($exists) {
                return response()->json(['result' => false, 'message' => 'Sub Category name already exists.']);
            }
            $createData = new SubCategory();
        }

        $createData->name = $request->sub_category_name;
        $createData->gst_percentage = $request->gst_percentage;
        $createData->status = $request->sub_category_status;
        $createData->save();

        return response()->json([
            'result' => true,
            'message' => $sub_category_id ? "Sub Category Updated Successfully" : "Sub Category Created Successfully.",
        ]);
    }

    public function edit($id){
        $get_data = SubCategory::find($id);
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
        $get_data = SubCategory::find($id);
        if(empty($get_data)){
            return response()->json([
                'result' => false,
                'message' => "Data Not Found",
            ]);
        }
        $get_data->delete();
        return response()->json([
            'result' => true,
            "message" => "Data Deleted SuccessFulyy.",
        ]); 
    }
}
