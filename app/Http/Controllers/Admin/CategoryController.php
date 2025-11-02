<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category; 
use DataTables;
use Str;

class CategoryController extends Controller
{
    public function index(Request $request){
        return view('admin.category.index');
    }  

    public function getData(Request $request)
    {
        $categories = Category::select(['id', 'name', 'status', 'created_at']);
        return DataTables::of($categories)
            ->addColumn('action', function ($row) {
                return '
                    <button type="button" class="btn btn-outline-secondary edit_category" data-id="' . $row->id . '"><i class="icofont-edit text-success"></i></button>
                    <button type="button" class="btn btn-outline-secondary delete_category" data-id="' . $row->id . '"><i class="icofont-ui-delete text-danger"></i></button>
            
                ';
            })
            ->rawColumns(['action']) // allow HTML rendering
            ->make(true);
    }

    // public function storeAndUpdate(Request $request)
    // {
        
    //     $category_id = $request->category_id;
    //     $exists = Category::where('name', $request->category_name)->exists();
    //     if($category_id){
    //         $createData = Category::find($category_id);
    //     }else{
    //         if ($exists) {
    //             return response()->json(['result' => false, 'message' => 'Category name already exists.']);
    //         }
    //         $createData = new Category();
    //     }

    //     $createData->name = $request->category_name;
    //     $createData->status = $request->category_status;
    //     $createData->save();

    //     return response()->json([
    //         'result' => true,
    //         'message' => $category_id ? "Category Updated Successfully" : "Category Created Successfully.",
    //     ]);
    // }
    public function store(Request $request)
    {
        
        $exists = Category::where('name', $request->category_name)->exists();
        if ($exists) {
            return response()->json(['result' => false, 'message' => 'Category name already exists.']);
        }

        $category = new Category();
        $category->name = $request->category_name;
        $category->status = $request->category_status;
        
        if ($request->hasFile('category_image')) {
            $image = $request->file('category_image');
            $imageName = Str::uuid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('admin/category'), $imageName);
            $image_url = 'public/admin/category/'.$imageName;
        }
        $category->category_image = $image_url ?? null;
        $category->bg_color = $request->bg_color ?? null; 

        $category->save();

        return response()->json([
            'result' => true,
            'message' => 'Category Created Successfully.',
            'image' => $category->category_image ?? null // for debugging
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['result' => false, 'message' => 'Category not found.']);
        }

        // Optional: prevent name duplication
        $exists = Category::where('name', $request->category_name)->where('id', '!=', $id)->exists();
        if ($exists) {
            return response()->json(['result' => false, 'message' => 'Category name already exists.']);
        }

        $category->name = $request->category_name;
        $category->status = $request->category_status;
        $category->bg_color = $request->bg_color ?? null;
        if ($request->hasFile('category_image')) {
            $image = $request->file('category_image');
            $imageName = Str::uuid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('admin/category'), $imageName);
            $image_url = 'public/admin/category/'.$imageName;
            $category->category_image = $image_url ?? null;
        } 
        $category->save();

        return response()->json([
            'result' => true,
            'message' => 'Category Updated Successfully.',
        ]);
    }
    public function edit($id){
        $get_data = Category::find($id);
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
        $get_data = Category::find($id);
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
