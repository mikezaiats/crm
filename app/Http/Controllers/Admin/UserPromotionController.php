<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\DocumentHelper;
use App\Http\Controllers\Controller;
use App\Libraries\Manaf\Customers;
use App\Mail\MembersStorePromotionAccount;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Models\UserPromotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Helpers\PlatformConfigurationsHelper;
use Throwable;

class UserPromotionController extends Controller
{
    public function promotions()
    {
        return view('templates.crm.members.promotions');
    }

    public function index()
    {
        $promotions = Promotion::getAvailablePromotionsPerApp();

        $enrolled_promotions = UserPromotion::query()
            ->where('application_id', auth()->user()->application_id)
            ->whereHas('promotion', function ($query) {
                $query->whereRaw('NOT JSON_CONTAINS(filters, \'{"allow_multiple_enrollments": "1"}\')');
            })
            ->pluck('promotion_id')
            ->toArray();

        return view('templates.crm.members.user-promotions', compact('promotions', 'enrolled_promotions'));
    }

    public function getGroups(Request $request)
    {
        $promotion = Promotion::query()->where('id', $request->get('promotion'))->first();
        $platform = $request->get('platform');

        if ($promotion) {
            $groups = MtGroup::query()
                ->where('trading_platform_id', $platform)
                ->whereIn('id', $promotion->mt_groups)
                ->pluck('display_name', 'id');

            return response()->json([
                'success' => true,
                'groups' => $groups,
            ]);
        }
    }

