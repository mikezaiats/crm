<?php

namespace App\Libraries\PaymentsApi\Blockchain\Wallet;

use App\Libraries\PaymentsApi\Blockchain\Conversion\Conversion;
use App\Libraries\PaymentsApi\Blockchain\Exception\CredentialsError;
use App\Libraries\PaymentsApi\Blockchain\Exception\ParameterError;

class Wallet
{
    public $blockchain;

    private $identifier = null;

    private $main_password = null;

    private $second_password = null;

    public function __construct($blockchain)
    {
        $this->blockchain = $blockchain;
    }

    public function credentials($id, $pw1, $pw2 = null)
    {
        $this->identifier = $id;
        $this->main_password = $pw1;
        if (!is_null($pw2)) {
            $this->second_password = $pw2;
        }
    }

    public function getIdentifier()
    {
        return $this->identifier;
    }

    public function getBalance()
    {
        $json = $this->call('balance');

        return Conversion::BTC_int2str($json['balance']);
    }

    public function getAddressBalance($address)
    {
        return new WalletAddress($this->call('address_balance', ['address' => $address]));
    }

    public function getAddresses()
    {
        $json = $this->call('list');
        $addresses = [];
        foreach ($json['addresses'] as $address) {
            $addresses[] = new WalletAddress($address);
        }

        return $addresses;
    }

    public function getNewAddress($label = null)
    {
        $params = [];
        if (!is_null($label)) {
            $params['label'] = $label;
        }

        return new WalletAddress($this->call('new_address', $params));
    }

    public function archiveAddress($address)
    {
        $json = $this->call('archive_address', ['address' => $address]);
        if (array_key_exists('archived', $json)) {
            if ($json['archived'] == $address) {
                return true;
            }
        }

        return false;
    }

    public function unarchiveAddress($address)
    {
        $json = $this->call('unarchive_address', ['address' => $address]);
        if (array_key_exists('active', $json)) {
            if ($json['active'] == $address) {
                return true;
            }
        }

        return false;
    }

    public function send($to_address, $amount, $from_address = null, $fee = null)
    {
        if (!isset($amount)) {
            throw new ParameterError('Amount required.');
        }

        $params = [
            'to' => $to_address,
            'amount' => Conversion::BTC_float2int($amount),
        ];
        if (!is_null($from_address)) {
            $params['from'] = $from_address;
        }

        if (!is_null($fee)) {
            $params['fee'] = Conversion::BTC_float2int($fee);
        }

        return new PaymentResponse($this->call('payment', $params));
    }

    public function sendMany($recipients, $from_address = null, $fee = null)
    {
        $R = [];
        // Construct JSON by hand, preserving the full value of amounts
        foreach ($recipients as $address => $amount) {
            $R[] = '"'.$address.'":'.Conversion::BTC_float2int($amount);
        }
        $json = '{'.implode(',', (array) $R).'}';

        $params = [
            'recipients' => $json,
        ];
        if (!is_null($from_address)) {
            $params['from'] = $from_address;
        }

        if (!is_null($fee)) {
            $params['fee'] = Conversion::BTC_float2int($fee);
        }

        return new PaymentResponse($this->call('sendmany', $params));
    }

    private function _checkCredentials()
    {
        if (is_null($this->identifier) || is_null($this->main_password)) {
            throw new CredentialsError('Please enter wallet credentials.');
        }
    }

    private function reqParams($extras = [])
    {
        $ret = ['password' => $this->main_password];
        if (!is_null($this->second_password)) {
            $ret['second_password'] = $this->second_password;
        }

        return array_merge($ret, $extras);
    }

    private function url($resource)
    {
        return 'merchant/'.$this->identifier.'/'.$resource;
    }

    private function call($resource, $params = [])
    {
        $this->_checkCredentials();

        return $this->blockchain->post($this->url($resource), $this->reqParams($params));
    }
}
