<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NotificationService;

class NotificationApiController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function createNotification(Request $request)
    {
        $data = $request->validate([
            'sales_man_id' => 'nullable|integer',
            'role'         => 'nullable|integer',
            'action'       => 'required|string|max:100',
            'type'         => 'required|string|max:50', // e.g., 'order','system','promo'
            'message'      => 'required|string|max:1000',
        ]);

        $notification = $this->notificationService->createNotification(
            $data['sales_man_id'] ?? null,
            $data['role'],
            $data['action'],
            $data['type'],
            $data['message']
        );

        return response()->json([
            'success' => true,
            'message' => 'Notification created successfully',
            'data'    => $notification,
        ], 201);
    }
}