    public function enrollPromotion(Request $request, $id)
    {
        $user = auth()->user();

        $request->validate([
            'mt_group_id' => 'required',
            'platform_id' => 'required',
            'terms_conditions' => 'required|accepted',
        ]);

        // check if user can get this promotion
        $promotion = Promotion::getAvailablePromotionsPerApp(promotion_id:$id);
        if (!$promotion) {
            $request->session()->flash('status', __('content.enroll_failed_contact_cs'));

            return;
        }

        // check if user is already enrolled in this promotion
        if (empty($promotion->filters['allow_multiple_enrollments']) || $promotion->filters['allow_multiple_enrollments'] != '1') {
            $enrolled_promotion = UserPromotion::query()
                ->where('application_id', $user->application_id)
                ->where('promotion_id', $id)
                ->exists();

            if ($enrolled_promotion) {
                $request->session()->flash('status', __('content.enroll_failed_contact_cs'));

                return;
            }

            // check if user has a transaction with comment "Refund Free First Trade" or "First Trade For Free" if the promotion is "Zero Risk First Trade"
            if (str($promotion->name)->contains(['Zero Risk First Trade', 'First Trade For Free'])) {
                $hasRefund = Transaction::query()
                    ->where('application_id', $user->application_id)
                    ->where('user_id', $user->id)
                    ->where('status', Transaction::STATUS_APPROVED)
                    ->where('comment', 'like', '%Free First Trade%')
                    ->exists();

                if ($hasRefund) {
                    $request->session()->flash('status', __('content.enroll_failed_contact_cs'));

                    return;
                }
            }
        }

        // check if user can be able to open a trading account
        if ($user->cannot('auth-open-trading-account')) {
            $request->session()->flash('status', __('content.eligible_enroll_promotion_message', [
                'link' => route('create-ticket')
            ]));

            return;
        } else {
            $realAccountsCount = MtAccount::query()
                ->activeAccount()
                ->where('application_id', $user->application_id)
                ->whereHas('mtGroup', function ($g) {
                    $g->where('account_type', 'real');
                })
                ->count();

            $mtAccountsLimited = (isset($promotion->filters['mt_account_limit']) && $promotion->filters['mt_account_limit']) == '1' ;

            if ($mtAccountsLimited && $realAccountsCount >= MtAccount::MAX_NUM_ACCOUNTS) {
                // check if the user reached the limit of real accounts
                $request->session()->flash('status', __('content.enroll_failed_contact_cs'));

                return;
            } else {
                $group = MtGroup::query()
                    ->where('id', $request->mt_group_id)->with([
                        'affiliateWebsite:id,name',
                        'tradingPlatform:id,name',
                        'tradingServer.configs'
                    ])
                    ->first();

                # add a new account
               $mt_account = MtAccount::createUserMtAccount($user, $group, restrict_agent_group: true);
               $mt_account = json_decode((string) $mt_account, true);

                if (true) {
                   $mt_account_no = $mt_account['data']['login'];
                   $master_password = $mt_account['data']['master_password'];
                   $inv_password = $mt_account['data']['inv_password'];

                   $new_account = MtAccount::insertNewMtAccount($group->account_type, [
                       'login' => $mt_account_no,
                       'application_id' => $user->application_id,
                       'mt_group_id' => $request->mt_group_id,
                       'send_reports' => 1,
                   ]);

                    if ($user->can('access-jsc-regulation') && !$user->application->appMtWallet) {
                        $walletGroup = MtGroup::query()
                            ->where('account_type', 'wallet')
                            ->where('trading_server_id', $group->trading_server_id)
                            ->with([
                                'tradingPlatform:id,name',
                                'mtAccount:id,login',
                            ])
                            ->first();

                        if ($walletGroup) {
                            $wallet_account = MtAccount::createUserMtAccount($user, $walletGroup, mt_login: $mt_account_no);
                            $wallet_account = json_decode((string) $wallet_account, true);
                            if ($wallet_account['status'] == 'success') {
                                $wallet_no = $wallet_account['data']['login'];

                                // add a new account
                                $mt_wallet = MtAccount::insertNewMtAccount('wallet', [
                                    'login' => $wallet_no,
                                    'application_id' => $user->application_id,
                                    'mt_group_id' => $walletGroup->id,
                                    'send_reports' => 1,
                                ]);

                                if ($mt_wallet->application->isEligibleForManaf()) {
                                    $this->integrationWithManaf(
                                        class: Customers::class,
                                        object: $mt_wallet,
                                        method: 'addspecificaccounttypesbyaccountnumber',
                                        determine_by_method: true
                                    );
                                }
                            } else {
                                $comment = "The client is trying to open a new wallet account #{$mt_account_no} but it fails";

                                ErrorLog::query()->create([
                                    'user_id' => $user->id,
                                    'application_id' => $user->application_id,
                                    'table_name' => 'mt_accounts',
                                    'error' => $wallet_account['message'] ?? 'MT wallet not created!',
                                    'debug' => json_encode($wallet_account['errors'] ?? []),
                                    'ip_address' => ip_address(),
                                    'request' => json_encode($request->request->all()),
                                    'comment' => $comment,
                                ]);
                            }
                        }
                    }

                    $new_account = MtAccount::insertNewMtAccount($group->account_type, [
                        'login' => $mt_account_no,
                        'application_id' => $user->application_id,
                        'mt_group_id' => $request->mt_group_id,
                        'send_reports' => 1,
                    ]);

                    try {
                        // get server name
                        $server_name = null;
                        $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($group, $group->affiliateWebsite->name ?? null);
                        if (array_key_exists('SERVER_NAME', $trading_platform_config)) {
                            $server_name = $trading_platform_config['SERVER_NAME'];
                        }

                        $mailer = new MembersStorePromotionAccount($user, [
                            'login' => $mt_account_no,
                            'password' => $master_password,
                            'inv_password' => $inv_password,
                            'server_name' => $server_name,
                            'mt_group_name' => $group->display_name,
                            'platform_name' => $group->tradingPlatform->name,
                            'promotion' => $promotion,
                        ]);

                        if ($promotion->terms_and_conditions) {
                            $signedForms = DocumentHelper::getUserSignedForms(
                                user: $user,
                                websiteId: $user->application->affiliate_website_id,
                                locale: locale() ?? 'en',
                                rawFiles: [$promotion->name . ' - Terms and Conditions' => 'storage/promotions/' . $promotion->terms_and_conditions],
                                store: true
                            );

                            if (!blank($signedForms)) {
                                $mailer = DocumentHelper::addPDFAttachments($mailer, $signedForms);
                            }
                        }

                        Mail::to($user->email)
                            ->locale(locale())
                            ->bcc('info@ingotbrokers.com')
                            ->send($mailer);
                    } catch (Throwable $exception) {
                        Log::error('Failed to send promotion enrollment email to user ' . $user->id . ' for promotion ' . $id . '. Error: ' . $exception->getMessage());
                    }

                    # add an approved order
                    Order::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'order_type_id' => OrderType::query()->where('key', 'enroll_promotion')->value('id'),
                        'role_id' => $user->role->id,
                        'executed_by' => $user->id,
                        'status' => Order::STATUS_APPROVED,
                        'ip_address' => ip_address(),
                    ]);

                    # add to user promotion table
                    UserPromotion::query()->create([
                        'promotion_id' => $id,
                        'application_id' => $user->application_id,
                        'mt_group_id' => $request->mt_group_id,
                    ]);

                    $request->session()->flash('success', trans('content.successfully_enrolled_promotion'));
                } else {
                    $request->session()->flash('status', __('content.enroll_failed_contact_cs'));

                    return;
                }
            }
        }
    }
}
