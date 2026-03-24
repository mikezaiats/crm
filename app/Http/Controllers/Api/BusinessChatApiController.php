<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class BusinessChatApiController extends Controller
{
    public function getAccountManager(Request $request)
    {
        $message = [];
        $phoneNumber = $request->query('phone');
        if (!empty($phoneNumber)) {
            $phoneNumber = $this->internationalPhoneFormat($phoneNumber);
            if (!is_numeric($phoneNumber)) {
                $message = [
                    'success' => false,
                    'message' => 'phone number must be numbers only.',
                ];
            } else {
                $user = User::query()->whereRaw("replace(phone, '-','') like ?", [$phoneNumber])->first();
                if ($user) {
                    $accountManager = User::getAccountManager($user->application_id);
                    if ($accountManager) {
                        $message = [
                            'success' => true,
                            'email' => $accountManager->email,
                        ];
                    } else {
                        $message = [
                            'success' => false,
                            'message' => 'account manager not found.',
                        ];
                    }
                } else {
                    $message = [
                        'success' => false,
                        'message' => 'phone number not exists.',
                    ];
                }
            }
        } else {
            $message = [
                'success' => false,
                'message' => 'phone number is required.',
            ];
        }

        return response()->json($message, 200);
    }

    public function internationalPhoneFormat($phoneNumber = null)
    {
        $vowels = [' ', '-', '+', '/'];
        // remove characters
        $phoneNumber = str_replace($vowels, '', $phoneNumber);

        // remove zeros in the beginning
        $phoneNumber = ltrim($phoneNumber, '0');

        return $phoneNumber;
    }
}
