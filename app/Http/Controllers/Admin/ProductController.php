<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Validator;
use App\Models\ProductImages;
use App\Models\ProductColor;
use App\Models\ProductMaster;
use App\Models\StockCreditDebit;
use App\Models\StockManage;
use App\Models\Brand;
use App\Models\Material;
use App\Models\Pattern;
use App\Models\ProductType;
use App\Models\ProductFeature;
use Str;
use DataTables;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(){
        return view('admin.product.index');
    }

    public function createProduct(){

        $data['category'] =  Category::where('status' , 'Active')->get();
        $data['sub_category'] = SubCategory::where('status' , 'Active')->get();
        $data['brand'] = Brand::where('status' , 'Active')->get();
        $data['material'] = Material::where('status' , 'Active')->get();
        $data['pattern'] = Pattern::where('status' , 'Active')->get();
        $data['feature'] = ProductFeature::where('status' , 'Active')->get();
        $data['product_type'] = ProductType::where('status' , 'Active')->get();
        
        return view('admin.product.create' , compact('data'));
    }

    public function ProductStore(Request $request)
    {
        // dd($request->all());
        $rules = [
            'product_category'     => 'required|integer',
            'product_code'         => 'required',
            'product_sub_category' => 'required|integer',
            'product_brands'       => 'required|integer',
            'product_material'     => 'required|integer',
            'product_pattern'      => 'required|integer',
            'product_feature'      => 'required|array',
            'product_feature.*'    => 'integer',
            'product_type'         => 'required|integer',
            'package_bundle'       => 'required|integer',
            'size_chart'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'package_parcel'       => 'required|integer',
            'product_name'         => 'required|string|max:255',
            'product_colors'       => 'required|array|min:1',
            'product_colors.*.name'=> 'required|string|max:50',
            'product_colors.*.code'=> 'required|string|max:7',
            // 'product_colors.*.images'    => 'nullable|array',
            // 'product_colors.*.images.*'  => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'sizes'                => 'required|array|min:1',
            'w_s_price'            => 'required|numeric',
            'm_r_price'            => 'required|numeric',
           // 'product_quantity'     => 'required|integer',
            'product_short_desc'   => 'nullable|string|max:500',
            'product_desc'         => 'nullable|string',

            // // Discount fields
            'has_discount'         => 'required|boolean',
            'discount_type'        => 'nullable|required_if:has_discount,1|in:fixed,percentage',
            'discount_value'       => 'nullable|required_if:has_discount,1|numeric|gt:0',
            'min_order_amount'     => 'nullable|required_if:has_discount,1|numeric|min:0',
        ];

        $messages = [
            'discount_value.gt' => 'Discount value must be greater than 0 when discount is enabled.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()
            ->with('error', 'Please correct the highlighted errors.');
        }
        
        $sizechart = null;
            if ($request->hasFile('size_chart') && $request->file('size_chart')->isValid()) {
                $sizechartFile = $request->file('size_chart');
                $sizechartName = 'sizechart_' . time() . '_' . uniqid() . '.' . $sizechartFile->getClientOriginalExtension();
                $sizechartFile->move(public_path('admin/uploads/products/sizechart'), $sizechartName);
                $sizechart = 'public/admin/uploads/products/sizechart/' . $sizechartName;
        try {
            // $nextId = (ProductMaster::max('id') ?? 0) + 1;
            // $productCode = strtoupper(substr($request->product_name, 0, 3)) . '-' . $nextId;

            $product = new ProductMaster();
            $product->category_id        = $request->product_category;
            $product->sub_category_id    = $request->product_sub_category;
            $product->product_name       = $request->product_name;
            $product->product_code       = $request->product_code;
            $product->product_brands     = $request->product_brands;
            $product->product_color      = json_encode($request->product_colors);
            $product->product_size       = json_encode($request->sizes);
            $product->w_s_price          = $request->w_s_price;
            $product->m_r_price          = $request->m_r_price;
            $product->product_short_desc = $request->product_short_desc;
            $product->product_desc       = $request->product_desc;
            $product->product_status     = $request->product_status;
            $product->product_material   = $request->product_material;
            $product->product_feature    = json_encode($request->product_feature);
            $product->product_type       = $request->product_type;
            $product->package_bundle     = $request->package_bundle;
            $product->package_parcel     = $request->package_parcel;
            $product->product_pattern    = $request->product_pattern;
            $product->size_chart         = $sizechart;

            $product->has_discount       = $request->has_discount;
            $product->discount_type      = $request->discount_type;
            $product->discount_value     = $request->discount_value;
            $product->min_order_amount   = $request->min_order_amount;
            $product->save();

            foreach ($request->product_colors as $index => $color) {
                $savedColor = ProductColor::create([
                    'product_master_id' => $product->id,
                    'color_name'        => $color['name'],
                    'color_code'        => $color['code'],
                ]);

                if (!empty($color['images'])) {
                    foreach ($color['images'] as $image) {
                        if ($image instanceof \Illuminate\Http\UploadedFile && $image->isValid()) {
                            $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                            $image->move(public_path('admin/uploads/products'), $imageName);

                            ProductImages::create([
                                'product_master_id' => $product->id,
                                'color_id'          => $savedColor->id,
                                'image'             => 'public/admin/uploads/products/' . $imageName,
                            ]);
                        }
                    }
                }
            }

            StockManage::create([
                'product_master_id' => $product->id,
                // 'product_quantity'  => $request->product_quantity
            ]);

            StockCreditDebit::create([
                'product_master_id' => $product->id,
                'creditDebit'       => 'Credit',
                // 'quantity'          => $request->product_quantity
            ]);

            return redirect()->route('product')->with('success', 'Product created successfully!');
        } catch (\Exception $e) {
            \Log::error('Product creation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to save product: ' . $e->getMessage());
        }
    }


}

    public function getProductData()
    {
        $product = ProductMaster::orderBy('id', 'desc')->get(); 
 

        return DataTables::of($product)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                $editUrl = route('product.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_product" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function EditProduct($id){
        
        $data['product_details'] = ProductMaster::find($id);
        $data['stock_details'] = StockManage::where('product_master_id' , $id)->first();
        $data['category'] =  Category::where('status' , 'Active')->get();
        $data['sub_category'] = SubCategory::where('status' , 'Active')->get();
        $data['product_colors'] = ProductColor::where('product_master_id', $id)->get();
        $data['product_images'] = ProductImages::where('product_master_id', $id)->get();
        $data['product'] = ProductMaster::with(['productColors.images'])->find($id);
        $data['brand'] = Brand::where('status' , 'Active')->get();
        $data['material'] = Material::where('status' , 'Active')->get();
        $data['pattern'] = Pattern::where('status' , 'Active')->get();
        $data['feature'] = ProductFeature::where('status' , 'Active')->get();
        $data['product_feature'] = ProductMaster::where('id', $id)->first();
        $data['product_type'] = ProductType::where('status' , 'Active')->get();
        return view('admin.product.edit' , compact('data'));
    }

    public function DestoryProduct($id){
        $product = ProductMaster::find($id);
        if(empty($product)){
            return response()->json([
                'result' => false,
                "message" => "Product Not Found."
            ]);
        }
        $product->delete();
        StockManage::where('product_master_id' , $id)->delete();
        StockCreditDebit::where('product_master_id' ,$id)->delete();
        ProductImages::where('product_master_id' , $id)->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }


    public function UpdateProduct(Request $request, $id)
    {
        // dd($request->all());
        $rules = [
            'product_category'      => 'required|integer',
            'product_sub_category'  => 'required|integer',
            'product_name'          => 'required|string|max:255',
            'product_code'          => 'required',
            'product_colors'        => 'required|array|min:1',
            'product_colors.*.name' => 'required|string|max:50',
            'product_colors.*.code' => 'required|string|max:7',
            // 'product_colors.*.images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sizes' => 'required|array|min:1',
            'w_s_price'                     => 'required|numeric',
            'm_r_price'                     => 'required|numeric',
            // 'product_quantity'      => 'required|integer',
            'product_short_desc'    => 'nullable|string|max:500',
            'product_desc'          => 'nullable|string',
            'product_brands'         => 'required|integer',
            'product_material'         => 'required|integer',
            'product_pattern'         => 'required|integer',
            'product_feature'         => 'required|array',
            'size_chart'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'product_feature.*'         => 'integer',
            'product_type'         => 'required|integer',
            'package_bundle'         => 'required|integer',
            'package_parcel'         => 'required|integer',
            
            // discount
            'has_discount'         => 'required|boolean',
            'discount_type'        => 'nullable|required_if:has_discount,1|in:fixed,percentage',
            'discount_value'       => 'nullable|required_if:has_discount,1|numeric|gt:0',
            'min_order_amount'     => 'nullable|required_if:has_discount,1|numeric|min:0',
        ];
        $messages = [
            'discount_value.gt' => 'Discount value must be greater than 0 when discount is enabled.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            // return 1;
             
            return redirect()->back()->withErrors($validator)->withInput()
            ->with('error', 'Please correct the highlighted errors.');
           
        }
        
        $product = ProductMaster::findOrFail($id);
        $sizechart = $product->size_chart;
            if ($request->hasFile('size_chart') && $request->file('size_chart')->isValid()) {
                $sizechartFile = $request->file('size_chart');
                $sizechartName = 'sizechart_' . time() . '_' . uniqid() . '.' . $sizechartFile->getClientOriginalExtension();
                $sizechartFile->move(public_path('admin/uploads/products/sizechart'), $sizechartName);
                $sizechart = 'public/admin/uploads/products/sizechart/' . $sizechartName;
            }
        try {

            
            $product->category_id        = $request->product_category;
            $product->sub_category_id    = $request->product_sub_category;
            $product->product_name       = $request->product_name;
            $product->product_code       = $request->product_code;
            $product->product_color      = json_encode($request->product_colors);
            $product->product_size        = json_encode($request->sizes);
            $product->w_s_price          = $request->w_s_price;
            $product->m_r_price          = $request->m_r_price;
            $product->product_short_desc = $request->product_short_desc;
            $product->product_desc       = $request->product_desc;
            $product->product_status     = $request->product_status ?? 'Active';
            $product->product_brands      = $request->product_brands;
            $product->product_material      = $request->product_material;
            $product->product_feature =  json_encode($request->product_feature);
            $product->product_type      = $request->product_type; 
            $product->package_bundle      = $request->package_bundle;
            $product->package_parcel      = $request->package_parcel;
            $product->product_pattern      = $request->product_pattern;
            $product->size_chart         = $sizechart;

            $product->has_discount       = $request->has_discount;
            $product->discount_type      = $request->discount_type;
            $product->discount_value     = $request->discount_value;
            $product->min_order_amount   = $request->min_order_amount;
            $product->save();

            // --- Handle Colors ---
            $existingColors = ProductColor::where('product_master_id', $id)->get();
            $requestedColorNames = collect($request->product_colors)->pluck('name')->map(fn($c) => strtolower($c))->toArray();

            // Delete removed colors
            foreach ($existingColors as $dbColor) {
                if (!in_array(strtolower($dbColor->color_name), $requestedColorNames)) {
                    $oldImages = ProductImages::where('color_id', $dbColor->id)->get();
                    foreach ($oldImages as $oldImg) {
                        $filePath = public_path(str_replace('public/', '', $oldImg->image));
                        if (file_exists($filePath)) @unlink($filePath);
                        $oldImg->delete();
                    }
                    $dbColor->delete();
                }
            }

            // Add/Update colors
            foreach ($request->product_colors as $color) {
                $dbColor = ProductColor::where('product_master_id', $id)
                    ->whereRaw('LOWER(color_name) = ?', [strtolower($color['name'])])
                    ->first();

                if ($dbColor) {
                    $dbColor->color_code = $color['code'];
                    $dbColor->save();
                    $colorId = $dbColor->id;
                } else {
                    $newColor = ProductColor::create([
                        'product_master_id' => $id,
                        'color_name'        => $color['name'],
                        'color_code'        => $color['code']
                    ]);
                    $colorId = $newColor->id;
                }

                // ---- Image Handling ----
                // Get remaining images selected by user
                $existingImageIds = $color['existing_images'] ?? [];
                $imagesToDelete = ProductImages::where('color_id', $colorId)
                    ->whereNotIn('id', $existingImageIds)
                    ->get();

                foreach ($imagesToDelete as $img) {
                    $filePath = public_path(str_replace('public/', '', $img->image));
                    if (file_exists($filePath)) @unlink($filePath);
                    $img->delete();
                }

                // Add new images
                if (isset($color['images'])) {
                    foreach ($color['images'] as $file) {
                        if ($file instanceof \Illuminate\Http\UploadedFile && $file->isValid()) {
                            $imageName = Str::uuid() . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path('admin/uploads/products'), $imageName);
                            ProductImages::create([
                                'product_master_id' => $id,
                                'color_id'          => $colorId,
                                'image'             => 'public/admin/uploads/products/' . $imageName,
                            ]);
                        }
                    }
                }
            }

            // --- Stock Manage ---
            // $stockManage = StockManage::where('product_master_id', $id)->first();
            // $oldQuantity = $stockManage->product_quantity;
            // $newQuantity = $request->product_quantity;

            // $status = null;
            // $difference = 0;
            // if ($newQuantity > $oldQuantity) {
            //     $status = "Credit";
            //     $difference = $newQuantity - $oldQuantity;
            // } elseif ($newQuantity < $oldQuantity) {
            //     $status = "Debit";
            //     $difference = $oldQuantity - $newQuantity;
            // }

            // $stockManage->product_quantity = $newQuantity;
            // $stockManage->save();

            // if ($status) {
            //     StockCreditDebit::create([
            //         'product_master_id' => $id,
            //         'creditDebit'       => $status,
            //         // 'quantity'          => $difference
            //     ]);
            // }

            return redirect()->route('product')->with('success', 'Product updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Product update failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update product: ' . $e->getMessage());
        }
    }



    // public function downloadProductImportSample()
    // {
    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();

    //     // Header row - these headers match your ProductStore expectations
    //     $headers = [
    //         'A1' => 'product_name',             // product_name
    //         'B1' => 'product_category_name',    // category name (NOT id)
    //         'C1' => 'product_sub_category_name',// subcategory name (NOT id)
    //         'D1' => 'product_brands_name',      // brand name (NOT id)
    //         'E1' => 'product_material_name',    // material name (NOT id)
    //         'F1' => 'product_pattern_name',     // pattern name (NOT id)
    //         'G1' => 'product_feature_names',    // comma separated feature names
    //         'H1' => 'product_type_name',        // product type name (NOT id)
    //         'I1' => 'package_bundle',           // integer
    //         'J1' => 'package_parcel',           // integer
    //         'K1' => 'sizes',                    // JSON array or comma separated (example uses JSON)
    //         'L1' => 'product_colors',           // JSON array [{"name":"Red","code":"#FF0000","images":"img1.jpg,img2.jpg"}]
    //         'M1' => 'w_s_price',                // wholesale price
    //         'N1' => 'm_r_price',                // mrp
    //         'O1' => 'product_quantity',         // integer (stock)
    //         'P1' => 'product_short_desc',
    //         'Q1' => 'product_desc',
    //         'R1' => 'product_status',           // 1 = active, 0 = inactive
    //         'S1' => 'has_discount',             // 1 or 0
    //         'T1' => 'discount_type',            // fixed or percentage (required if has_discount=1)
    //         'U1' => 'discount_value',           // numeric (required if has_discount=1)
    //         'V1' => 'min_order_amount',         // numeric (required if has_discount=1)
    //         'W1' => 'images',                   // comma separated image filenames (place these files in import images folder)
    //                    // optional if you store gst in subcategory - can be set here too
    //     ];

    //     // Write header cells
    //     foreach ($headers as $cell => $text) {
    //         $sheet->setCellValue($cell, $text);
    //     }

    //     // Example row 1 (discount enabled)
        // $sheet->setCellValue('A2', 'Sample Product Red');
        // $sheet->setCellValue('B2', 'Men'); // category name
        // $sheet->setCellValue('C2', 'Windcheater'); // subcategory name
        // $sheet->setCellValue('D2', 'Aashi');   // brand name
        // $sheet->setCellValue('E2', 'PVC');   // material
        // $sheet->setCellValue('F2', 'Checked');  // pattern
        // $sheet->setCellValue('G2', 'Seam Sealed,WaterProof'); // feature names
        // $sheet->setCellValue('H2', 'Long Coat'); // product type name
        // $sheet->setCellValue('I2', 12);
        // $sheet->setCellValue('J2', 24);

        // // sizes as JSON array example
        // $sheet->setCellValue('K2', '["S","M","L"]');

        // // colors as JSON array — each color can contain "images" as comma separated filenames
        // $sheet->setCellValue('L2', '[{"name":"Red","code":"#FF0000","images":"red_front.jpg(full image path),red_back.jpg(full image path)"},{"name":"Blue","code":"#0000FF","images":"blue_front.jpg"}]');

        // $sheet->setCellValue('M2', 500);   // w_s_price
        // $sheet->setCellValue('N2', 800);   // m_r_price
        // $sheet->setCellValue('O2', 50);    // quantity
        // $sheet->setCellValue('P2', 'Short description for red sample');
        // $sheet->setCellValue('Q2', 'Full product description for red sample.');
        // $sheet->setCellValue('R2', 1);     // active
        // $sheet->setCellValue('S2', 1);     // has discount
        // $sheet->setCellValue('T2', 'percentage');
        // $sheet->setCellValue('U2', 10);
        // $sheet->setCellValue('V2', 1000);
        // // images: all image filenames used in colors OR any additional images (comma separated)
        // $sheet->setCellValue('W2', 'red_front.jpg,red_back.jpg,blue_front.jpg');
        

        // // Example row 2 (no discount)
        // $sheet->setCellValue('A3', 'Sample Product Green');
        // $sheet->setCellValue('B3', 'Women');
        // $sheet->setCellValue('C3', 'Winter Cloath');
        // $sheet->setCellValue('D3', 'A-one');
        // $sheet->setCellValue('E3', 'Taping');
        // $sheet->setCellValue('F3', 'Striped');
        // $sheet->setCellValue('G3', 'Water Repellent');
        // $sheet->setCellValue('H3', 'Skirt Top');
        // $sheet->setCellValue('I3', 6);
        // $sheet->setCellValue('J3', 12);
        // $sheet->setCellValue('K3', '["M","L","XL"]');
        // $sheet->setCellValue('L3', '[{"name":"Green","code":"#00FF00","images":"green1.jpg(full image path)"}]');
        // $sheet->setCellValue('M3', 450);
        // $sheet->setCellValue('N3', 700);
        // $sheet->setCellValue('O3', 30);
        // $sheet->setCellValue('P3', 'Short desc green');
        // $sheet->setCellValue('Q3', 'Full desc green');
        // $sheet->setCellValue('R3', 1);
        // $sheet->setCellValue('S3', 0);
        // $sheet->setCellValue('T3', 'fixed');
        // $sheet->setCellValue('U3', '');
        // $sheet->setCellValue('V3', '');
        // $sheet->setCellValue('W3', 'green1.jpg');
        
    //     // Auto size columns (optional)
    //     foreach (range('A', 'X') as $col) {
    //         $sheet->getColumnDimension($col)->setAutoSize(true);
    //     }

    //     // File download
    //     $writer = new Xlsx($spreadsheet);
    //     $fileName = 'product_import_sample.xlsx';

    //     // Stream file to browser
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     $writer->save('php://output');
    //     exit;
    // }

   public function downloadProductImportSample()
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header row - added product_code after product_name, removed product_quantity
    $headers = [
        'A1' => 'product_name',             // product name
        'B1' => 'product_code',             // product code (new)
        'C1' => 'product_category_name',    // category name (NOT id)
        'D1' => 'product_sub_category_name',// subcategory name (NOT id)
        'E1' => 'product_brands_name',      // brand name (NOT id)
        'F1' => 'product_material_name',    // material name (NOT id)
        'G1' => 'product_pattern_name',     // pattern name (NOT id)
        'H1' => 'product_feature_names',    // comma separated feature names
        'I1' => 'product_type_name',        // product type name (NOT id)
        'J1' => 'package_bundle',           // integer
        'K1' => 'package_parcel',           // integer
        'L1' => 'sizes',                    // JSON array or comma separated
        'M1' => 'product_colors',           // JSON array
        'N1' => 'w_s_price',                // wholesale price
        'O1' => 'm_r_price',                // mrp
        'P1' => 'product_short_desc',
        'Q1' => 'product_desc',
        'R1' => 'product_status',           // 1 = active, 0 = inactive
        'S1' => 'has_discount',             // 1 or 0
        'T1' => 'discount_type',            // fixed or percentage
        'U1' => 'discount_value',           // numeric
        'V1' => 'min_order_amount',         // numeric
        'W1' => 'images',                   // comma separated image filenames
    ];

    // Write header cells
    foreach ($headers as $cell => $text) {
        $sheet->setCellValue($cell, $text);
    }

    // Example row 1 (discount enabled)
    $sheet->setCellValue('A2', 'JPS-414 Jimmy');
    $sheet->setCellValue('B2', 'SPRED001'); // product code
    $sheet->setCellValue('C2', 'Men'); // category name
    $sheet->setCellValue('D2', 'Windcheater'); // subcategory name
    $sheet->setCellValue('E2', 'Aashi');   // brand name
    $sheet->setCellValue('F2', 'PVC');   // material
    $sheet->setCellValue('G2', 'Checked');  // pattern
    $sheet->setCellValue('H2', 'Seam Sealed,WaterProof'); // feature names
    $sheet->setCellValue('I2', 'Long Coat'); // product type name
    $sheet->setCellValue('J2', 12);
    $sheet->setCellValue('K2', 24);
    $sheet->setCellValue('L2', '["S","M","L"]');
    $sheet->setCellValue('M2', '[{"name":"Red","code":"#FF0000","images":"red_front.jpg(full image path),red_back.jpg(full image path)"},{"name":"Blue","code":"#0000FF","images":"blue_front.jpg"}]');
    $sheet->setCellValue('N2', 500);   // w_s_price
    $sheet->setCellValue('O2', 800);   // m_r_price
    $sheet->setCellValue('P2', 'Short description for red sample');
    $sheet->setCellValue('Q2', 'Full product description for red sample.');
    $sheet->setCellValue('R2', 1);     // active
    $sheet->setCellValue('S2', 1);     // has discount
    $sheet->setCellValue('T2', 'percentage');
    $sheet->setCellValue('U2', 10);
    $sheet->setCellValue('V2', 1000);
    $sheet->setCellValue('W2', 'red_front.jpg,red_back.jpg,blue_front.jpg');

    // Example row 2 (no discount)
    $sheet->setCellValue('A3', 'JPS-406 Biker');
    $sheet->setCellValue('B3', 'SPGRN002'); // product code
    $sheet->setCellValue('C3', 'Women');
    $sheet->setCellValue('D3', 'Winter Cloath');
    $sheet->setCellValue('E3', 'A-one');
    $sheet->setCellValue('F3', 'Taping');
    $sheet->setCellValue('G3', 'Striped');
    $sheet->setCellValue('H3', 'Water Repellent');
    $sheet->setCellValue('I3', 'Skirt Top');
    $sheet->setCellValue('J3', 6);
    $sheet->setCellValue('K3', 12);
    $sheet->setCellValue('L3', '["M","L","XL"]');
    $sheet->setCellValue('M3', '[{"name":"Green","code":"#00FF00","images":"green1.jpg(full image path)"}]');
    $sheet->setCellValue('N3', 450);
    $sheet->setCellValue('O3', 700);
    $sheet->setCellValue('P3', 'Short desc green');
    $sheet->setCellValue('Q3', 'Full desc green');
    $sheet->setCellValue('R3', 1);
    $sheet->setCellValue('S3', 0);
    $sheet->setCellValue('T3', 'fixed');
    $sheet->setCellValue('U3', '');
    $sheet->setCellValue('V3', '');
    $sheet->setCellValue('W3', 'green1.jpg');

    // Auto size columns
    foreach (range('A', 'W') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // File download
    $writer = new Xlsx($spreadsheet);
    $fileName = 'product_import_sample.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"$fileName\"");
    $writer->save('php://output');
    exit;
}



    public function importPage(Request $request){
        return view('admin.product.import');
    }

    // public function importProductsFromExcel(Request $request)
    // {
    //     $request->validate([
    //         'import_file' => 'required|file|mimes:xlsx,xls'
    //     ]);

    //     try {
    //         $filePath = $request->file('import_file')->getRealPath();
    //         $spreadsheet = IOFactory::load($filePath);
    //         $sheet = $spreadsheet->getActiveSheet();
    //         $rows = $sheet->toArray(null, true, true, true);

    //         foreach ($rows as $index => $row) {
    //             if ($index === 1) continue;
    //             if (empty($row['A'])) continue;

    //             // Map names to IDs
    //             $categoryId    = Category::where('name', $row['B'])->where('status', 'Active')->value('id');
    //             $subCategoryId = SubCategory::where('name', $row['C'])->where('status', 'Active')->value('id');
    //             $brandId       = Brand::where('name', $row['D'])->where('status', 'Active')->value('id');
    //             $materialId    = Material::where('name', $row['E'])->where('status', 'Active')->value('id');
    //             $patternId     = Pattern::where('name', $row['F'])->where('status', 'Active')->value('id');
    //             $typeId        = ProductType::where('name', $row['H'])->where('status', 'Active')->value('id');

    //             // Features
    //             $featureNames = array_map('trim', explode(',', $row['G']));
    //             $featureIds = ProductFeature::whereIn('name', $featureNames)
    //                 ->where('status', 'Active')
    //                 ->pluck('id')->toArray();

    //             // Sizes
    //             $sizes = json_decode($row['K'], true);
    //             if (!is_array($sizes)) {
    //                 $sizes = array_map('trim', explode(',', $row['K']));
    //             }

    //             // Colors (fix for JSON/backslashes/CSV)
    //             $colors = json_decode(str_replace('\\', '/', $row['L']), true);
    //             if (!is_array($colors)) {
    //                 $colors = []; // default empty
    //             }

    //             // Normalize image paths inside colors
    //             foreach ($colors as &$color) {
    //                 if (!empty($color['images'])) {
    //                     $imagePaths = array_map('trim', explode(',', $color['images']));
    //                     $normalizedImages = [];
    //                     foreach ($imagePaths as $img) {
    //                         // Extract only file name (works for Windows & Linux paths)
    //                         $fileName = basename(str_replace('\\', '/', $img));
    //                         $normalizedImages[] = $fileName;
    //                     }
    //                     $color['images'] = implode(',', $normalizedImages);
    //                 }
    //             }
    //             unset($color);

    //             // Generate product code
    //             $nextId = (ProductMaster::max('id') ?? 0) + 1;
    //             $productCode = strtoupper(substr($row['A'], 0, 3)) . '-' . $nextId;

    //             // Save product
    //             $product = ProductMaster::create([
    //                 'category_id'        => $categoryId,
    //                 'sub_category_id'    => $subCategoryId,
    //                 'product_name'       => $row['A'],
    //                 'product_code'       => $productCode,
    //                 'product_brands'     => $brandId,
    //                 'product_color'      => json_encode($colors),
    //                 'product_size'       => json_encode($sizes),
    //                 'w_s_price'          => $row['M'],
    //                 'm_r_price'          => $row['N'],
    //                 'product_short_desc' => $row['P'],
    //                 'product_desc'       => $row['Q'],
    //                 'product_status'     => $row['R'],
    //                 'product_material'   => $materialId,
    //                 'product_feature'    => json_encode($featureIds),
    //                 'product_type'       => $typeId,
    //                 'package_bundle'     => $row['I'],
    //                 'package_parcel'     => $row['J'],
    //                 'product_pattern'    => $patternId,
    //                 'has_discount'       => $row['S'],
    //                 'discount_type'      => $row['T'],
    //                 'discount_value'     => $row['U'],
    //                 'min_order_amount'   => $row['V'],
    //                 'product_status'     => 'Active'
    //             ]);

    //             // Save colors & images
    //             foreach ($colors as $color) {
    //             $savedColor = ProductColor::create([
    //                 'product_master_id' => $product->id,
    //                 'color_name'        => $color['name'],
    //                 'color_code'        => $color['code'],
    //             ]);

    //             if (!empty($color['images'])) {
    //                 $imagesArr = array_map('trim', explode(',', $color['images']));
    //                 foreach ($imagesArr as $imagePath) {
    //                     // Normalize slashes (in case Windows-style path is given)
    //                     $imagePath = str_replace('\\', '/', $imagePath);

    //                     // Get just the file name from full path
    //                     $fileName = basename($imagePath);

    //                     // Destination folder in public
    //                     $destination = public_path('public/admin/uploads/products/' . $fileName);

    //                     // Copy the file if exists
    //                     if (file_exists($imagePath)) {
    //                         @copy($imagePath, $destination); // copy instead of move to keep original
    //                     }

    //                     // Save DB path (relative to public)
    //                     ProductImages::create([
    //                         'product_master_id' => $product->id,
    //                         'color_id'          => $savedColor->id,
    //                         'image'             => 'public/admin/uploads/products/' . $fileName,
    //                     ]);
    //                 }
    //             }
    //         }

    //             // Stock management
    //             StockManage::create([
    //                 'product_master_id' => $product->id,
    //                 // 'product_quantity'  => $row['O']
    //             ]);

    //             StockCreditDebit::create([
    //                 'product_master_id' => $product->id,
    //                 'creditDebit'       => 'Credit',
    //                 // 'quantity'          => $row['O']
    //             ]);
    //         }

    //         return redirect()->route('product')->with('success', 'Products imported successfully!');
    //     } catch (\Exception $e) {
    //         \Log::error('Product import failed: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
    //     }
    // }
    public function importProductsFromExcel(Request $request)
{
    $request->validate([
        'import_file' => 'required|file|mimes:xlsx,xls'
    ]);

    try {
        $filePath = $request->file('import_file')->getRealPath();
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        foreach ($rows as $index => $row) {
            if ($index === 1) continue; // skip header
            if (empty($row['A'])) continue; // skip empty rows

            // Map names to IDs
            $categoryId    = Category::where('name', $row['C'])->where('status', 'Active')->value('id');
            $subCategoryId = SubCategory::where('name', $row['D'])->where('status', 'Active')->value('id');
            $brandId       = Brand::where('name', $row['E'])->where('status', 'Active')->value('id');
            $materialId    = Material::where('name', $row['F'])->where('status', 'Active')->value('id');
            $patternId     = Pattern::where('name', $row['G'])->where('status', 'Active')->value('id');
            $typeId        = ProductType::where('name', $row['I'])->where('status', 'Active')->value('id');

            // Features
            $featureNames = array_map('trim', explode(',', $row['H']));
            $featureIds = ProductFeature::whereIn('name', $featureNames)
                ->where('status', 'Active')
                ->pluck('id')->toArray();

            // Sizes
            $sizes = json_decode($row['L'], true);
            if (!is_array($sizes)) {
                $sizes = array_map('trim', explode(',', $row['L']));
            }

            // Colors (fix for JSON/backslashes/CSV)
            $colors = json_decode(str_replace('\\', '/', $row['M']), true);
            if (!is_array($colors)) {
                $colors = [];
            }

            // Normalize image paths inside colors
            foreach ($colors as &$color) {
                if (!empty($color['images'])) {
                    $imagePaths = array_map('trim', explode(',', $color['images']));
                    $normalizedImages = [];
                    foreach ($imagePaths as $img) {
                        $fileName = basename(str_replace('\\', '/', $img));
                        $normalizedImages[] = $fileName;
                    }
                    $color['images'] = implode(',', $normalizedImages);
                }
            }
            unset($color);

            // Save product (product_code comes directly from Excel column B)
            $product = ProductMaster::create([
                'category_id'        => $categoryId,
                'sub_category_id'    => $subCategoryId,
                'product_name'       => $row['A'],
                'product_code'       => $row['B'], // <-- Direct from Excel
                'product_brands'     => $brandId,
                'product_color'      => json_encode($colors),
                'product_size'       => json_encode($sizes),
                'w_s_price'          => $row['N'],
                'm_r_price'          => $row['O'],
                'product_short_desc' => $row['P'],
                'product_desc'       => $row['Q'],
                'product_status'     => $row['R'],
                'product_material'   => $materialId,
                'product_feature'    => json_encode($featureIds),
                'product_type'       => $typeId,
                'package_bundle'     => $row['J'],
                'package_parcel'     => $row['K'],
                'product_pattern'    => $patternId,
                'has_discount'       => $row['S'],
                'discount_type'      => $row['T'],
                'discount_value'     => $row['U'],
                'min_order_amount'   => $row['V'],
                'product_status'     => 'Active'
            ]);

            // Save colors & images
            foreach ($colors as $color) {
                $savedColor = ProductColor::create([
                    'product_master_id' => $product->id,
                    'color_name'        => $color['name'],
                    'color_code'        => $color['code'],
                ]);

                if (!empty($color['images'])) {
                    $imagesArr = array_map('trim', explode(',', $color['images']));
                    foreach ($imagesArr as $imagePath) {
                        $imagePath = str_replace('\\', '/', $imagePath);
                        $fileName = basename($imagePath);
                        $destination = public_path('public/admin/uploads/products/' . $fileName);

                        if (file_exists($imagePath)) {
                            @copy($imagePath, $destination);
                        }

                        ProductImages::create([
                            'product_master_id' => $product->id,
                            'color_id'          => $savedColor->id,
                            'image'             => 'public/admin/uploads/products/' . $fileName,
                        ]);
                    }
                }
            }

            // Stock management (removed product_quantity)
            StockManage::create([
                'product_master_id' => $product->id
            ]);

            StockCreditDebit::create([
                'product_master_id' => $product->id,
                'creditDebit'       => 'Credit'
            ]);
        }

        return redirect()->route('product')->with('success', 'Products imported successfully!');
    } catch (\Exception $e) {
        \Log::error('Product import failed: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
    }
}



}
