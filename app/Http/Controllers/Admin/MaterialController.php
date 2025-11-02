<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Material;
use DataTables;
class MaterialController extends Controller
{
    public function index(){
        return view('admin.material.index');
    }

    public function MaterialGetData(Request $request)
    {
        $material = Material::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($material)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_material" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_material" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function MaterialstoreAndUpdate(Request $request){

        $material_id = $request->material_id;
        $exists = Material::where('name', $request->material_name)->exists();
        if($material_id){
            $createData = Material::find($material_id);
        }else{
            if ($exists) {
                return response()->json(['result' => false, 'message' => 'material name already exists.']);
            }
            $createData = new Material();
        }

        $createData->name = $request->material_name;
        $createData->status = $request->material_status;
        $createData->save();

        return response()->json([
            'result' => true,
            'message' => $material_id ? "Material Updated Successfully" : "Material Created Successfully.",
        ]);
    }

    public function edit($id){
        $get_data = Material::find($id);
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
        $get_data = Material::find($id);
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
