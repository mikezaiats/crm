<?php

namespace App\MetaTrader;

use App\Helpers\PlatformConfigurationsHelper;
use App\Libraries\Mt5Api\MTEnUsersRights;
use App\Libraries\Mt5Api\MTProtocolConsts;
use App\Libraries\Mt5Api\MTRetCode;
use App\Libraries\Mt5Api\MTWebApi;
use App\Models\MtGroup;
use App\Models\TradingServer;
use Exception;
use Throwable;

class MetaTrader5
{
    private $conn = null;

    /**
     * Create a MetaTrader Real account.
     * @var array
     * array [
     *  application_id (integer) --required
     *  language (integer) --optional
     *  name (string) -- required
     *  email (string) -- required
     *  phone (string) -- required
     *  company (string) -- optional
     *  country (string) -- required
     *  city (string) -- required
     *  address (string) -- required
     *  state (string) --optional
     *  zip (string) --optional
     *  ip_address (string) --required
     *  status (string) (enum[RE,NR]) --required
     *  lead_source (string) -- optional
     *  group (string) -- required
     *  metatrader_password (string) -- required
     *  phone_password (string) --required
     *  investor_password (string) --required
     *  leverage (integer) -- required
     *  comment (string) --optional
     *  deposit_amount (integer) --required
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function createDemoAccount(array $array_data, MtGroup $group)
    {
        $result = $new_user = [];

        $server_id = $group->trading_server_id;

        $group->loadMissing('affiliateWebsite');

        $this->init($server_id, $group?->affiliateWebsite?->name);

        $user = $this->conn?->UserCreate() ?? null;

        if (!$user) {
            $result['status'] = 'failed';
            $result['message'] = 'Unable to create user object';

            return json_encode($result);
        }

        if (array_key_exists('application_id', $array_data) && !is_null($array_data['application_id'])) {
            $user->ID = $array_data['application_id'];
        }

        $user->Language = $array_data['language'];
        $user->Name = $array_data['name'];
        $user->Email = $array_data['email'];
        $user->Phone = $array_data['phone'];
        $user->Company = $array_data['company'];
        $user->Country = $array_data['country'];
        $user->City = $array_data['city'];
        $user->Address = $array_data['address'];
        $user->State = $array_data['state'];
        $user->ZipCode = $array_data['zip'];
        $user->LastIP = $array_data['ip_address'];
        $user->Status = $array_data['status'];
        $user->LeadSource = $array_data['lead_source'];
        $user->Group = $array_data['group'];
        $user->MainPassword = $array_data['metatrader_password'];
        $user->PhonePassword = $array_data['phone_password'];
        $user->InvestPassword = $array_data['investor_password'];
        $user->Leverage = $array_data['leverage'];
        $user->Comment = $array_data['comment'];

        if (array_key_exists('rights', $array_data) && !is_null($array_data['rights'])) {
            $user->Rights = $array_data['rights'];
        }

        $create_demo = $this->conn?->UserAdd($user, $new_user);

        if ($create_demo != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($create_demo);

            return json_encode($result);
        } else {
            $login = $new_user->Login;
            $deposit_amount = $array_data['deposit_amount'];

            $deposit = $this->depositAccount([
                'login' => $login,
                'amount' => $deposit_amount,
                'type' => 2,
                'comment' => 'Deposit',
                'group' => $group,
                'server_id' => $server_id,
            ]);

            $deposit = json_decode((string) $deposit, true);

            if ($deposit && is_array($deposit) && array_key_exists('status', $deposit) && $deposit['status'] == 'success') {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($create_demo);
                $result['data'] = $new_user;

                return json_encode($result);
            } else {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($deposit);

                return json_encode($result);
            }
        }
    }

    /**
     * Create a MetaTrader Real account.
     * @var array
     * array [
     *  application_id (integer) --required
     *  language (integer) --optional
     *  name (string) -- required
     *  email (string) -- required
     *  phone (string) -- required
     *  company (string) -- optional
     *  country (string) -- required
     *  city (string) -- required
     *  address (string) -- required
     *  state (string) --optional
     *  zip (string) --optional
     *  ip_address (string) --required
     *  status (string) (enum[RE,NR]) --required
     *  lead_source (string) -- optional
     *  login (string) -- optional
     *  agent (integer) -- optional
     *  group (string) -- required
     *  metatrader_password (string) -- required
     *  phone_password (string) --required
     *  investor_password (string) --required
     *  leverage (integer) -- required
     *  comment (string) --optional
     *  deposit_amount (integer) --optional
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function createRealAccount(array $array_data, MtGroup $group)
    {
        $result = $new_user = [];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        $user = $this->conn?->UserCreate() ?? null;

        if (!$user) {
            $result['status'] = 'failed';
            $result['message'] = 'Unable to create user object';

            return json_encode($result);
        }

        if (array_key_exists('application_id', $array_data) && !is_null($array_data['application_id'])) {
            $user->ID = $array_data['application_id'];
        }

        $user->Language = $array_data['language'];
        $user->Name = $array_data['name'];
        $user->Email = $array_data['email'];
        $user->Phone = $array_data['phone'];
        $user->Company = $array_data['company'];
        $user->Country = $array_data['country'];
        $user->City = $array_data['city'];
        $user->Address = $array_data['address'];
        $user->State = $array_data['state'];
        $user->ZipCode = $array_data['zip'];
        $user->LastIP = $array_data['ip_address'];
        $user->Status = $array_data['status'];
        $user->LeadSource = $array_data['lead_source'];
        $user->Login = $array_data['login'];
        $user->Agent = $array_data['agent'];
        $user->Group = $array_data['group'];
        $user->MainPassword = $array_data['metatrader_password'];
        $user->PhonePassword = $array_data['phone_password'];
        $user->InvestPassword = $array_data['investor_password'];
        $user->Leverage = $array_data['leverage'];
        $user->Comment = $array_data['comment'];
        $user->Balance = $array_data['deposit_amount'];

        if (array_key_exists('rights', $array_data) && !is_null($array_data['rights'])) {
            $user->Rights = $array_data['rights'];
        }

        $create_real = $this->conn?->UserAdd($user, $new_user);
        if ($create_real != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($create_real);
            $result['data'] = $new_user;

            return json_encode($result);
        } else {
            $result['status'] = 'success';
            $result['message'] = MTRetCode::GetError($create_real);
            $result['data'] = $new_user;

            return json_encode($result);
        }
    }

    /**
     * Deposit to a MetaTrader account.
     * @var array
     * array [
     *  login (integer) -- required
     *  amount (string) -- required
     *  type (string) -- required
     *      (0) DEAL_BUY
     *      (1) DEAL_SELL
     *      (2) DEAL_BALANCE
     *      (3) DEAL_CREDIT
     *      (4) DEAL_CHARGE
     *      (5) DEAL_CORRECTION
     *      (6) DEAL_BONUS
     *      (7) DEAL_COMMISSION
     *      (8) DEAL_COMMISSION_DAILY
     *      (9) DEAL_COMMISSION_MONTHLY
     *  comment (string) -- required
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function depositAccount(array $array_data)
    {
        try {
            $server_id = $affiliateWebsite = null;
            if ($array_data) {
                if (array_key_exists('group', $array_data) && !is_null($array_data['group'])) {
                    $server_id = $array_data['group']->trading_server_id;
                    $affiliateWebsite = $array_data['group']?->affiliateWebsite?->name;
                } elseif (array_key_exists('server_id', $array_data)) {
                    $server_id = $array_data['server_id'];
                }
            }

            $result = $account_information = [];
            $ticket = null;

            $login = $array_data['login'];
            $amount = $array_data['amount'];
            $comment = $array_data['comment'];
            $type = $array_data['type'];
            $margin_check = array_key_exists('margin_check', $array_data) ? ($array_data['margin_check'] ? false : true) : true;

            $this->init($server_id, $affiliateWebsite);

            $connection = $this->conn;

            // check if mt account exist
            $check_account = $connection?->UserGet($login, $account_information);

            if ($check_account != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($check_account);
            } else {
                if (!$this->isAccountHasRights($account_information, MTEnUsersRights::USER_RIGHT_ENABLED)) {
                    return json_encode([
                        'status' => 'failed',
                        'message' => 'Account is disabled',
                    ]);
                }

                $deposit = $connection->TradeBalance($login, $type, $amount, $comment, $ticket, $margin_check);
                if ($deposit != MTRetCode::MT_RET_OK) {
                    $result['status'] = 'failed';
                    $result['message'] = MTRetCode::GetError($deposit);
                } else {
                    $result['status'] = 'success';
                    $result['message'] = MTRetCode::GetError($deposit);
                    $result['ticket'] = $ticket;
                }
            }

            return json_encode($result);
        } catch (Exception $e) {
            report_error(['table_name' => 'metatrader_deposit'], $e);

            return json_encode([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Withdraw from a MetaTrader account.
     * @var array
     * array [
     *  login (integer) -- required
     *  amount (string) -- required
     *  type (integer) -- required
     *  comment (string) -- required
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function withdrawAccount(array $array_data)
    {
        $result = $account_information = [];
        $ticket = null;

        $login = $array_data['login'];
        $amount = $array_data['amount'] * -1;
        $comment = $array_data['comment'];
        $type = $array_data['type'];
        $margin_check = array_key_exists('margin_check', $array_data) ? ($array_data['margin_check'] ? false : true) : true;

        $server_id = $affiliateWebsite = null;
        if ($array_data) {
            if (array_key_exists('group', $array_data) && !is_null($array_data['group'])) {
                $server_id = $array_data['group']->trading_server_id;
                $affiliateWebsite = $array_data['group']?->affiliateWebsite?->name;
            } elseif (array_key_exists('server_id', $array_data)) {
                $server_id = $array_data['server_id'];
            }
        }

        $this->init($server_id, $affiliateWebsite);

        // check if mt account exist
        $check_account = $this->conn?->UserGet($login, $account_information);
        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            if (!$this->isAccountHasRights($account_information, MTEnUsersRights::USER_RIGHT_ENABLED)) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Account is disabled',
                ]);
            }

            $deposit = $this->conn?->TradeBalance($login, $type, $amount, $comment, $ticket, $margin_check);
            if ($deposit != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($deposit);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($deposit);
                $result['ticket'] = $ticket;

                return json_encode($result);
            }
        }
    }

    /**
     * Credit to a MetaTrader account.
     * @var array
     * array [
     *  login (integer) -- required
     *  amount (string) -- required
     *  type (string) -- required
     *      (0) DEAL_BUY
     *      (1) DEAL_SELL
     *      (2) DEAL_BALANCE
     *      (3) DEAL_CREDIT
     *      (4) DEAL_CHARGE
     *      (5) DEAL_CORRECTION
     *      (6) DEAL_BONUS
     *      (7) DEAL_COMMISSION
     *      (8) DEAL_COMMISSION_DAILY
     *      (9) DEAL_COMMISSION_MONTHLY
     *  comment (string) -- required
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function creditAccount(array $array_data)
    {
        $result = $account_information = [];
        $ticket = null;

        $login = $array_data['login'];
        $amount = $array_data['amount'];
        $comment = $array_data['comment'];
        $type = $array_data['type'];
        $margin_check = array_key_exists('margin_check', $array_data) ? ($array_data['margin_check'] ? false : true) : true;

        $server_id = $affiliateWebsite = null;
        if ($array_data) {
            if (array_key_exists('group', $array_data) && !is_null($array_data['group'])) {
                $server_id = $array_data['group']->trading_server_id;
                $affiliateWebsite = $array_data['group']?->affiliateWebsite?->name;
            } elseif (array_key_exists('server_id', $array_data)) {
                $server_id = $array_data['server_id'];
            }
        }

        $this->init($server_id, $affiliateWebsite);

        // check if mt account exist
        $check_account = $this->conn?->UserGet($login, $account_information);
        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            if (!$this->isAccountHasRights($account_information, MTEnUsersRights::USER_RIGHT_ENABLED)) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Account is disabled',
                ]);
            }

            $deposit = $this->conn?->TradeBalance($login, $type, $amount, $comment, $ticket, $margin_check);
            if ($deposit != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($deposit);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($deposit);

                return json_encode($result);
            }
        }
    }

    /**
     * internal transfer between 2 accounts.
     * @var array
     * array [
     *  sender_login (integer) -- required
     *  receiver_login (integer) -- required
     *  amount (string) -- required
     * ]
     * @return void
     * {"status":"[failed, success]","data":"array"}
     */
    public function internalTransfer(array $account_data)
    {
        $result = [];

        $sender_login = $account_data['sender_login'];
        $receiver_login = $account_data['receiver_login'];
        $amount = $account_data['amount'];
    }

