<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\ProductMaster;
use App\Models\ProductColor;
use App\Models\Category;
use App\Models\SubCategory;

use App\Models\Brand;
use App\Models\Material;
use App\Models\Pattern;
use App\Models\ProductType;
use App\Models\ProductFeature;
use Illuminate\Support\Facades\Validator;
use App\Services\NotificationService;
class CartApiController extends Controller
{
    protected $notificationService;

    // inject service here
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function addToCart(Request $request)
    {
        
        $salesman = auth()->user();
        $validator = Validator::make($request->all(), [
            'product_id'                => 'required|exists:product_masters,id',
            'qunitity_type'             => 'required|in:parcel,bundle',
            'quantity'                  => 'required|numeric|min:1',
            'piece'                     => 'nullable|numeric|min:0',
            'size_color_quntity_price'  => 'nullable|array',
            'size_color_quntity_price.*.size'   => 'nullable|string',
            'size_color_quntity_price.*.color'  => 'nullable|string',
            'size_color_quntity_price.*.price'  => 'nullable|numeric|min:0',
            'cart_id'                   => 'nullable|exists:carts,id'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ]);
        }

        $cart = null;
        if ($request->cart_id) {
            $cart = Cart::find($request->cart_id);
        } else {
            $cart = Cart::where('sales_man_id', $salesman->id)
                        ->where('product_id', $request->product_id)
                        ->first();
        }

        if (!$cart) {
            $cart = new Cart();
            $cart->sales_man_id = $salesman->id;
            $cart->product_id   = $request->product_id;
        }

        $cart->qunitity_type = $request->qunitity_type;  // "parcel" or "bundle"
        $cart->quantity = $request->quantity;
        $cart->piece = $request->piece;
        $cart->size_color_quntity_price = json_encode($request->size_color_quntity_price, true);
        $cart->save();

        //Create Notification log
        // Check if cart already exists
        if (isset($cart->id) && $cart->wasRecentlyCreated) {
            $message = "Product Added In Cart Successfully, Cart ID - {$cart->id}.";
        } else {
            // Existing Cart Updated
            $message = "Cart Updated Successfully, Cart ID - {$cart->id}.";
        }

        $notification = $this->notificationService->createNotification(
            $salesman->id,
            'SalesMan',
            "Add to Cart",
            "Cart",
            $message
        );


