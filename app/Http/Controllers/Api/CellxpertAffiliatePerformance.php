<?php

namespace App\Http\Controllers\Api;

use Exception;
use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Http\Request;
use App\Models\Cellxpert\Deal;
use Illuminate\Http\JsonResponse;
use App\Models\Cellxpert\Position;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\CellxpertApplication;
use App\Models\Cellxpert\Transaction;
use App\Models\Cellxpert\Registration;
use App\Libraries\CellxpertApi\Cellxpert;

class CellxpertAffiliatePerformance extends Controller
{
    private $hashids;

    public function __construct()
    {
        $this->hashids = new Hashids('g4Qb3K9', 10);
    }

    private function decodeUserKey(string $userKey): ?int
    {
        $decoded = $this->hashids->decode($userKey);

        return array_first($decoded) ?? null;
    }

    private function encodeUserKey(string $id): ?string
    {
        return $this->hashids->encode($id);
    }

    private function getUserKey(int $cellxpertId): string
    {
        return $this->hashids->encode($cellxpertId);
    }

    private function getCellxpertApplication($key)
    {
        $affiliateId = $this->decodeUserKey($key);

        if (!$affiliateId) {
            return response()->json([
                'error' => 'Invalid user key.'
            ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }

        $cellxpertApplication = CellxpertApplication::query()->where('affiliate_id', $affiliateId)->first();

        if (!$cellxpertApplication) {
            return response()->json([
                'error' => 'Affiliate not found.'
            ], JsonResponse::HTTP_NOT_FOUND);
        }

        return $cellxpertApplication;
    }

    private function getCellxpertReport(Request $request, $key)
    {
        $cellxpertApplication = $this->getCellxpertApplication($key);

        $fromDate = $request->get('fromDate', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('toDate', now()->format('Y-m-d'));

        // Ensure the range does not exceed 31 days
        $fromDateCarbon = Carbon::parse($fromDate);
        $toDateCarbon = Carbon::parse($toDate);

        if ($toDateCarbon->diffInDays($fromDateCarbon) > 31) {
            return response()->json([
                'error' => 'Date range cannot exceed 31 days.'
            ], 400);
        }

        $reportResult = Cellxpert::api([
            'command' => 'report',
            'api_username' => config('services.cellxpert.api_username'),
            'api_password' => config('services.cellxpert.api_password'),
            'fromDate' => $fromDate,
            'toDate' => $toDate,
        ]);

        if (!isset($reportResult['Trader'])) {
            return;
        }

        return collect($reportResult['Trader'])->firstWhere('AffiliateID', $cellxpertApplication->affiliate_id) ?? [];
    }

    // get number of clicks
    public function clicks(Request $request, $key)
    {
        try {
            $result = $this->getCellxpertReport($request, $key);

            return response()->json([
                'success' => true,
                'data' => [
                    'clicks' => $result['Visitors'] ?? 0
                ],
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching clicks.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get number of first time deposits
    public function firstTimeDeposits(Request $request, $key)
    {
        try {
            $result = $this->getCellxpertReport($request, $key);

            return response()->json([
                'success' => true,
                'data' => [
                    'ftd' => $result['FTD'] ?? 0
                ],
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching FTDs.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get all registrations list
    public function registrations($key)
    {
        try {
            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            $registrations = Registration::query()
                ->select([
                    DB::raw("CONCAT('ingotbrokers-', user_id) as user_id"),
                    'registration_date',
                    'country_iso as country'
                ])
                ->where('affiliate_id', $affiliateId)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $registrations,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching registrations.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get registrations based on country
    public function registrationsByCountry($key)
    {
        try {
            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            $registrations = Registration::query()
                ->selectRaw('country_iso as country, COUNT(*) as registrations')
                ->where('affiliate_id', $affiliateId)
                ->groupBy('country_iso')
                ->get()
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => $registrations,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching registrations by country.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get all transactions list
    public function transactions($key)
    {
        try {
            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            $transactions = Transaction::query()
                ->select([
                    DB::raw("CONCAT('ingotbrokers-', transactions.user_id) as user_id"),
                    'type',
                    'date',
                    'amount',
                    'base_currency'
                ])
                ->join('registrations', 'transactions.user_id', '=', 'registrations.user_id')
                ->where('registrations.affiliate_id', $affiliateId)
                ->get()
                ->groupBy('user_id')
                ->map(function ($groupedTransactions, $userId) {
                    return [
                        'user_id' => $userId,
                        'transactions' => $groupedTransactions->map(function ($transaction) {
                            return [
                                'type' => $transaction->type,
                                'amount' => $transaction->amount,
                                'currency' => $transaction->base_currency,
                                'date' => $transaction->date,
                            ];
                        })->toArray(),
                    ];
                })
                ->values()
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => $transactions,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching transactions.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get commissions list
    public function commissions(Request $request, $key)
    {
        try {
            $cellxpertApplication = $this->getCellxpertApplication($key);

            // Date range should not exceed 31 days
            $fromDate = $request->get('fromDate', now()->startOfMonth()->format('Y-m-d'));
            $toDate = $request->get('toDate', now()->format('Y-m-d'));

            $response = Cellxpert::api([
                'command' => 'commissions',
                'api_username' => config('services.cellxpert.api_username'),
                'api_password' => config('services.cellxpert.api_password'),
                'fromDate' => $fromDate,
                'toDate' => $toDate,
            ]);

            if ((is_array($response) && isset($response['status']) && !$response['status']) || !isset($response['Commissions'])) {
                return response()->json([
                    'error' => $response['message'] ?? 'No data found.'
                ], JsonResponse::HTTP_NOT_FOUND);
            }

            $filteredResult = collect($response['Commissions'])->firstWhere('Affiliateid', $cellxpertApplication->affiliate_id);

            if (!$filteredResult) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                ], JsonResponse::HTTP_OK);
            }

            $preparedData = [];
            foreach ($response['Commissions'] as $commission) {
                $preparedData[] = [
                    'user_id' => $commission['TraderId'],
                    'commission' => $commission['Commission'],
                    'created_at' => $commission['created'],
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $preparedData,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching commissions.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    // get deals list
    public function deals($key)
    {
        try {
            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            // get users under affiliate
            $usersUnderAffiliate = Registration::query()
                ->where('affiliate_id', $affiliateId)
                ->pluck('user_id')
                ->toArray();

            // get the users deals
            $deals = Deal::query()
                ->select([
                    DB::raw("CONCAT('ingotbrokers-', user_id) as user_id"),
                    'symbol',
                    'open_price',
                    'close_price',
                    'open_date',
                    'close_date',
                    'pl'
                ])
                ->whereIntegerInRaw('user_id', $usersUnderAffiliate)
                ->get()
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => $deals,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching deals.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function positions($key)
    {
        try {
            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            // get users under affiliate
            $usersUnderAffiliate = Registration::query()
                ->where('affiliate_id', $affiliateId)
                ->pluck('user_id')
                ->toArray();

            // get the users deals
            $positions = Position::query()
                ->select([
                    DB::raw("CONCAT('ingotbrokers-', user_id) as user_id"),
                    'position',
                    'symbol',
                    'lot_volume',
                    'open_price',
                    'open_time'
                ])
                ->whereIntegerInRaw('user_id', $usersUnderAffiliate)
                ->get()
                ->toArray();

            return response()->json([
                'success' => true,
                'data' => $positions,
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching positions.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function clientDetails(Request $request, $key)
    {
        try {
            $userId = $request->get('user_id');
            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User ID is required.',
                ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
            }

            $affiliateId = $this->getCellxpertApplication($key)->affiliate_id;

            $userId = intval(str_replace('ingotbrokers-', '', $userId));

            // check if user exists
            $user = Registration::query()
                ->where('affiliate_id', $affiliateId)
                ->where('user_id', $userId)
                ->exists();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid User ID.',
                ], JsonResponse::HTTP_NOT_FOUND);
            }

            $transactions = $deals = $positions = [];

            $transactions = Transaction::query()
                ->select(['type','amount','base_currency as currency','date'])
                ->where('user_id', $userId)
                ->get()->toArray() ?? [];

            $deals = Deal::query()
                ->select(['symbol','open_price','close_price','open_date','close_date','pl'])
                ->where('user_id', $userId)
                ->get()->toArray() ?? [];

            $positions = Position::query()
                ->select(['position','symbol','lot_volume','open_price','open_time'])
                ->where('user_id', $userId)
                ->get()->toArray() ?? [];

            return response()->json([
                'success' => true,
                'data' => [
                    'transactions' => $transactions,
                    'deals' => $deals,
                    'positions' => $positions,
                ],
            ], JsonResponse::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching the client summary.',
                'error' => $e->getMessage(),
            ], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