    /**
     * Update a MetaTrader account password.
     * @var array
     * array [
     *  login (integer) -- required
     *  password (string) -- required
     * ]
     *
     * {"status":"[failed, success]","message":"string"}
     */
    public function updateAccountPassword(array $array_data, MtGroup $group)
    {
        $result = $account_information = [];

        $login = $array_data['login'];
        $password = $array_data['password'];
        $type = $array_data['type'];

        $password_types = [
            1 => MTProtocolConsts::WEB_VAL_USER_PASS_MAIN,
            0 => MTProtocolConsts::WEB_VAL_USER_PASS_INVESTOR,
        ];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        // check if mt account exist
        $check_account = $this->conn?->UserGet($login, $account_information);

        if ($check_account != MTRetCode::MT_RET_OK || !array_key_exists($type, $password_types)) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            if (!$this->isAccountHasRights($account_information, MTEnUsersRights::USER_RIGHT_PASSWORD)) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Account does not have rights to change password',
                ]);
            }

            $type = $password_types[$type];
            $update_password = $this->conn?->UserPasswordChange($login, $password, $type);

            if ($update_password != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($update_password);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($update_password);

                return json_encode($result);
            }
        }
    }

    /**
     * Update a MetaTrader account leverage.
     * @var array
     * array [
     *  login (integer)--required
     *  leverage (integer)-- optional
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function updateAccountLeverage(array $array_data, MtGroup $group)
    {
        $result = $updated_information = [];
        $user = null;

        // check if mt account exist
        $login = $array_data['login'];
        $leverage = $array_data['leverage'];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        $check_account = $this->conn?->UserGet($login, $user);

        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            if (!$this->isAccountHasRights($user, MTEnUsersRights::USER_RIGHT_ENABLED)) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Account is disabled',
                ]);
            }

            $user->Login = $login;
            $user->Leverage = $leverage;

            $update_information = $this->conn?->UserUpdate($user, $updated_information);
            if ($update_information != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            }
        }
    }

    /**
     * Update a MetaTrader account information.
     * @var array
     * array [
     *  login (integer)--required
     *  language (integer)--optional
     *  name (string)--optional
     *  email (string)--optional
     *  phone (string)--optional
     *  company (string)--optional
     *  country (string)--optional
     *  city (string)--optional
     *  address (string)--optional
     *  state (string)--optional
     *  zip (string)--optional
     *  status (string)(enum[RE, NR]) -- optional
     *  group (string)-- optional
     *  leverage (integer)-- optional
     *  comment (string)-- optional
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function updateAccountInformation(array $array_data, MtGroup $group)
    {
        $result = $updated_information = [];
        $user = null;

        // check if mt account exist
        $login = $array_data['login'];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        $check_account = $this->conn?->UserGet($login, $user);

        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            if (!$this->isAccountHasRights($user, MTEnUsersRights::USER_RIGHT_ENABLED)) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Account is disabled',
                ]);
            }

            $user->Login = $array_data['login'];

            if (isset($array_data['language']) && $array_data['language'] != null) {
                $user->Language = $array_data['language'];
            }

            if (isset($array_data['name']) && $array_data['name'] != null) {
                $user->Name = $array_data['name'];
            }

            if (isset($array_data['email']) && $array_data['email'] != null) {
                $user->Email = $array_data['email'];
            }

            if (isset($array_data['phone']) && $array_data['phone'] != null) {
                $user->Phone = $array_data['phone'];
            }

            if (isset($array_data['company']) && $array_data['company'] != null) {
                $user->Company = $array_data['company'];
            }

            if (isset($array_data['country']) && $array_data['country'] != null) {
                $user->Country = $array_data['country'];
            }

            if (isset($array_data['city']) && $array_data['city'] != null) {
                $user->City = $array_data['city'];
            }

            if (isset($array_data['address']) && $array_data['address'] != null) {
                $user->Address = $array_data['address'];
            }

            if (isset($array_data['state']) && $array_data['state'] != null) {
                $user->State = $array_data['state'];
            }

            if (isset($array_data['zip']) && $array_data['zip'] != null) {
                $user->ZipCode = $array_data['zip'];
            }

            if (isset($array_data['status']) && $array_data['status'] != null) {
                $user->Status = $array_data['status'];
            }

            if (isset($array_data['agent']) && $array_data['agent'] != null) {
                $user->Agent = $array_data['agent'];
            }

            if (isset($array_data['group']) && $array_data['group'] != null) {
                $user->Group = $array_data['group'];
            }

            if (isset($array_data['leverage']) && $array_data['leverage'] != null) {
                $user->Leverage = $array_data['leverage'];
            }

            if (isset($array_data['comment']) && $array_data['comment'] != null) {
                $user->Comment = $array_data['comment'];
            }

            $update_information = $this->conn?->UserUpdate($user, $updated_information);
            if ($update_information != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            }
        }
    }

    /**
     * Update a MetaTrader rights.
     * @var array
     * array [
     *  login (integer)--required
     *  rights (integer)--required
     * ]
     *
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function updateAccountRights(array $array_data, MtGroup $group)
    {
        $result = $updated_information = [];
        $user = null;

        // check if mt account exist
        $login = $array_data['login'];
        $rights = $array_data['rights'];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        $check_account = $this->conn?->UserGet($login, $user);

        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            // check if rights is valid between min and max
            if ($rights < MTEnUsersRights::USER_RIGHT_NONE || $rights > MTEnUsersRights::USER_RIGHT_ALL) {
                return json_encode([
                    'status' => 'failed',
                    'message' => 'Invalid rights value provided',
                ]);
            }

            $user->Rights = (int) $rights;

            $update_information = $this->conn?->UserUpdate($user, $updated_information);

            if ($update_information != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($update_information);

                return json_encode($result);
            }
        }
    }

    /**
     * Get a MetaTrader user information.
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function getClientInformation($login, MtGroup|TradingServer $group)
    {
        $result = $account_details = [];

        if (is_a($group, TradingServer::class)) {
            $server_id = $group->id;
            $affiliateWebsite = null;
        } else {
            $server_id = $group->trading_server_id;
            $group->loadMissing('affiliateWebsite');
            $affiliateWebsite = $group?->affiliateWebsite?->name;
        }

        try {
            $this->init($server_id, $affiliateWebsite);

            // check if mt account exist
            $check_account = $this->conn?->UserGet($login, $account_details);

            if ($check_account != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($check_account);

                return json_encode($result);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($check_account);
                $result['data'] = $account_details;

                return json_encode($result);
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'metatrader_withdraw'], $e);

            return json_encode([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get a MetaTrader account information.
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function getAccountInformation($login, MtGroup $group)
    {
        try {
            $result = $account_details = [];

            $server_id = $group->trading_server_id;
            $group->loadMissing('affiliateWebsite');

            $affiliateWebsite = $group?->affiliateWebsite?->name;
            $this->init($server_id, $group?->affiliateWebsite?->name);

            // check if mt account exist
            $check_account = $this->conn?->UserAccountGet($login, $account_details);
            if ($check_account != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($check_account);
            } else {
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($check_account);
                $result['data'] = $account_details;
            }

            return json_encode($result);
        } catch (Exception $e) {
            report_error(['table_name' => 'metatrader_get_account_info'], $e);

            return json_encode([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Get a MetaTrader account currency.
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function getGroupCurrency($login, MtGroup $group)
    {
        $result = $account_details = $group_details = [];

        $server_id = $group->trading_server_id;
        $group->loadMissing('affiliateWebsite');
        $this->init($server_id, $group?->affiliateWebsite?->name);

        // check if mt account exist
        $check_account = $this->conn?->UserGet($login, $account_details);

        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            $group_name = $account_details->Group;

            $account_currency = $this->conn?->GroupGet($group_name, $group_details);

            if ($account_currency != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($account_currency);

                return json_encode($result);
            } else {
                $currency = $group_details->Currency;
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($account_currency);
                $result['data'] = $currency;

                return json_encode($result);
            }
        }
    }

    /**
     * Get a MetaTrader account deals.
     * {"status":"[failed, success]","message":"string","data":"array"}
     */
    public function getDealGetTotal($login)
    {
        $result = $account_details = $group_details = [];

        $this->init();

        // check if mt account exist
        $check_account = $this->conn?->UserGet($login, $account_details);

        if ($check_account != MTRetCode::MT_RET_OK) {
            $result['status'] = 'failed';
            $result['message'] = MTRetCode::GetError($check_account);

            return json_encode($result);
        } else {
            $group_name = $account_details->Group;

            $account_currency = $this->conn?->GroupGet($group_name, $group_details);

            if ($account_currency != MTRetCode::MT_RET_OK) {
                $result['status'] = 'failed';
                $result['message'] = MTRetCode::GetError($account_currency);

                return json_encode($result);
            } else {
                $currency = $group_details->Currency;
                $result['status'] = 'success';
                $result['message'] = MTRetCode::GetError($account_currency);
                $result['data'] = $currency;

                return json_encode($result);
            }
        }
    }

    /**
     * get net amount and exchange rate.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getNetAmount(array $exchangeDetails, $priceType = null): string
    {
        if (!$priceType) {
            $priceType = 'BidLow';
        }

        if ($exchangeDetails['from_currency'] == $exchangeDetails['to_currency']) {
            return json_encode([
                'status' => 'success',
                'data' => [
                    'net_amount' => $exchangeDetails['transfer_amount'],
                    'exchange_rate' => 1,
                ],
            ]);
        }
        $exchangeRate = null;

        $pair = $exchangeDetails['from_currency'] . $exchangeDetails['to_currency'];
        $pairDetails = json_decode((string) $this->getPairDetails($pair), true);

        if ($pairDetails['status'] === 'success') {
            $exchangeRate = $pairDetails['data'][$priceType];
        } else {
            $reversePair = $exchangeDetails['to_currency'] . $exchangeDetails['from_currency'];
            $reversePairDetails = json_decode((string) $this->getPairDetails($reversePair), true);

            if ($reversePairDetails['status'] === 'success') {
                $exchangeRate = 1 / $reversePairDetails['data'][$priceType];
            }
        }

        if ($exchangeRate !== null) {
            return json_encode([
                'status' => 'success',
                'data' => [
                    'net_amount' => round($exchangeDetails['transfer_amount'] * $exchangeRate, 2),
                    'exchange_rate' => round($exchangeRate, 2),
                ],
            ]);
        }

        return json_encode([
            'status' => 'failed',
            'message' => MTRetCode::GetError('1'),
        ]);
    }

    /**
     * Pairs prices.
     * @var pair (string) -- required
     *
     * {"data":"message"}
     */
    public function getPairDetails($pair)
    {
        try {
            $pair_details = $this->getTickPrice($pair);
            $pair_details = json_decode($pair_details, true);

            if (array_key_exists('status', $pair_details) && $pair_details['status'] == 'success') {
                return json_encode([
                    'status' => 'success',
                    'data' => array_first($pair_details['data']),
                ]);
            }

            return json_encode([
                'status' => 'failed',
                'message' => MTRetCode::GetError('1'),
            ]);
        } catch (Exception $e) {
            report_error(['table_name' => 'metatrader_symbol_details'], $e);

            return json_encode([
                'status' => 'failed',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function getTickPrice(String $symbols)
    {
        $this->init();

        $ticks = null;

        $tick_last = $this->conn?->TickStat($symbols, $ticks);

        if ($ticks && is_array($ticks)) {
            return json_encode([
                'status' => 'success',
                'data' => $ticks,
            ]);
        }

        return json_encode([
            'status' => 'failed',
            'message' => MTRetCode::GetError($tick_last),
        ]);
    }

    private function init($server_id = null, $affiliateWebsite = null)
    {
        if ($server_id) {
            $tradingPlatformConfig = PlatformConfigurationsHelper::getConfigBServerId($server_id, $affiliateWebsite);

            if (array_key_exists('SERVER_IP', $tradingPlatformConfig)) {
                $mt5RealServerIp = $tradingPlatformConfig['SERVER_IP'];
            }

            if (array_key_exists('SERVER_PORT', $tradingPlatformConfig)) {
                $mt5RealServerPort = $tradingPlatformConfig['SERVER_PORT'];
            }
        } else {
            $tradingPlatformConfig = PlatformConfigurationsHelper::getPlatformData('mt5');

            if (array_key_exists('REAL_SERVER_IP', $tradingPlatformConfig)) {
                $mt5RealServerIp = $tradingPlatformConfig['REAL_SERVER_IP'];
            }

            if (array_key_exists('REAL_SERVER_PORT', $tradingPlatformConfig)) {
                $mt5RealServerPort = $tradingPlatformConfig['REAL_SERVER_PORT'];
            }
        }

        // server config
        if (array_key_exists('WEB_LOGIN', $tradingPlatformConfig)) {
            $mt5WebLogin = $tradingPlatformConfig['WEB_LOGIN'];
        }

        if (array_key_exists('WEB_PASSWORD', $tradingPlatformConfig)) {
            $mt5WebPassword = $tradingPlatformConfig['WEB_PASSWORD'];
        }

        if (!defined('MT5_CONNECTION_TIMEOUT')) {
            $mt5ConnectionTimeout = 5000;
        }

        try {
            // prepare socket connection
            $conn = new MTWebApi();

            $socket_connect = $conn->Connect($mt5RealServerIp, $mt5RealServerPort, $mt5ConnectionTimeout, $mt5WebLogin, $mt5WebPassword);
            if ($socket_connect != MTRetCode::MT_RET_OK) {
                return [
                    'status' => 'failed',
                    'message' => MTRetCode::GetError($socket_connect),
                ];
            }

            $this->conn = $conn;
        } catch (Throwable $e) {
            report_error(['table_name' => 'metatrader_connect'], $e);

            return [
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    public function isAccountHasRights($user, $rights)
    {
        return ($user?->Rights & $rights) === $rights;
    }

    public function getSymbolDetails(String $symbolName)
    {
        $this->init();

        $symbol = null ;

        $result = $this->conn?->SymbolGet($symbolName, $symbol);

        if ($symbol) {
            return json_encode([
                'status' => 'success',
                'data' => $symbol,
            ]);
        }

        return json_encode([
            'status' => 'failed',
            'message' => MTRetCode::GetError($result),
        ]);
    }
}
