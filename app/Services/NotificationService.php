<?php

namespace App\Services;

use App\Models\Notifications;

class NotificationService
{
    /**
     * Create and store a notification.
     *
     * @param  int|null $salesManId
     * @param  string   $action
     * @param  string   $type
     * @param  string   $message
     * @return \App\Models\Notifications
     */
    public function createNotification($salesManId, $role, string $action, string $type, string $message): Notifications
    {
        return Notifications::create([
            'sales_man_id' => $salesManId,
            'role'         => $role,
            'action'       => $action,
            'type'         => $type,
            'message'      => $message,
        ]);
    }
}
