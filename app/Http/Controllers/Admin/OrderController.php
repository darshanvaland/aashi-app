<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderProducts;
use DataTables;
use App\Services\NotificationService;

class OrderController extends Controller
{
    protected $notificationService;

    // inject service here
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    public function OrderDetails($order_id)
    {
        $order = Order::with(['orderProducts.product.images', 'salesman'])
                    ->findOrFail($order_id);
        // return $order;
        return view('admin.order.order-details', compact('order'));
    }

    public function index()
    {
        $orders = Order::latest()->paginate(15); // or use ->get() if no pagination
        return view('admin.order.index', compact('orders'));
    }
    
    public function getOrderData()
    {
        $admin = Order::orderBy('id', 'desc')->get();

        return DataTables::of($admin)
            ->addColumn('salesman_name', function ($row) {
                return $row->salesman ? $row->salesman->name : '-';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('order.details', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_order" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['profile_image', 'action'])
            ->make(true);
    }

    public function DestoryOrder($id){
        $order = Order::find($id);
        OrderProducts::where('order_id',$id)->delete();
        if(empty($order)){
            return response()->json([
                'result' => false,
                "message" => "Order Not Found."
            ]);
        }
        $order->delete();

        // create Notificain Log 
        $notification = $this->notificationService->createNotification(
            $order->salesman_id,
            'Admin',
            $request->status,
            "Orders",
            "Order Deleted By Admin."
        );
        return response()->json([
            'result' => true,
            'message' => "Order Deleted Successfully."
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        // create Notificain Log 
        $notification = $this->notificationService->createNotification(
            $order->salesman_id,
            'Admin',
            $request->status,
            "Orders",
            "Order {$request->status} Successfully , By Admin Order Id - {$id}"
        );
        return back()->with('success', 'Order status updated successfully.');
    }

}
