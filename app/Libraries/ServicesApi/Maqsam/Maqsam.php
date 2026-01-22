<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Maqsam
 *
 * @author m.alqum
 */

namespace App\Libraries\ServicesApi\Maqsam;

use Illuminate\Support\Facades\Storage;

class Maqsam
{
    private $apiUrl;

    private $accessKeyId;

    private $accessSecret;

    private $mime;

    public function __construct()
    {
        $services = config('services');
        if (array_key_exists('maqsam', $services)) {
            $credentials = $services['maqsam'];
            $this->apiUrl = $credentials['api_url'];
            $this->accessKeyId = $credentials['access_key_id'];
            $this->accessSecret = $credentials['access_secret'];
            $this->mime = $credentials['mime'];
        }
    }

    public function generateAccessToken($agentEmail)
    {
        if (!empty($this->apiUrl)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->apiUrl.'/v1/token');
            curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['UserEmail' => $agentEmail]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, $this->accessKeyId.':'.$this->accessSecret);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', "Content-type: $this->mime"]);

            $result = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);
            if ($result != '' && $status == 200) {
                return $result;
            }
        }
    }

    public function autoLogin($accessToken)
    {
        if (!empty($this->apiUrl) && !empty($accessToken)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->apiUrl.'/autologin?');
            curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['auth_token' => $accessToken]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, (!is_local_env() ? 2 : 0));

            curl_setopt($ch, CURLOPT_USERPWD, $this->accessKeyId.':'.$this->accessSecret);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-type: $this->mime"]);

            $result = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($result != '' && $status == 200) {
                $result = json_decode($result);

                return $result;
            }
        }
    }

    public function getCallHistory($param = [])
    {
        if (!empty($this->apiUrl)) {
            $ch = curl_init();
            $fields = (is_array($param)) ? http_build_query($param) : $param;

            curl_setopt($ch, CURLOPT_URL, $this->apiUrl.'/v2/calls?');
            curl_setopt($ch, CURLOPT_ENCODING, 'UTF-8');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, (!is_local_env() ? 2 : 0));
            curl_setopt($ch, CURLOPT_USERPWD, $this->accessKeyId.':'.$this->accessSecret);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json', "Content-type: $this->mime"]);

            $result = curl_exec($ch);

            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($result != '' && $status == 200) {
                $result = json_decode($result);

                return $result;
            }
        }
    }

    public function getRecordingFile($fileName)
    {
        $contents = Storage::get("storage/calls-records/$fileName");

        return $contents;
    }

    public function storeRecordingFile($callId)
    {
        if (!empty($this->apiUrl)) {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $this->apiUrl.'/v1/recording/'.$callId);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, !is_local_env());
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, (!is_local_env() ? 2 : 0));
            curl_setopt($ch, CURLOPT_USERPWD, $this->accessKeyId.':'.$this->accessSecret);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-type: $this->mime"]);

            $result = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($result != '' && $status == 200) {
                $fileName = time().'-'.$callId.'.mp3';
                Storage::put('storage/calls-records/'.$fileName, $result, 'public');

                return $fileName;
            }
        }

        return;
    }
}
