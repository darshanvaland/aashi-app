<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pattern;
use DataTables;
class PatternController extends Controller
{
    public function index(){
        return view('admin.pattern.index');
    }

    public function PatternGetData(Request $request)
    {
        $pattern = Pattern::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($pattern)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_pattern" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_pattern" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    public function PatternstoreAndUpdate(Request $request){

        $pattern_id = $request->pattern_id;
        $exists = Pattern::where('name', $request->pattern_name)->exists();
        if($pattern_id){
            $createData = Pattern::find($pattern_id);
        }else{
            if ($exists) {
                return response()->json(['result' => false, 'message' => 'pattern name already exists.']);
            }
            $createData = new Pattern();
        }

        $createData->name = $request->pattern_name;
        $createData->status = $request->pattern_status;
        $createData->save();

        return response()->json([
            'result' => true,
            'message' => $pattern_id ? "Material Updated Successfully" : "Material Created Successfully.",
        ]);
    }

    public function edit($id){
        $get_data = Pattern::find($id);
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
        $get_data = Pattern::find($id);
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
