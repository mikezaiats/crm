<?php

namespace App\Policies;

use App\Models\PaymentGateway;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FinancialInformationPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function edit_financial_information(User $user, $payment)
    {
        $canEdit = PaymentGateway::$editable_fe_list;
        $paymentGatewaysIds = PaymentGateway::query()->whereIn('slug', $canEdit)->pluck('id')->toArray();

        if (in_array($payment->payment_gateway_id, $paymentGatewaysIds)) {
            return false;
        }

        return !$payment->transactions()
            ->whereIn('status', ['0'])
            ->where('application_id', $user->application_id)
            ->count();
    }

    public function delete_financial_information($payment)
    {
        return true;
    }
}
