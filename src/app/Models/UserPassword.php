<?php

namespace App\Models;

use App\Casts\ConfidentialMaskCast;
use App\Enums\OrderTypesEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPassword extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => ConfidentialMaskCast::class,
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::created(function (UserPassword $userPassword) {
            $authUser = auth()->user();
            $passwordOwner = $userPassword->user;

            // Only create order if the user changed their OWN password (not admin/employee)
            if ($authUser && $passwordOwner && $authUser->id === $passwordOwner->id) {
                $orderTypeId = OrderType::where('key', OrderTypesEnum::UPDATE_USER_PASSWORD->value)->value('id');

                if ($orderTypeId) {
                    Order::create([
                        'user_id' => $passwordOwner->id,
                        'application_id' => $passwordOwner->application_id,
                        'role_id' => $passwordOwner->role_id,
                        'order_type_id' => $orderTypeId,
                        'status' => Order::STATUS_APPROVED,
                        'ip_address' => ip_address(),
                        'executed_by' => $authUser->id,
                    ]);
                }
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
