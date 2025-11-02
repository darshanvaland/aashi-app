<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\USer;
use App\Models\ProductMaster;
use Carbon\Carbon;
class DashboardController extends Controller
{
    public function index(){
        $data['total_revenue'] = Order::where('status' , 'delivered')->sum('total_amount');
        $data['total_orders'] = Order::where('status' , 'delivered')->count();
        $data['total_salesman'] = User::where('role' , 3)->count(); 
        $data['total_products'] = ProductMaster::where('product_status' , 'Active')->count();
        return view("admin.dashboard.index" , compact('data'));
    }

    public function getSummary(Request $request)
    {
        $period = $request->get('period', 'today');

        $date   = $request->get('date');

        if (!empty($date)) {
            // if date is selected, use that date specifically
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate   = Carbon::parse($date)->endOfDay();
        } else {
            // handle default period
            switch ($period) {
                case 'week':
                    $startDate = Carbon::now()->startOfWeek();
                    $endDate   = Carbon::now()->endOfWeek();
                    break;
                case 'month':
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate   = Carbon::now()->endOfMonth();
                    break;
                case 'year':
                    $startDate = Carbon::now()->startOfYear();
                    $endDate   = Carbon::now()->endOfYear();
                    break;
                default: // today
                    $startDate = Carbon::today();
                    $endDate   = Carbon::today()->endOfDay();
            }
        }

        return response()->json([
            'sales_man'      => User::where('role' , 3)->whereBetween('created_at', [$startDate, $endDate])->count(),
            'orders'         => Order::where('status' , 'delivered')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'avg_sale'       => Order::where('status' , 'delivered')->whereBetween('created_at', [$startDate, $endDate])->avg('total_amount'),
            'total_sale'     => Order::where('status' , 'delivered')->whereBetween('created_at', [$startDate, $endDate])->sum('total_amount'),
            'total_products' => ProductMaster::where('product_status' , 'Active')->whereBetween('created_at', [$startDate, $endDate])->count(),

        ]);
    }
}
  