<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderProducts;
use App\Models\ProductMaster;
use App\Models\Category;
use Carbon\Carbon;
use App\Models\FeedBack;
use Illuminate\Support\Facades\Validator;
use App\Models\Notifications;
class SalesManApiController extends Controller
{
    public function Salesmanprofile(Request $request)
    {
        try {
            $user  = auth()->user();
            if (!$user) {
                return response()->json([
                    'result' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Allow only users with role = 3
            if ($user->role != 3) {
                return response()->json([
                    'result' => false,
                    'message' => 'Access denied. Only Salesmen can access this resource.'
                ], 403);
            }
            $user->load(['city', 'state', 'country']);
            return response()->json([
                'result' => true,
                'message' => "Profile retrieved successfully.",
                'data' => [
                    'full_name'     => $user->name,
                    'email'         => $user->email,
                    'mobile_number' => $user->mobile,
                    'user_key'      => $user->user_key,
                    'city'          => $user->city,
                    'country'       => $user->country,
                    'state'         => $user->state,
                    'profile_picture' => asset('/' . $user->profile_image)
                ]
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

    public function updateProfile(Request $request)
    {
        try {
            $user  = auth()->user();
            if (!$user) {
                return response()->json([
                    'result' => false,
                    'message' => 'User not found.'
                ], 404);
            }


            // Validate input
            $request->validate([
                'name'          => 'sometimes|string|max:255',
                'mobile'        => 'sometimes|string|min:10|max:15',
               
                'country'       => 'sometimes|string|max:100',
                'city'          => 'sometimes|string|max:100',
                'state'         => 'sometimes|string|max:100',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            // Update fields
            if ($request->has('name')) $user->name = $request->name;
            if ($request->has('mobile')) $user->mobile = $request->mobile;
            if ($request->has('country')) $user->country = $request->country;
            if ($request->has('city')) $user->city = $request->city;
            if ($request->has('state')) $user->state = $request->state;

            // Handle profile image upload
           if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('admin/uploads/salesman'), $filename);
            $user->profile_image = 'public/admin/uploads/salesman/' . $filename;
            }

            $user->save();

            return response()->json([
                'result' => true,
                'message' => 'Profile updated successfully.', 
                'data' => [
                    'full_name'       => $user->name,
                    'mobile_number'   => $user->mobile,
                    'country'         => $user->country,
                    'city'            => $user->city,
                    'state'           => $user->state,
                    'profile_picture' => asset('/' . $user->profile_image)
                ]
            ]); 

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'result' => false, 
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'result' => false,
                'message' => 'Something went wrong.',
                'error' => $e->getMessage()
            ], 500);
        }

    }

    // salesman Achievements API
    public function salesmanAchievements(Request $request)
    {
        $salesman = auth()->user();
        if (!$salesman) {
            return response()->json([
                'result' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();

        // Get all orders of this month
        $ordersThisMonth = Order::where('salesman_id', $salesman->id)
            ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
            ->get();

        $totalOrdersThisMonth = $ordersThisMonth->count();
        $totalSalesThisMonth = $ordersThisMonth
            ->where('status', 'delivered')
            ->sum('total_amount');

        // All-time totals
        $allOrders = Order::where('salesman_id', $salesman->id)->get();
        $totalOrdersAllTime = $allOrders->count();
        $totalSalesAllTime = $allOrders
            ->where('status', 'delivered')
            ->sum('total_amount');

        // Group per day (current month)
        $perDayOrders = $ordersThisMonth->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($dayOrders) {
            return [
                'date' => $dayOrders->first()->created_at->format('Y-m-d'),
                'total_orders' => $dayOrders->count()
            ];
        })->values();

        $feedback = FeedBack::where('sales_man_id' , $salesman->id)->count();
        

        $data = [
            'full_name' => $salesman->name,
            'email' => $salesman->email,
            'mobile_number' => $salesman->mobile,
            'city' => $salesman->city,
            'state' => $salesman->state,
            'country' => $salesman->country,
            'profile_picture' => asset('/' . $salesman->profile_image),

            // Month stats
            'total_orders_this_month' => $totalOrdersThisMonth,
            'total_sales_this_month' => $totalSalesThisMonth ? number_format($totalSalesThisMonth, 2) : '0.00',

            // All-time stats
            'total_orders_all_time' => $totalOrdersAllTime,
            'total_sales_all_time' => $totalSalesAllTime ? number_format($totalSalesAllTime, 2) : '0.00',

            // Per-day breakdown (only current month)
            'per_day_orders' => $perDayOrders->toArray(),

            //feedback 
            'feedback' => $feedback,
        ];

        return response()->json([
            'result' => true,
            'message' => 'Achievements retrieved successfully.',
            'data' => $data
        ]);
    }


    // feedback Store APi
    public function FeedBackStore(Request $request)
    {
        $salesman = auth()->user();
        if (!$salesman) {
            return response()->json([
                'result' => false,
                'message' => 'User not found.'
            ], 404);
        }
        // Validation
        $validator = Validator::make($request->all(), [
            'feed_back_type'     => 'required',
            'subject'            => 'required|string|max:255',
            'company_name'       => 'nullable|string|max:255',  // Optional
            'city'               => 'nullable|string|max:100',
            'state'              => 'nullable|string|max:100',
            'detailed_feedback'  => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result'  => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Store feedback
        $feedback = new Feedback(); 
        $feedback->sales_man_id =      $salesman->id;
        $feedback->feed_back_type    = $request->feed_back_type;
        $feedback->subject           = $request->subject;
        $feedback->company_name      = $request->company_name;
        $feedback->city              = $request->city;
        $feedback->state             = $request->state;
        $feedback->detailed_feedback = $request->detailed_feedback;
        $feedback->save();

        return response()->json([
            'result'  => true,
            'message' => 'Feedback stored successfully.',
            'data'    => $feedback
        ], 201);
    }

    // Sales Man Performance APi 
    public function SalesPerformance(Request $request)
    {
        $salesman = auth()->user();
        if (!$salesman) {
            return response()->json([
                'result' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $month = $request->month ?? Carbon::now()->format('Y-m');
        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth();
        $endOfMonth   = Carbon::parse($month . '-01')->endOfMonth();

        $monthTarget = (float) $salesman->month_target;

        // Delivered orders for the month
        $orders = Order::where('salesman_id', $salesman->id)
            ->where('status', 'delivered')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->pluck('id');

        // All order products
        $orderProducts = OrderProducts::with('product.images')
            ->whereIn('order_id', $orders)
            ->get();

        // ------------------ CATEGORY WISE PERFORMANCE ------------------
        $categories = Category::all();
        $categoryWiseData = [];
        $totalSoldProducts = 0;

        foreach ($categories as $category) {
            $categoryWiseData[$category->id] = [
                'category_name'       => $category->name,
                'total_sold_products' => 0,
                'percentage'          => 0
            ];
        }

        foreach ($orderProducts as $product) {
            $productMaster = $product->product;
            if (!$productMaster) continue;

            $categoryId   = $productMaster->category_id;
            $quantitySold = $product->quantity;

            if (isset($categoryWiseData[$categoryId])) {
                $categoryWiseData[$categoryId]['total_sold_products'] += $quantitySold;
                $totalSoldProducts += $quantitySold;
            }
        }

        foreach ($categoryWiseData as &$cat) {
            $cat['percentage'] = $totalSoldProducts > 0
                ? round(($cat['total_sold_products'] / $totalSoldProducts) * 100, 2)
                : 0;
        }

        // ------------------ PRODUCT-WISE SOLD LISTING ------------------
        $soldProducts = $orderProducts->map(function ($item) {
            $images = $item->product && $item->product->images
                    ? $item->product->images->map(fn($img) => asset($img->image))->toArray()
                    : [];
            return [
                'product_id'     => $item->product_id,
                'product_name'   => $item->product_name,
                'product_code'   => $item->product_code,
                'quantity_sold'  => $item->quantity,
                'quantity_type'  => $item->quantity_type,
                'piece'          => $item->piece,
                'product_price'  => $item->product_price,
                'total_price'    => $item->total_price,
                'product_images' => $images,
            ];
        });

        // ------------------ OVERALL PERFORMANCE ------------------
        $achievedSales = $orderProducts->sum('total_price');
        $percentage = $monthTarget > 0
            ? round(($achievedSales / $monthTarget) * 100, 2)
            : 0;

        $data = [
            'full_name'        => $salesman->name,
            'email'            => $salesman->email,
            'mobile_number'    => $salesman->mobile,
            'city'             => $salesman->city,
            'state'            => $salesman->state,
            'country'          => $salesman->country,
            'profile_picture'  => asset('/' . $salesman->profile_image),
            'month'            => $month,
            'month_target'     => number_format($monthTarget, 2),
            'achieved_sales'   => number_format($achievedSales, 2),
            'performance'      => $percentage . '%',
            'category_wise'    => array_values($categoryWiseData),
            'sold_products'    => $soldProducts
        ];

        return response()->json([
            'result'  => true,
            'message' => 'Salesman performance retrieved successfully.',
            'data'    => $data
        ]);
    }    
    // NOTIFICATION APi
    public function Notifications($salesman_id)
    {
        $salesman = User::find($salesman_id);
        if (!$salesman) {
            return response()->json([
                'result' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $notifications = Notifications::Where('sales_man_id' , $salesman_id)->orderby('created_at', 'desc')->get();

        $data = $notifications->map(function ($notification) {
            return [
                'id'         => $notification->id,
                'salesman_id' => $notification->sales_man_id,
                'action'     => $notification->action,
                'type'       => $notification->type,
                'message'    => $notification->message,
                'created_at' => $notification->created_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'result'  => true,
            'message' => 'Notifications retrieved successfully.',
            'data'    => $data
        ]);
    }
}