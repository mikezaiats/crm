<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\PaymentGateway;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\MtGroupRepositoryRepositoryInterface;
use App\Repositories\Interfaces\TradingPlatformRepositoryInterface;
use App\Repositories\RegulationEntityRepository;
use App\Repositories\TradingServerRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class LookupController extends Controller
{
    // get all countries translated by locale
    public function countryLookup(Request $request): JsonResponse
    {
        $language = $request->input('lang', 'en');

        $countriesRepository = resolve(CountryRepositoryInterface::class);
        $countries = $countriesRepository->getAllActiveCountries(locale: $language);

        $data = collect($countries)->map(fn ($value, $key) => [
            'id' => $value['id'],
            'name' => $value['name'],
            'iso' => $value['country_code'],
            'phone_code' => $value['phone_code'],
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Countries retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get all nationalities translated by locale
    public function nationalityLookup(Request $request): JsonResponse
    {
        $language = $request->input('lang', 'en');

        $countryRepository = resolve(CountryRepositoryInterface::class);
        $countries = $countryRepository->getAllActiveCitizenships(locale: $language);

        $data = collect($countries)->map(fn ($value, $key) => [
            'id' => $value['id'],
            'name' => $value['nationality'],
            'iso' => $value['country_code'],
            'phone_code' => $value['phone_code'],
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => __('Nationalities retrieved successfully.'),
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get all entities
    public function entityLookup(Request $request): JsonResponse
    {
        $entityRepository = resolve(RegulationEntityRepository::class);
        $entities = $entityRepository->getAllActivePluckNameAndId();

        $data = collect($entities)->map(fn ($value, $key) => [
            'id' => $key,
            'name' => $value,
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Entities retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get all trading servers
    public function tradingServersListLookup(Request $request): JsonResponse
    {
        $tradingServersRepository = resolve(TradingServerRepository::class);
        $tradingServers = $tradingServersRepository->getAllPluckNameAndIdAndDisplayName();

        $data = collect($tradingServers)->map(fn ($value, $key) => [
            'id' => $key,
            'name' => $value['name'],
            'display_name' => $value['display_name'],
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Trading servers retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get all account types
    public function accountTypeLookup(Request $request): JsonResponse
    {
        $accountTypes = MtGroup::MAIN_ACCOUNT_TYPES;

        $data = collect($accountTypes)->map(fn ($value, $key) => [
            'name' => $value,
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Account types retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get available trading platforms by user
    public function tradingPlatformsLookup(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $platformRepository = resolve(TradingPlatformRepositoryInterface::class);
        $platforms = $platformRepository->getTradingPlatformByUserPluckNameAndId($user);

        $data = collect($platforms)->map(fn ($value, $key) => [
            'id' => $key,
            'name' => $value,
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Trading platforms retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // get available trading groups by user
    public function mtGroupsLookup(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'platformId' => 'required|exists:trading_platforms,id,deleted_at,NULL',
            'accountType' => 'required|string|in:'.implode(',', MtGroup::MAIN_ACCOUNT_TYPES),
        ], [
            'platformId.required' => 'The platform ID is required.',
            'platformId.exists' => 'The selected platform ID is invalid.',
            'accountType.required' => 'The account type is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $user = $request->user();

        if (!$user) {
            return response()->json([
                'succeeded' => false,
                'message' => 'User not found.',
                'errors' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        $mtGroupRepository = resolve(MtGroupRepositoryRepositoryInterface::class);
        $groups = $mtGroupRepository->getAllActiveByUserPluckNameAndId(
            $request->accountType,
            $request->platformId
        );

        $data = collect($groups)->map(fn ($group) => [
            'id' => $group['id'],
            'name' => $group['display_name'],
        ])->values();

        return response()->json([
            'data' => $data,
            'succeeded' => true,
            'message' => 'Metatrader groups retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // retrieve the status of the ingot card process
    public function ingotCardLookup(Request $request): JsonResponse
    {
        $lookupMessages = PaymentGateway::INGOT_CARD_STATUS;

        return response()->json([
            'data' => $lookupMessages,
            'succeeded' => true,
            'errors' => [],
        ], Response::HTTP_OK);
    }

    // retrieve the list of allowed leverage
    public function leverageLookup(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'metatraderId' => 'required|exists:mt_accounts,id,deleted_at,NULL',
        ], [
            'metatraderId.required' => 'The metatraderId is required.',
            'metatraderId.exists' => 'The metatraderId is invalid.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'succeeded' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $leverageChangedAccounts = $user->application->mtAccount()
            ->activeAccount()
            ->get()
            ->filter(function (MtAccount $account) {
                return $account->isLeverageChangedToMax();
            });

        $mt_account = MtAccount::query()->where('id', $request->get('metatraderId'))->first();

        $leverages = (array) $mt_account->mtGroup->leverages;
        $maxLeverageAllowed = MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;

        // check if one of the accounts his leverage is already changed to max leverage
        if ($leverageChangedAccounts->where('mt_group_id', $mt_account->mt_group_id)->count() >= 1 &&
            $leverageChangedAccounts->where('mt_group_id', $mt_account->mt_group_id)->doesntContain('id', $mt_account->id)
        ) {
            $leverages = array_filter($leverages, function ($value) use ($maxLeverageAllowed) {
                return $value <= $maxLeverageAllowed;
            });
        }

        return response()->json([
            'data' => $leverages,
            'succeeded' => true,
            'message' => 'Leverage list retrieved successfully.',
            'errors' => [],
        ], Response::HTTP_OK);
    }

    public function verifyChannelLookup(Request $request): JsonResponse
    {
        $verifyChannels = [
            'sms',
            // 'email',
        ];

        return response()->json([
            'data' => $verifyChannels,
            'succeeded' => true,
            'errors' => [],
        ], Response::HTTP_OK);
    }
}
