<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderProducts;
use App\Models\ProductMaster;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Cart;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Services\NotificationService;

class OrderApiController extends Controller
{
    protected $notificationService;

    // inject service here
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function CreateOrder(Request $request)
    { 
        $salesman = auth()->user();

        // $validator = Validator::make($request->all(), [
        //     'saler_type' => 'required|in:wholesaler,retailer',
        //     'total_discount' => 'required|numeric|min:0',
        //     'total_amount' => 'required|numeric|min:0',
        //     'full_name' => 'required|string|max:255',
        //     'company_name' => 'nullable|string|max:255',
        //     'company_address' => 'nullable|string|max:255',
        //     'company_state' => 'nullable|string|max:255',
        //     'company_city' => 'nullable|string|max:255',
        //     'other_address' => 'nullable|string|max:255',
        //     'other_state' => 'nullable|string|max:255',
        //     'other_city' => 'nullable|string|max:255',
        //     'contact_no' => 'required|string|max:15',
        //     'email' => 'required|email|max:255',
        //     'pan_number' => 'nullable|string|max:15',
        //     'gst_number' => 'nullable|string|max:15',
        //     'expected_delivery_time' => 'required|date_format:Y-m-d H:i:s',
        //     'transportation_name' => 'nullable|string|max:255',
        //     'other_working_brand_name' => 'nullable|string|max:255',
        //     'volume' => 'nullable|string|max:50',
        //     'birth_date' => 'nullable|date_format:Y-m-d',
        //     'anniversary_date' => 'nullable|date_format:Y-m-d',
        //     // Products validation
        //     'products' => 'required|array|min:1',
        //     'products.*.product_id' => 'required|exists:product_masters,id',
        //     'products.*.product_name' => 'required|string|max:255',
        //     'products.*.product_size' => 'required|array|min:1', // Assuming size is an array
        //     'products.*.quantity' => 'required|numeric|min:1',
        //     'products.*.quantity_type' => 'required|in:parcel,bundle',
        //     'products.*.piece' => 'nullable|numeric|min:0',
        //     // Assuming product_price and total_price are calculated
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         "result"  => false,
        //         "message" => "Validation failed.",
        //         "errors"  => $validator->errors(),
        //     ], 422);
        // }
        $nextId = Order::max('id') + 1;
        $order_no = strtoupper(substr("ORD", 0, 3)) . $nextId;
        
        $order = new Order();
        $order->order_no = $order_no; 
        $order->salesman_id = $salesman->id;
        $order->saler_type = $request->saler_type;
        $order->products = json_encode($request->products, true); // Store products as JSON
        $order->discount_applicable = $request->discount_applicable === 'yes' ? '1' : '0';
        $order->total_discount = $request->total_discount;
        $order->total_amount = $request->total_amount;
        $order->full_name = $request->full_name;
        $order->company_name = $request->company_name;
        $order->company_address = $request->company_address;
        $order->company_state = $request->company_state;
        $order->company_city = $request->company_city;
        $order->other_address = $request->other_address;
        $order->other_state = $request->other_state;
        $order->other_city = $request->other_city;
        $order->contact_no = $request->contact_no;
        $order->email = $request->email;
        $order->pan_number = $request->pan_number;
        $order->gst_number = $request->gst_number;
        $order->expected_delivery_time = $request->expected_delivery_time;
        $order->transportation_name = $request->transportation_name;
        $order->other_working_brand_name = $request->other_working_brand_name;
        $order->volume = $request->volume;
        $order->birth_date = $request->birth_date;
        $order->anniversary_date = $request->anniversary_date;
        $order->status = 'pending'; // Default status
        $order->save();
        
        $orderProducts = [];
        foreach ($request->products as $product) {
            $orderProduct = new OrderProducts();
            $orderProduct->order_id = $order->id;
            $orderProduct->order_no = $order_no; 
            $orderProduct->product_id = $product['product_id'];
            $orderProduct->product_name = $product['product_name'];
            $orderProduct->product_code = $product['product_code']; 
            $orderProduct->product_size = json_encode($product['product_size'], true); 
            $orderProduct->quantity = $product['quantity'];
            $orderProduct->quantity_unit = $product['quantity_unit'];
            $orderProduct->quantity_type = $product['quantity_type'];
            $orderProduct->piece = $product['piece'] ?? null;
            // $orderProduct->discount_applicable = ($product['discount_applicable'] ?? 'no') === 'yes' ? 1 : 0;
            $orderProduct->discount_applicable = isset($product['discount_applicable']) && $product['discount_applicable'] === 'yes' ? '1' : '0';


            $orderProduct->total_prodcut_discount = $product['total_prodcut_discount'] ?? null;
            $orderProduct->product_price = $product['product_price'] ?? 0.00; // Assuming product_price is provided
            $orderProduct->total_price = $product['total_price'] ?? ($product['quantity'] * $orderProduct->product_price);
            $orderProduct->save(); 
            
            Cart::where('sales_man_id', $salesman->id)->where('product_id' , $product['product_id'])->delete();
        }
        // Clear the cart after order creation

        //Create Notification log
        $notification = $this->notificationService->createNotification(
            $salesman->id,
            'SalesMan',
            "Order Placed",
            "Orders",
            "Order Created SuccessFully, Orders Id - {$orderProduct->id}"
        );

        return response()->json([
            'result' => true,
            'message' => 'Order created successfully.',
            'order_id' => $order_no,
        ], 201);
    }

