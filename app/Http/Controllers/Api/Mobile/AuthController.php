<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Events\User\UserOTPSent;
use App\Http\Controllers\Controller;
use App\Models\AccountForm;
use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\Referral;
use App\Models\User;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Rules\ValidCombinedPhone;
use App\Rules\ValidEmail;
use App\Services\TwilioService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $userPhone = convert_to_e164_with_hyphen($request->input('phone'), $request->input('phoneCode'));

        $rules = [
            'firstName' => [
                'nullable',
                'string',
                'alpha_spaces',
                'max:50',
            ],
            'lastName' => [
                'nullable',
                'string',
                'alpha_spaces',
                'max:50',
            ],
            'email' => [
                'required',
                'max:100',
                'email:rfc,spoof,filter',
                'unique:users,email,NULL,id,deleted_at,NULL',
                new ValidEmail()
            ],
            'countryId' => [
                'required',
                'exists:countries,id,deleted_at,NULL'
            ],
            'citizenshipId' => [
                'required',
                'exists:countries,id,deleted_at,NULL'
            ],
            'phoneCode' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{2,5}$/',
            ],
            'phone' => [
                'required',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new UniquePhone($userPhone),
                new ValidCombinedPhone($request->phoneCode)
            ],
            'password' => [
                'required',
                'min:8',
                new StrongPassword()
            ],
            'isReceiveEmailSms' => 'nullable|boolean',
            'isReceiveMtConfirmation' => 'nullable|boolean',
            'entityId' => 'required|exists:regulation_entities,id,deleted_at,NULL',
            'theme' => 'nullable|string|in:light,dark',
            'hasDefaultDemo' => 'nullable|boolean',
            'hasDefaultReal' => 'nullable|boolean',
            'utmData' => 'nullable|array',
            'salesAppId' => 'nullable|exists:applications,id,deleted_at,NULL',
            'shouldVerifyPhone' => 'nullable|in:true,false',
            'verificationCode' => [
                'nullable',
                'numeric',
                'regex:/^\d{6}$/',
                'sometimes'
            ],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'firstName.nullable' => 'First name is optional.',
            'lastName.nullable' => 'Last name is optional.',
            'email.required' => 'The email address is required.',
            'email.email' => 'The email address must be a valid email address.',
            'email.max' => 'The email address cannot be longer than 100 characters.',
            'email.unique' => 'The email address is already taken.',
            'countryId.required' => 'The country is required.',
            'countryId.exists' => 'The selected country is invalid.',
            'citizenshipId.required' => 'The citizenship is required.',
            'citizenshipId.exists' => 'The selected citizenship is invalid.',
            'phoneCode.required' => 'The phone code is required.',
            'phoneCode.regex' => 'The phone code is invalid.',
            'phone.required' => 'The phone number is required.',
            'phone.between' => 'The phone number must be between 8 and 11 characters.',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters long.',
            'isReceiveEmailSms.boolean' => 'The value for receiving email/sms must be true or false.',
            'isReceiveMtConfirmation.boolean' => 'The value for subscribing to MT report must be true or false.',
            'hasDefaultReal.boolean' => 'The hasDefaultReal value must be true or false.',
            'hasDefaultDemo.boolean' => 'The hasDefaultDemo value must be true or false.',
            'entityId.required' => 'The entity ID is required.',
            'entityId.exists' => 'The selected entity ID is invalid.',
            'theme.string' => 'The theme must be a string.',
            'theme.in' => 'The selected theme is invalid.',
            'utmData.array' => 'The UTM data must be an array.',
            'salesAppId.exists' => 'The selected sales app ID is invalid.',
            'verificationCode.required' => 'The verification code is required .',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        if (array_key_exists('shouldVerifyPhone', $validatedData) && $validatedData['shouldVerifyPhone'] && !session('phone_verified_success')) {
            session()->put('user_register_step', [
                'first_name' => $validatedData['firstName'] ?? null,
                'last_name' => $validatedData['lastName'] ?? null,
                'email' => $validatedData['email'],
                'phone_code' => $validatedData['phoneCode'],
                'phone' => $validatedData['phone'],
            ]);

            if (session('phone_verify_request_sent')) {
                $verificationCode = $validatedData['verificationCode'] ?? null;

                if (!$verificationCode) {
                    return response()->json([
                        'succeeded' => false,
                        'message' => 'Verification code is required.',
                        'errors' => ['The verification code is required when phone verification is enabled.'],
                    ], Response::HTTP_UNPROCESSABLE_ENTITY);
                }

                try {
                    $twilioService = new TwilioService();
                    $otpResponse = $twilioService->verifyVerificationCode($verificationCode, $userPhone);

                    if (!$otpResponse) {
                        return response()->json([
                            'succeeded' => false,
                            'message' => 'Failed to verify OTP.',
                            'errors' => ['Invalid OTP code.'],
                        ], Response::HTTP_BAD_REQUEST);
                    }

                    session(['phone_verified_success' => true]);
                } catch (Exception $e) {
                    return response()->json([
                        'succeeded' => false,
                        'message' => 'An unexpected error occurred while verifying the OTP.',
                        'errors' => [$e->getMessage()],
                    ], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            } else {
                try {
                    $twilioService = new TwilioService();
                    $otpResponse = $twilioService->sendVerificationCode($userPhone);

                    if (!$otpResponse['status'] && blank($otpResponse['data'])) {
                        return response()->json([
                            'succeeded' => false,
                            'message' => 'Failed to send OTP.',
                            'errors' => [$otpResponse['message']],
                        ], Response::HTTP_BAD_REQUEST);
                    }

                    session(['phone_verify_request_sent' => true]);

                    return response()->json([
                        'succeeded' => true,
                        'message' => 'OTP sent successfully.',
                        'data' => [],
                        'errors' => [],
                    ], Response::HTTP_OK);
                } catch (Exception $e) {
                    return response()->json([
                        'succeeded' => false,
                        'message' => 'An unexpected error occurred while verifying the OTP.',
                        'errors' => [$e->getMessage()],
                    ], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            }
        }

        try {
            $preparedData = [
                'first_name' => $validatedData['firstName'] ?? null,
                'last_name' => $validatedData['lastName'] ?? null,
                'email' => $validatedData['email'],
                'country' => $validatedData['countryId'],
                'citizenship' => $validatedData['citizenshipId'],
                'post_code' => $validatedData['phoneCode'],
                'phone' => $validatedData['phone'],
                'receive_email_and_sms' => $validatedData['isReceiveEmailSms'] ?? false,
                'receive_mt_confirmation' => $validatedData['isReceiveMtConfirmation'] ?? false,
                'password' => $validatedData['password'],
                'entityId' => $validatedData['entityId'],
                'referral' => Referral::query()->where('ref_code', 'mobile-app')->value('id') ?? null,
                'theme' => $validatedData['theme'] ?? null,
                'utm_data' => array_key_exists('utmData', $validatedData) ? array_filter($validatedData['utmData']) : null,
                'sales_app_id' => $validatedData['salesAppId'] ?? null,
                'verifications' => array_key_exists('shouldVerifyPhone', $validatedData) && $validatedData['shouldVerifyPhone'] && session('phone_verified_success') ? 'sms' : null,
            ];

            // by default, we create demo and real accounts
            $hasDefaultDemo = $validatedData['hasDefaultDemo'] ?? true;
            $hasDefaultReal = $validatedData['hasDefaultReal'] ?? true;

            $app = Application::createUserApplication(
                $preparedData,
                'individual',
                hasDefaultDemo:$hasDefaultDemo,
                hasDefaultReal:$hasDefaultReal
            );

            if (session('phone_verify_request_sent')) {
                UserOTPSent::dispatch($app);
            }
        } catch (Throwable $e) {
            report_error(['table_name' => 'mobile_register_user'], $e);

            return response()->json([
                'succeeded' => false,
                'message' => 'An unexpected error occurred while register',
                'errors' => [$e->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } finally {
            session()->forget(['phone_verify_request_sent', 'phone_verified_success']);
        }

        return response()->json([
            'data' => [
                'id' => $app?->id,
            ],
            'succeeded' => true,
            'message' => 'Application created successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    public function resetPassword(Request $request)
    {
        $rules = [
            'email' => [
                'required',
                'email:rfc,spoof,filter',
                'exists:users,email,deleted_at,NULL',
            ],
        ];

        $messages = [
            'email.required' => 'The email address is required.',
            'email.email' => 'The email address must be a valid email address.',
            'email.exists' => 'The email address is not registered.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        $user = User::query()->where('email', $validatedData['email'])->first();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $token = Password::broker()->createToken($user);

        $user->sendPasswordResetNotification($token);

        return response()->json([
            'data' => [],
            'succeeded' => true,
            'message' => 'Password reset link sent successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    public function legalDocuments(Request $request)
    {
        $rules = [
            'entityId' => [
                'required',
                'exists:regulation_entities,id,deleted_at,NULL'
            ],
            'countryId' => [
                'required',
                'exists:countries,id,deleted_at,NULL'
            ],
            'lang' => [
                'nullable',
                'string',
                'in:' . implode(',', [
                    'en',
                    'ar',
                    'fa',
                ]),
            ],
        ];

        $messages = [
            'entityId.required' => 'The entity ID is required.',
            'entityId.exists' => 'The selected entity ID is invalid.',
            'lang.string' => 'The language must be a string.',
            'lang.in' => 'The selected language is invalid.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()->all(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $validatedData = $validator->validated();

        $entityWebsite = AffiliateWebsite::query() ->where('regulation_entity_id', $validatedData['entityId'])->first();

        URL::forceRootUrl($entityWebsite->name);

        $legalDocuments = AccountForm::query()
            ->translated($validatedData['lang'])
            ->whereIn('key', [
                'terms-and-conditions', 'privacy-policy', 'client-agreement', 'acknowledgment',
                'client-service-agreement', 'complaint-handling-policy', 'best-execution-policy',
                'leverage-change-terms',
                'pds', 'tmd', 'fsg',
                'secure-start-by-ingot'
            ])
            ->where(function ($w) use ($entityWebsite) {
                $w->whereJsonContains('websites', ['all']);
                $w->orWhereJsonContains('websites', (string) $entityWebsite->id);
            })
            ->where(function ($c) use ($validatedData) {
                $c->whereJsonContains('countries', ['all']);
                $c->orWhereJsonContains('countries', (string) $validatedData['countryId']);
            })
            ->get()
            ->pluck('file', 'key')
            ->map(function ($file) {
                return asset('storage/account-forms/' . $file);
            });

        return response()->json([
            'data' => $legalDocuments,
            'succeeded' => true,
            'message' => 'Legal documents retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }
}
