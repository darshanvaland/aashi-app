<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\ProductMaster;
use App\Models\ProductColor;
use App\Models\Category;
use App\Models\SubCategory;

use App\Models\Brand;
use App\Models\Material;
use App\Models\Pattern;
use App\Models\ProductType;
use App\Models\ProductFeature;

class ProductApiController extends Controller
{

    // Product Details API
    public function getproductDeatils($id)
    {
        try {
            $product = ProductMaster::with(['productColors', 'productColors.images'])->where('id', $id)
                ->where('product_status', 'Active')
                ->first();
            
            // return $product;
            if (!$product) {
                return response()->json([
                    'result' => false,
                    'message' => 'Product not found.'
                ], 404);
            }
            
            $colors =  $product->productColors;
            foreach ($colors as $color) {
                $images = $color->images->pluck('image')->map(function ($path) {
                    return asset($path);
                })->toArray();

                $color_with_images[] = [
                    'color_id' => $color->id,
                    'color' => $color->color_name,
                    'color_code' => $color->color_code,
                    'images' => $images,
                ]; 
            }

            $productFeatureIds = [];

            if (!empty($product->product_feature)) {
                // If stored as JSON string like "[1,2,3]"
                if (is_string($product->product_feature) && str_starts_with($product->product_feature, '[')) {
                    $productFeatureIds = json_decode($product->product_feature, true) ?? [];
                } 
                // If stored as comma-separated string like "1,2,3"
                elseif (is_string($product->product_feature)) {
                    $productFeatureIds = explode(',', $product->product_feature);
                }
                // If already an array (rare case)
                elseif (is_array($product->product_feature)) {
                    $productFeatureIds = $product->product_feature;
                }
            }

            $product_features = !empty($productFeatureIds)
                ? ProductFeature::whereIn('id', $productFeatureIds)->get()
                : collect();

            $product_feature = [];
            foreach ($product_features as $feature) {
                $product_feature[] = [
                    'id'   => $feature->id,
                    'name' => $feature->name,
                    'icon' => asset($feature->image)
                ];
            }



            $data[] = [
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'product_code' => $product->product_code,
                'product_short_desc' => $product->product_short_desc,
                'product_description' => $product->product_desc,
                'product_status' => $product->product_status,
                'product_category_id' => Category::where('id',$product->category_id)->value('name'),
                'product_sub_category_id' =>SubCategory::where('id' , $product->sub_category_id)->value('name'),

                'product_brands' => Brand::where('id' , $product->product_brands)->value('name') ?? '',
                'product_material' =>Material::where('id' , $product->product_material)->value('name') ?? '',
                
                'product_type' => ProductType::where('id' ,  $product->product_type)->value('name') ?? '',
                'product_pattern' =>Pattern::where('id' ,  $product->product_pattern)->value('name') ?? '',
                
                'package_bundle' => $product->package_bundle,
                'package_parcel' => $product->package_parcel,
                'package_type_bundle' => "Quantity per Bundle:",
                'package_type_bundle_value' => $product->package_bundle,
                'package_type_parcel' => "Quantity per Parcel:",
                'package_type_parcel_value' => $product->package_parcel,
                'gst_percentage'    => SubCategory::where('id' , $product->sub_category_id)->value('gst_percentage'),
                'w_s_price'          => $product->w_s_price,
                'm_r_price'          => $product->m_r_price,
                'offline_discount_applicable' => $product->has_discount ? 'Yes' : 'No',
                'offline_discount_type' => $product->discount_type,
                'offline_discount_min_order_amount' => $product->min_order_amount,
                'offline_discount_value' => $product->discount_value,
                'product_size'          => json_decode($product->product_size, true),
                'size_chart'         => $product->size_chart ? asset($product->size_chart) : null,
                'product_feature' => $product_feature,
                'colors' => $color_with_images ?? [],

            ];
            // return 11111;
            return response()->json([
                'result' => true,
                'message' => 'Product details fetched successfully.',
                'data' => $data
            ]);

        } catch (JWTException $e) {
            return response()->json([
                'result' => false,
                'message' => 'Token is invalid or expired.',
                'error' => $e->getMessage()
            ], 401);
        } catch (\Exception $e) {
            return response()->json([
                'result' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // New Arrivals Products API
    public function newArrivals(Request $request)
    {

        $limit = $request->get('limit', 8);

        $products = ProductMaster::with(['productColors.images'])
                ->whereNull('deleted_at')
                ->where('product_status', 'Active')
                ->orderBy('created_at', 'desc')
                ->take($limit)
                ->get();

        $response = [];

        foreach ($products as $product) {
            $colors = $product->productColors;
            $response[] = [
               
                'id'                      => $product->id,
                'product_name'            => $product->product_name,
                'product_code'            => $product->product_code,
                'product_short_desc'      => $product->product_short_desc,
                'product_description'     => $product->product_desc,
                'product_status'          => $product->product_status,
                'product_category_id' => Category::where('id',$product->category_id)->value('name'),
                'product_sub_category_id' =>SubCategory::where('id' , $product->sub_category_id)->value('name'),
                'w_s_price'          => $product->w_s_price,
                'm_r_price'          => $product->m_r_price,
                'product_size'          => json_decode($product->product_size, true),
                'colors'                  => $colors->map(function ($color) {
                    return [
                        'color_id'   => $color->id,
                        'color_name' => $color->color_name,
                        'color_code' => $color->color_code,
                        'images'     => $color->images->pluck('image')->map(function ($path) {
                            return asset($path);
                        })->toArray(),
                    ];
                })->toArray(),
            ];
        }

        return response()->json([
            'result'  => true,
            'message' => 'New arrivals fetched successfully.',
            'data'    => $response
        ]);
    }

    // Product Lisitng API
    public function allProducts(Request $request)
    {
        $data = [];

        $categoryName = $request->get('category');
        $sortOption   = $request->get('sort_by'); // sort_by_low_to_high | sort_by_high_to_low

        // Category filter
        $categoryIdsFilter = [];
        if (!empty($categoryName)) {
            $categoryIdsFilter = Category::where('name', $categoryName)
                                        ->where('status', 'Active')
                                        ->pluck('id')
                                        ->toArray();
        }

        $limit  = $request->get('limit', 10);
        $search = $request->get('search', '');

        $searchCategoryIds    = [];
        $searchSubCategoryIds = [];

        if (!empty($search)) {
            $searchCategoryIds    = Category::where('name', 'LIKE', "%{$search}%")->pluck('id')->toArray();
            $searchSubCategoryIds = SubCategory::where('name', 'LIKE', "%{$search}%")->pluck('id')->toArray();
        }

        $query = ProductMaster::with(['productColors.images'])
                    ->whereNull('deleted_at')
                    ->where('product_status', 'Active');

        if (!empty($categoryIdsFilter)) {
            $query->whereIn('category_id', $categoryIdsFilter);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search, $searchCategoryIds, $searchSubCategoryIds) {
                $q->where('product_name', 'LIKE', "%{$search}%")
                ->orWhere('product_code', 'LIKE', "%{$search}%")
                ->orWhere('product_short_desc', 'LIKE', "%{$search}%")
                ->orWhere('product_desc', 'LIKE', "%{$search}%");

                if (!empty($searchCategoryIds)) {
                    $q->orWhereIn('category_id', $searchCategoryIds);
                }
                if (!empty($searchSubCategoryIds)) {
                    $q->orWhereIn('sub_category_id', $searchSubCategoryIds);
                }
            });
        }

        
        $products = $query->get();

        foreach ($products as $product) {
            // Directly use single wholesale price
            $product->min_price = (float) $product->w_s_price;
        }

        // Sorting based on selected option
        if ($sortOption === 'sort_by_low_to_high') {
            $products = $products->sortBy('min_price')->values();
        } elseif ($sortOption === 'sort_by_high_to_low') {
            $products = $products->sortByDesc('min_price')->values();
        } else {
            $products = $products->sortByDesc('created_at')->values();
        }


        $products = $products->take($limit);

        $categoryNames = Category::whereIn('id', $products->pluck('category_id'))->pluck('name', 'id');
        $subCategoryNames = SubCategory::whereIn('id', $products->pluck('sub_category_id'))->pluck('name', 'id');

        foreach ($products as $product) {
            $color_with_images = [];
            foreach ($product->productColors as $color) {
                $images = $color->images->pluck('image')->map(fn($path) => asset($path))->toArray();
                $color_with_images[] = [
                    'color_id'   => $color->id,
                    'color'      => $color->color_name,
                    'color_code' => $color->color_code,
                    'images'     => $images,
                ];
            }

            $data[] = [
                'product_id'            => $product->id,
                'product_name'          => $product->product_name,
                'product_code'          => $product->product_code,
                'product_short_desc'    => $product->product_short_desc,
                'product_description'   => $product->product_desc,
                'product_status'        => $product->product_status,
                'product_category'      => $categoryNames[$product->category_id] ?? null,
                'product_sub_category'  => $subCategoryNames[$product->sub_category_id] ?? null,
                'min_price'             => $product->min_price,
                'product_brands' => Brand::where('id' , $product->product_brands)->value('name') ?? '',
                'product_material' =>Material::where('id' , $product->product_material)->value('name') ?? '',
                
                'product_type' => ProductType::where('id' ,  $product->product_type)->value('name') ?? '',
                'product_pattern' =>Pattern::where('id' ,  $product->product_pattern)->value('name') ?? '',
                'package_bundle' => $product->package_bundle,
                'package_parcel' => $product->package_parcel,
                'package_type_bundle' => "Quantity per Bundle:",
                'package_type_bundle_value' => $product->package_bundle,
                'package_type_parcel' => "Quantity per Parcel:",
                'package_type_parcel_value' => $product->package_parcel,
                'w_s_price'          => $product->w_s_price,
                'm_r_price'          => $product->m_r_price,
                'product_size'          => json_decode($product->product_size, true),
                'colors'                => $color_with_images
            ];
        }

        return response()->json([
            'result'  => true,
            'message' => 'Products fetched successfully.',
            'data'    => $data
        ]);
    }

    // Filter List API
    public function filterProducts()
    {
        $token = JWTAuth::getToken();
        if (!$token) {
            return response()->json([
                'result' => false,
                'message' => 'Token is required.'
            ], 400);
        }

        $user = JWTAuth::authenticate($token);

    
        $products = ProductMaster::where('product_status', 'Active')->get();

        $allSizes = [];

        foreach ($products as $product) {
            $decoded = json_decode($product->product_size, true); // gives ["XS","S","M"]

            if (!empty($decoded) && is_array($decoded)) {
                $allSizes = array_merge($allSizes, $decoded);
            }
        }

        $allSizes = array_values(array_unique($allSizes));

        
        $colors = ProductColor::pluck('color_name')->unique()->values();

        $types = Category::where('status', 'Active')->pluck('name')->unique()->values();

        $brand = Brand::where('status', 'Active')->pluck('name')->unique()->values();

        $material = Material::where('status', 'Active')->pluck('name')->unique()->values();

        $pattern = Pattern::where('status', 'Active')->pluck('name')->unique()->values();

        $returnData = [
            [
                "title"  => "Quick Filter",
                "values" => ["Latest Products"]
            ],
            [
                "title"  => "Size",
                "values" => $allSizes ?? []
            ],
            [
                "title"  => "Color",
                "values" => $colors ?? []
            ],
            [
                "title"  => "Brand",
                "values" => $brand ?? []
            ],
            [
                "title"  => "Material",
                "values" => $material ?? []
            ],
            [
                "title"  => "Type",
                "values" => $types ?? []
            ],
            [
                "title"  => "Pattern",
                "values" => $pattern ?? []  
            ],
        ];

        return response()->json([
            'result'  => true,
            'message' => 'Filter options fetched successfully.',
            'data'    => $returnData
        ]);
    }

    // Filter Products List API
    public function filterProductsList(Request $request)
    {

        $limit      = $request->input('limit', 10);
        $sortOption = $request->input('sort_by'); 

        $categories = $request->input('category', []);  // array
        $sizes      = $request->input('size', []);      // array
        $colors     = $request->input('color', []);     // array

        $brands     = $request->input('brand', []);     // array
        $materials  = $request->input('material', []);  // array
        $patterns   = $request->input('pattern', []);   // array
        $types      = $request->input('type', []);      // array

        // Base query
        $query = ProductMaster::with(['productColors.images', ])
                    ->whereNull('deleted_at')
                    ->where('product_status', 'Active');

        // Category filter
        if (!empty($categories)) {
            $categoryIds = Category::whereIn('name', $categories)->pluck('id')->toArray();
            $query->whereIn('category_id', $categoryIds);
        }
        // Brand filter
        if (!empty($brands)) {
            $brandIds = Brand::whereIn('name', $brands)->pluck('id')->toArray();
            $query->whereIn('product_brands', $brandIds);
        }
        // Material filter
        if (!empty($materials)) {
            $materialIds = Material::whereIn('name', $materials)->pluck('id')->toArray();
            $query->whereIn('product_material', $materialIds);
        }
        // Pattern filter
        if (!empty($patterns)) {
            $patternIds = Pattern::whereIn('name', $patterns)->pluck('id')->toArray();
            $query->whereIn('product_pattern', $patternIds);
        }
        // Type filter
        if (!empty($types)) {
            $typeIds = ProductType::whereIn('name', $types)->pluck('id')->toArray();
            $query->whereIn('product_type', $typeIds);
        }

        // Color filter (products that have matching colors)
        if (!empty($colors)) {
            $query->whereHas('productColors', function ($q) use ($colors) {
                $q->whereIn('color_name', $colors);
            });
        }

        // Fetch products (size filter handled in PHP)
        $products = $query->get();

         // ----- Size filter -----
        $filteredProducts = $products->filter(function ($product) use ($sizes) {
            if (!empty($sizes)) {
                $decoded = json_decode($product->product_size, true);
                return !empty(array_intersect((array) $decoded, $sizes));
            }
            return true;
        });

        // ----- Sorting -----
        if ($sortOption === 'sort_by_low_to_high') {
            $filteredProducts = $filteredProducts->sortBy('w_s_price')->values();
        } elseif ($sortOption === 'sort_by_high_to_low') {
            $filteredProducts = $filteredProducts->sortByDesc('w_s_price')->values();
        } else {
            $filteredProducts = $filteredProducts->sortByDesc('created_at')->values();
        }

        // ----- Pagination -----
        $finalProducts = $filteredProducts->take($limit);

        // ----- Prepare Response -----
        $data = [];
        foreach ($finalProducts as $product) {
            $decodedSizeData = 

            $color_with_images = [];
            foreach ($product->productColors as $color) {
                $images = $color->images->pluck('image')->map(fn($path) => asset($path))->toArray();
                $color_with_images[] = [
                    'color_id'   => $color->id,
                    'color'      => $color->color_name,
                    'color_code' => $color->color_code,
                    'images'     => $images,
                ];
            }

            $data[] = [
                'product_id'            => $product->id,
                'product_name'          => $product->product_name,
                'product_code'          => $product->product_code,
                'product_short_desc'    => $product->product_short_desc,
                'product_description'   => $product->product_desc,
                'product_status'        => $product->product_status,
                'product_category'      => Category::where('id' , $product->category_id)->value('name') ?? '',
                'product_sub_category'  => SubCategory::where('id' , $product->sub_category_id)->value('name') ?? '',
                'min_price'             => $product->min_price,
                'product_brands' => Brand::where('id' , $product->product_brands)->value('name') ?? '',
                'product_material' =>Material::where('id' , $product->product_material)->value('name') ?? '',
                
                'product_type' => ProductType::where('id' ,  $product->product_type)->value('name') ?? '',
                'product_pattern' =>Pattern::where('id' ,  $product->product_pattern)->value('name') ?? '',
                'package_bundle' => $product->package_bundle,
                'package_parcel' => $product->package_parcel,
                'package_type_bundle' => "Quantity per Bundle:",
                'package_type_bundle_value' => $product->package_bundle,
                'package_type_parcel' => "Quantity per Parcel:",
                'package_type_parcel_value' => $product->package_parcel,
                'w_s_price'          => $product->w_s_price,
                'm_r_price'          => $product->m_r_price,
                'product_size'          => json_decode($product->product_size, true),
                'colors'                => $color_with_images
            ];
        }

        return response()->json([
            'result'  => true,
            'message' => 'Products fetched successfully using filters.',
            'data'    => $data
        ]);
    }

    // Similar Products API
    public function similarProducts($product_id){
        $product = ProductMaster::with(['productColors', 'productColors.images'])->where('id', $product_id)
                ->where('product_status', 'Active')
                ->first();

        $product_brands = $product->product_brands;

        $product_material = $product->product_material;

        

        $product_type = $product->product_type;
        // return response()->json([
        //     'result' => true,
        //     'message' => 'Product details fetched successfully.',
        //     'data' => $product
        // ]);
        $similarProducts = ProductMaster::with(['productColors.images'])
            ->where('product_status', 'Active')
            ->where('id', '!=', $product_id)
            ->where(function($query) use ($product_brands, $product_material, $product_type) {
                $query->where('product_brands', $product_brands)
                      ->orWhere('product_material', $product_material)
                      
                      ->orWhere('product_type', $product_type);
            })
            ->get();
        // return $similarProducts;

        $data = [];
        foreach ($similarProducts as $similarProduct) {
        
            $color_with_images = [];
            foreach ($similarProduct->productColors as $color) {
                $images = $color->images->pluck('image')->map(fn($path) => asset($path))->toArray();
                $color_with_images[] = [
                    'color_id'   => $color->id,
                    'color'      => $color->color_name,
                    'color_code' => $color->color_code,
                    'images'     => $images,
                ];
            }
            
            $data[] = [
                'product_id'            => $similarProduct->id,
                'product_name'          => $similarProduct->product_name,
                'product_code'          => $similarProduct->product_code,
                'product_short_desc'    => $similarProduct->product_short_desc,
                'product_description'   => $similarProduct->product_desc,
                'product_status'        => $similarProduct->product_status,
                'product_category'      => Category::where('id', $similarProduct->category_id)->value('name') ?? '',
                'product_sub_category'  => SubCategory::where('id', $similarProduct->sub_category_id)->value('name') ?? '',
                'min_price'             => $similarProduct->min_price,
                'product_brands'        => Brand::where('id' , $similarProduct->product_brands)->value('name') ?? '',
                'product_material'      => Material::where('id' , $similarProduct->product_material)->value('name') ?? '',
                
                'product_type'          => ProductType::where('id' ,  $similarProduct->product_type)->value('name') ?? '',
                'product_pattern'       =>Pattern::where('id' ,  $similarProduct->product_pattern)->value('name') ?? '',
                'package_bundle'        => $similarProduct->package_bundle,
                'package_parcel'        => $similarProduct->package_parcel,
                'package_type_bundle'   => "Quantity per Bundle:",
                'package_type_bundle_value' => $similarProduct->package_bundle,
                'package_type_parcel'   => "Quantity per Parcel:",
                'package_type_parcel_value' => $similarProduct->package_parcel,
                'w_s_price'             => $product->w_s_price,
                'm_r_price'             => $product->m_r_price,
                'product_size'          => json_decode($product->product_size, true),
                'colors'                => $color_with_images
            ];


        }
        return response()->json([
            'result'  => true,
            'message' => 'Similar products fetched successfully.',
            'data'    => $data
        ]);


    }

    

}