    public function orderListing(Request $request)
    {
        $salesman = auth()->user();
        $search = $request->input('search', '');
        // $limit = $request->input('limit', 10);

        // $orders = Order::where('salesman_id', $salesman->id)
        //     ->when($search, function ($query, $search) {
        //         $query->where(function ($q) use ($search) {
        //             $q->where('order_no', 'like', "%{$search}%")
        //             ->orWhere('company_name', 'like', "%{$search}%");
        //         });
        //     })
        //     ->orderBy('id', 'desc')
        //     ->paginate($limit);
        
        $limit = $request->input('limit'); // no default

        $query = Order::where('salesman_id', $salesman->id)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_no', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
                });
            })
            ->orderBy('id', 'desc');
        $orders = $limit ? $query->paginate($limit) : $query->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'result' => true,
                'message' => 'No orders found for this salesman.',
                'data' => [],
            ]);
        }

        $order_data = [];
        foreach ($orders as $order) {
            $order_data[] = [
                'id' => $order->id,
                'order_no' => $order->order_no,
                'order_products' => json_decode($order->products, true),
                'order_create_date' => $order->created_at->format('d-m-Y H:i:s'),
                'saler_type' => $order->saler_type,
                'total_discount' => $order->total_discount,
                'total_amount' => $order->total_amount,
                'full_name' => $order->full_name,
                'company_name' => $order->company_name,
                'company_address' => $order->company_address,
                'company_state' => $order->company_state,
                'company_city' => $order->company_city,
                'other_address' => $order->other_address,
                'other_state' => $order->other_state,
                'other_city' => $order->other_city,
                'contact_no' => $order->contact_no,
                'email' => $order->email,
                'pan_number' => $order->pan_number,
                'gst_number' => $order->gst_number,
                // 'expected_delivery_time' => $order->expected_delivery_time ? Carbon::parse($order->expected_delivery_time)->format('d-m-Y H:i:s') : null,
                'expected_delivery_time' =>$order->expected_delivery_time,
                'transportation_name' => $order->transportation_name,
                'other_working_brand_name' => $order->other_working_brand_name,
                'volume' => $order->volume,
                // 'birth_date' => $order->birth_date ? Carbon::parse($order->birth_date)->format('d-m-Y') : null,
                'birth_date' => $order->birth_date,
                // 'anniversary_date' => $order->anniversary_date ? Carbon::parse($order->anniversary_date)->format('d-m-Y') : null,
                'anniversary_date' => $order->anniversary_date,
                'status' => $order->status,
            ];
        }

        return response()->json([
            'result' => true,
            'message' => 'Order listing retrieved successfully.',
            'data' => $order_data,
        ]);
    }


    public function orderDetails($order_id)
    {
        $salesman = auth()->user();

        $order = Order::with('orderProducts.product.images') // eager load everything
            ->where('id', $order_id)
            ->where('salesman_id', $salesman->id)
            ->first();

        if (!$order) {
            return response()->json([
                'result' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $order_data[] = [
            'id' => $order->id,
            'order_no' => $order->order_no,
            'number_of_products' => $order->orderProducts->count(),
            'total_pieces' => $order->orderProducts->sum('piece'),
            'order_products' => $order->orderProducts->map(function ($product) {
                return [
                    'id' => $product->id,
                    'product_id' => $product->product_id,
                    'product_name' => $product->product_name,
                    'product_code' => $product->product_code,
                    'product_size' => json_decode($product->product_size, true),
                    'quantity' => $product->quantity,
                    'quantity_type' => $product->quantity_type,
                    "quantity_unit" => $product->quantity_unit,
                    'piece' => $product->piece,
                    'product_price' => $product->product_price,
                    'total_price' => $product->total_price,
                    //________ add new row for discount ---------
                    "discount_applicable" => $product->total_prodcut_discount ? $product->discount_applicable ? 'yes' : 'no' : 'no' ,
                    "total_prodcut_discount" => $product->total_prodcut_discount? number_format($product->total_prodcut_discount , 2 , '.', '') : '0',
                    'notes' => "discount and product price is calculated based on whole sale price.",
                    'images' => $product->product 
                        ? $product->product->images->map(function ($img) {
                            return [
                                'id' => $img->id,
                                'image_url' => asset('/' . $img->image),
                            ];
                        }) 
                        : []
                ];
            }),
            'order_create_date' => $order->created_at->format('d-m-Y H:i:s'),
            'saler_type' => $order->saler_type,
            "discount_applicable" => $order->total_discount ?  $order->discount_applicable ? 'yes' : 'no' : 'no' ,
            'total_discount' => $order->total_discount ? $order->total_discount : '0',
            'total_amount' => $order->total_amount,
            'full_name' => $order->full_name,
            'company_name' => $order->company_name,
            'company_address' => $order->company_address,
            'company_state' => $order->company_state,
            'company_city' => $order->company_city,
            'other_address' => $order->other_address,
            'other_state' => $order->other_state,
            'other_city' => $order->other_city,
            'contact_no' => $order->contact_no,
            'email' => $order->email,
            'pan_number' => $order->pan_number,
            'gst_number' => $order->gst_number,
            'expected_delivery_time' => $order->expected_delivery_time ? Carbon::parse($order->expected_delivery_time)->format('d-m-Y H:i:s') : null,
            'transportation_name' => $order->transportation_name,
            'other_working_brand_name' => $order->other_working_brand_name,
            'volume' => $order->volume,
            'birth_date' => $order->birth_date ? Carbon::parse($order->birth_date)->format('d-m-Y') : null,
            'anniversary_date' => $order->anniversary_date ? Carbon::parse($order->anniversary_date)->format('d-m-Y') : null,
            'status' => $order->status,
        ]; 

        return response()->json([
            'result' => true,
            'message' => "Order Details fetched Successfully.",
            'data' => $order_data,
        ]);
    }

    public function orderCancel($order_id)
    {
        
        $salesman = auth()->user();

        $order = Order::where('id', $order_id)
            ->where('salesman_id', $salesman->id)
            ->first();

        if (!$order) {
            return response()->json([
                'result' => false,
                'message' => 'Order not found.',
            ], 404);
        }else if ($order->status == 'cancelled') {
            return response()->json([
                'result' => false,
                'message' => 'Order is already Cancelled.',
            ], 400);
        }else if ($order->status == 'delivered') {
            return response()->json([
                'result' => false,
                'message' => 'Order is already Delivered, cannot be cancelled.',
            ], 400);
        }

        // Update the order status to 'cancelled'
        $order->status = 'cancelled';
        $order->save();

        // create Notificain Log 
        $notification = $this->notificationService->createNotification(
            $salesman->id,
            'SalesMan',
            "Order cancelled",
            "Orders",
            "Order Cancelled successfully , Cancelled Order Id - {$order->id}"
        );

        return response()->json([
            'result' => true,
            'message' => 'Order cancelled successfully.',
        ]);
    }

    

    

    public function orderRepeat($order_id)
    {
        $salesman = auth()->user();

        // Get order with its products
        $order = Order::with('orderProducts')
            ->where('id', $order_id)
            ->where('salesman_id', $salesman->id)
            ->first();

        if (!$order) {
            return response()->json([
                'result' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->status != 'delivered') {
            return response()->json([
                'result' => false,
                'message' => 'Order can only be repeated if it is delivered.',
            ], 400);
        }

        // Generate new order number
        $nextId = Order::max('id') + 1;
        $order_no = 'ORD' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

        // Duplicate order
        $newOrder = $order->replicate();
        $newOrder->order_no = $order_no;
        $newOrder->status = 'pending';
        $newOrder->created_at = Carbon::now();
        $newOrder->updated_at = Carbon::now();
        $newOrder->save();

        // Duplicate all order products
        foreach ($order->orderProducts as $product) {
            $newProduct = $product->replicate();
            $newProduct->order_id = $newOrder->id;
            $newProduct->order_no = $order_no;
            $newProduct->created_at = Carbon::now();
            $newProduct->updated_at = Carbon::now();
            $newProduct->save();
        }


        // create Notificain Log 
        $notification = $this->notificationService->createNotification(
            $salesman->id,
            'SalesMan',
            "Order Repeated",
            "Orders",
            "Order Repeated SuccessFully, Repeated Order Id - {$order_id} & New Order ID - {$newOrder->id} "
        );
        return response()->json([
            'result' => true,
            'message' => 'Order repeated successfully.',
            'new_order_id' => $newOrder->id,
            'new_order_no' => $order_no,
        ]);
    }

    public function trendingProducts()
    {
        // Step 1: Get top 10 product IDs based on sold pieces
        $topProducts = OrderProducts::select('product_id')
            ->selectRaw('SUM(piece) as total_pieces')
            ->groupBy('product_id')
            ->orderByDesc('total_pieces')
            ->take(10)
            ->get();

        $productIds = $topProducts->pluck('product_id');

        // Step 2: Fetch product details with relationships
        $products = ProductMaster::with(['productColors.images'])
            ->whereIn('id', $productIds)
            ->whereNull('deleted_at')
            ->where('product_status', 'Active')
            ->get();

        // Step 3: Build response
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
                'product_category_id'     => Category::where('id', $product->category_id)->value('name'),
                'product_sub_category_id' => SubCategory::where('id', $product->sub_category_id)->value('name'),
                'w_s_price'               => $product->w_s_price,
                'm_r_price'               => $product->m_r_price,
                'product_size'            => json_decode($product->product_size, true),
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
                // Add total pieces sold
                'total_pieces' => $topProducts->firstWhere('product_id', $product->id)->total_pieces,
            ];
        }

        return response()->json([
            'result' => true,
            'message' => "Trending Products Retrieved Successfully.",
            'trending_products' => $response
        ]);
    }
}
