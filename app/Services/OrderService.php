<?php

namespace App\Services;

use App\Enums\OrderStatusesEnum;
use App\Enums\OrderTypesEnum;
use App\Helpers\MailHelper;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\User;

class OrderService
{
    /**
     * Create or update an order with generic parameters.
     */
    public function createOrder(
        User $user,
        OrderTypesEnum $orderTypeKey,
        OrderStatusesEnum $status,
        array $extraData = []
    ): ?Order {
        $orderTypeId = OrderType::query()
            ->where('key', $orderTypeKey->value)
            ->value('id');

        if (!$orderTypeId) {
            return null;
        }

        $roleId = Role::assigneeBasedWorkflow('order', $orderTypeKey->value, $user->application?->affiliate_website_id);

        $order = Order::query()->updateOrCreate([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'order_type_id' => $orderTypeId,
            'status' => $status->value,
        ], [
            'role_id' => $roleId->id,
            'executed_by' => $user->id,
            'ip_address' => ip_address(),
            'extra_data' => $extraData,
        ]);

        if ($order->wasRecentlyCreated && $order->status == OrderStatusesEnum::PENDING->value) {
            MailHelper::sendOrderNotification($order);
        }

        return $order;
    }
}