        return response()->json([
            'result'  => true,
            'message' => $request->cart_id || $cart->wasRecentlyCreated === false
                            ? 'Cart item updated successfully.'
                            : 'Item added to cart successfully.'
        ]);
    }


    public function cartListing($id)
    {
        $salesman = auth()->user()->id;
        $cartItems = Cart::where('sales_man_id', $id)->get();
        // return $cartItems;
        $products = [];

        foreach ($cartItems as $cartItem) {
            $product = ProductMaster::with(['productColors.images'])
                ->where('id', $cartItem->product_id)
                ->where('product_status', 'Active')
                ->first();

            if (!$product) {
                return response()->json([
                    'result' => false,
                    'message' => 'Product not found.'
                ]);
            }

            // ---- Colors & Images ----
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

            // ---- Price & Discount ----
            $piece = $cartItem->piece ?? 0;
            $product_price = $product->w_s_price; // per unit wholesale price
            $total_price = $product_price * $piece;

            $discount_amount = 0;
            if ($product->has_discount && $total_price >= $product->min_order_amount) {
                if ($product->discount_type === 'fixed') {
                    $eligible_blocks = floor($total_price / $product->min_order_amount);
                    $discount_amount = $eligible_blocks * $product->discount_value;
                } elseif ($product->discount_type === 'percentage') {
                    $discount_amount = ($total_price * $product->discount_value) / 100;
                }
            }

            // ---- GST Calculation ----
            $gst_percentage = SubCategory::where('id', $product->sub_category_id)->value('gst_percentage') ?? 0;
            $price_after_discount = $total_price - $discount_amount;
            $gst_amount = ($price_after_discount * $gst_percentage) / 100;

            // ---- Final Price ----
            $final_price = $price_after_discount + $gst_amount;

            // ---- Build Product Response ----
            $products[] = [
                'cart_id'                   => $cartItem->id,
                'product_id'                => $product->id,
                'product_name'              => $product->product_name,
                'product_code'              => $product->product_code,
                'product_short_desc'        => $product->product_short_desc,
                'product_description'       => $product->product_desc,
                'product_status'            => $product->product_status,
                'product_category_id'       => Category::where('id',$product->category_id)->value('name'),
                'product_sub_category_id'   => SubCategory::where('id',$product->sub_category_id)->value('name'),
                'product_brands'            => Brand::where('id',$product->product_brands)->value('name') ?? '',
                'product_material'          => Material::where('id',$product->product_material)->value('name') ?? '',
                'product_type'              => ProductType::where('id',$product->product_type)->value('name') ?? '',
                'product_pattern'           => Pattern::where('id',$product->product_pattern)->value('name') ?? '',
                'package_bundle'            => $product->package_bundle,
                'package_parcel'            => $product->package_parcel,
                'package_type_bundle'       => "Quantity per Bundle:",
                'package_type_bundle_value' => $product->package_bundle,
                'package_type_parcel'       => "Quantity per Parcel:",
                'package_type_parcel_value' => $product->package_parcel,
                'w_s_price'                 => number_format($product_price, 2, '.', ''),
                'm_r_price'                 => $product->m_r_price,
                'product_size'              => json_decode($product->product_size, true),
                'colors'                    => $color_with_images,

                // ---- Cart Fields ----
                'piece'                     => $piece,
                'quantity'                  => $cartItem->quantity ?? 0,
                'quantity_type'             => $cartItem->qunitity_type ?? '',

                // ---- Price Breakdown ----
                'product_price'             => number_format($product_price, 2, '.', ''),
                'total_price'               => number_format($total_price, 2, '.', ''),
                'price_after_discount'      => number_format($price_after_discount, 2, '.', ''),
                'discount_applicable'       => $discount_amount > 0 ? 'yes' : 'no',
                'discount_amount'           => number_format($discount_amount, 2, '.', ''),
                'gst_percentage'            => $gst_percentage,
                'gst_amount'                => number_format($gst_amount, 2, '.', ''),
                'final_price'               => number_format($final_price, 2, '.', ''),

                // ---- Notes ----
                'notes'                     => "Discount and GST are calculated based on wholesale price."
            ];
        }

        return response()->json([
            'result' => true,
            'message' => 'Cart items retrieved successfully.',
            'data'   => $products
        ]);
    }


    // public function deleteCart(Request $request)
    // {
    //     $salesman = auth()->user();

    //     // Conditional validation
    //     $validator = Validator::make($request->all(), [
    //         'cart_id'   => 'required_without:cartIds|exists:carts,id',
    //         'cartIds'   => 'required_without:cart_id|array',
    //         'cartIds.*' => 'exists:carts,id'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'result'  => false,
    //             'message' => 'Cart id or cartIds are required.',
    //             'errors'  => $validator->errors(),
    //         ], 422);
    //     }

    //     $cartsIds = '';

    //     // Handle deletion
    //     if ($request->has('cartIds')) {
    //         // return 1;
    //         // Delete multiple carts
    //         $cartsIds = $request->cartIds;
    //         Cart::whereIn('id', $request->cartIds)
    //             ->where('sales_man_id', $salesman->id)
    //             ->delete();
    //     } else {
    //         // Delete single cart
    //         // return 2;
    //         $cartsIds =  $request->cart_id;
    //         Cart::where('id', $request->cart_id)
    //             ->where('sales_man_id', $salesman->id)
    //             ->delete();
    //     }


    //     //Create Notification log
    //     $notification = $this->notificationService->createNotification(
    //         $salesman->id,
    //         'SalesMan',
    //         "Remove From Cart",
    //         "Cart",
    //         "Product Deleted from Cart successfully, Deleted Cart id - {$cartsIds}"
    //     );


    //     return response()->json([
    //         'result'  => true,
    //         'message' => 'Cart item(s) deleted successfully.'
    //     ]);
    // }

    public function deleteCart(Request $request)
    {
        $salesman = auth()->user();

        // Conditional validation
        $validator = Validator::make($request->all(), [
            'cart_id'   => 'required_without:cartIds|exists:carts,id',
            'cartIds'   => 'required_without:cart_id|array',
            'cartIds.*' => 'exists:carts,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result'  => false,
                'message' => 'Cart id or cartIds are required.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $cartsIds = '';

        // Handle deletion
        if ($request->has('cartIds')) {
            $cartsIds = $request->cartIds;
            Cart::whereIn('id', $request->cartIds)
                ->where('sales_man_id', $salesman->id)
                ->delete();
        } else {
            $cartsIds = $request->cart_id;
            Cart::where('id', $request->cart_id)
                ->where('sales_man_id', $salesman->id)
                ->delete();
        }

        // Convert to string if array
        $cartsIdsStr = is_array($cartsIds) ? implode(',', $cartsIds) : $cartsIds;

        //Create Notification log
        $notification = $this->notificationService->createNotification(
            $salesman->id,
            'SalesMan',
            "Remove From Cart",
            "Cart",
            "Product Deleted from Cart successfully, Deleted Cart id(s) - {$cartsIdsStr}"
        );

        return response()->json([
            'result'  => true,
            'message' => 'Cart item(s) deleted successfully.'
        ]);
    }


}
