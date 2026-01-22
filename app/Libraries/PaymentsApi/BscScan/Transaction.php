<?php

namespace App\Libraries\PaymentsApi\BscScan;

use Exception;
use Illuminate\Support\Facades\Http;

class Transaction implements RequestParametersInterface
{
    private string $transactionHash;

    public function __construct(protected MetaMask $metaMask)
    {
    }

    /**
     * response Sample :
     * {
     *   "status":"1", for successful or 0 on failed
     *   "message":"OK",
     *   "result":{
     *   "status":"0"
     *   }
     * }
     *
     * @param  string  $transactionHash
     * @return mixed
     */
    public function checkTransactionStatusByTransactionHash(string $transactionHash): mixed
    {
        try {
            $this->setTransactionHash($transactionHash);

            $response = Http::withHeaders($this->metaMask->getHeaders())
            ->when(is_local_env(), function ($v) {
                return $v->withoutVerifying();
            })
                ->get(
                    $this->metaMask->getEndpoint(),
                    $this->setEndPointRequestParameters('gettxreceiptstatus')
                );

            $result = $response->failed() ? $response->throw() : $response->json();

            return $this->metaMask->handleResponseResult($result);
        } catch (Exception $e) {
            $this->metaMask->trackError($e->getMessage(), (array) $e);

            return false;
        }
    }

    /**
     * @param  string  $action
     * @return array
     */
    public function setEndPointRequestParameters(string $action): array
    {
        return [
            'module' => 'transaction',
            'action' => $action,
            'txhash' => $this->getTransactionHash(),
            'apikey' => $this->metaMask->getToken(),
        ];
    }

    /**
     * @return string
     */
    public function getTransactionHash(): string
    {
        return $this->transactionHash;
    }

    /**
     * @param  string  $transactionHash
     */
    public function setTransactionHash(string $transactionHash): void
    {
        $this->transactionHash = $transactionHash;
    }
}
