<?php

namespace App\Libraries\ServicesApi\Sumsub;

use App\Models\Application;
use App\Models\User;
use App\Models\UserDocument;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Sumsub
{
    public $appToken;

    public $uriService;

    private $user;

    private $secretKey;

    public $prefex;

    public function __construct(?string $iso = null)
    {
        $this->user = auth()->user();

        if (blank($iso)) {
            $iso = $this->user?->application?->affiliateWebsite?->iso ?? 'au';
        }

        $this->uriService = affiliate_config_key('sumsub_uri_service', $iso);
        $this->appToken = affiliate_config_key('sumsub_app_token', $iso);
        $this->secretKey = affiliate_config_key('sumsub_secret_key', $iso);

        $this->prefex = 'INGOT-';
    }

    // https://developers.sumsub.com/api-reference/#creating-an-applicant
    public function createApplicant()
    {
        $requestBody = [
            'externalUserId' => $this->getExternalUserId(),
        ];

        $url = '/resources/applicants';
        $request = new Request('POST', $this->uriService . $url);
        $request = $request->withHeader('Content-Type', 'application/json');
        $request = $request->withBody(Utils::streamFor(json_encode($requestBody)));

        $responseBody = $this->sendHttpRequest($request, $url)?->getBody();

        return json_decode($responseBody)?->{'id'};
    }

    public function getApplicant($externalUserId)
    {
        $url = '/resources/applicants/' . $externalUserId;
        $request = new Request('GET', $this->uriService . $url);

        $responseBody = $this->sendHttpRequest($request, $url)?->getBody();
        if ($responseBody) {
            $responseBody = json_decode($responseBody);
            if ($responseBody->list->totalItems > 0) {
                return $responseBody->list->items[0];
            }
        }
    }

    public function getApplicantDocuments($applicantId)
    {
        $applicantDate = $this->getApplicant($applicantId);
        if ($applicantDate) {
            $reviewStatus = $applicantDate->review->reviewStatus;

            if ($reviewStatus == 'completed') {
                $applicantId = $applicantDate->id;
                $inspectionId = $applicantDate->inspectionId;
                $externalUserId = $applicantDate->externalUserId;

                $userId = $this->getUserId($externalUserId);

                $applicantDocuments = $this->getApplicantStatus($applicantId);

                $checkExists = User::query()->where('id', $userId)->exists();
                if ($checkExists) {
                    foreach ($applicantDocuments as $doc) {
                        if (is_object($doc) && count((array) $doc->reviewResult) > 0) {
                            $counter = 1;
                            foreach ($doc->imageIds as $imgId) {
                                $images = $this->getDocumentImages($inspectionId, $imgId);
                                if ($images) {
                                    $resultType = $images['content_type'];
                                    $fileContent = $images['content'];

                                    $fileExtention = $this->getFileExtention($resultType);

                                    $fileName = str_replace('/', '', Hash::make(microtime())) . '.' . $fileExtention;

                                    $filePath = '/storage/user-documents/' . $fileName;

                                    Storage::put($filePath, $fileContent);

                                    // update database
                                    $docType = strtolower($doc->idDocType);
                                    if (in_array($docType, ['id_card', 'drivers'])) {
                                        $docType = $docType . '_' . $counter;
                                    }

                                    $front_id = UserDocument::query()->where('type', $docType)->firstOrNew(['user_id' => $userId]);
                                    $front_id->path = $fileName;
                                    $front_id->user_id = $userId;
                                    $front_id->type = $docType;
                                    $front_id->save();

                                    $counter++;
                                }
                            }
                        }
                    }

                    $documentCount = UserDocument::query()->where('user_id', $userId)->count();
                    if ($documentCount >= 2) {
                        $user = User::find($userId);
                        Application::updateApplicationStrength('documents->' . $userId, $user);
                    }
                }
            }
        }
    }

    // https://developers.sumsub.com/api-reference/#access-tokens-for-sdks
    public function getAccessToken($externalUserId)
    {
        $url = '/resources/accessTokens?userId=' . $externalUserId . '&levelName=basic-kyc&ttlInSecs=600';
        $request = new Request('POST', $this->uriService . $url);

        $responseBody = $this->sendHttpRequest($request, $url)?->getBody();

        return json_decode($responseBody)?->{'token'};
    }

    public function getExternalUserId($user = null)
    {
        if (!$user) {
            $user = $this->user;
        }

        return $this->prefex . $user->id;
    }

    public function getUserId($externalUserId)
    {
        if ($externalUserId) {
            $userId = explode('-', $externalUserId);

            return $userId[count($userId) - 1];
        }
    }

    // https://developers.sumsub.com/api-reference/#getting-document-images
    private function getDocumentImages($inspectionId, $imgId)
    {
        $url = '/resources/inspections/' . $inspectionId . '/resources/' . $imgId;
        $request = new Request('GET', $this->uriService . $url);

        $response = $this->sendHttpRequest($request, $url);

        return [
            'content_type' => $response->getHeader('Content-Type')[0],
            'content' => $response->getBody()->getContents(),
        ];
    }

    // https://developers.sumsub.com/api-reference/#getting-applicant-status-api
    private function getApplicantStatus($applicantId)
    {
        $url = '/resources/applicants/' . $applicantId . '/requiredIdDocsStatus';
        $request = new Request('GET', $this->uriService . $url);

        $responseBody = $this->sendHttpRequest($request, $url)->getBody();

        return json_decode($responseBody);
    }

    private function sendHttpRequest($request, $url)
    {
        $response = null;

        $client = new Client(['verify' => !is_local_env()]);
        $ts = round(strtotime('now'));

        $request = $request->withHeader('X-App-Token', $this->appToken);
        $request = $request->withHeader('X-App-Access-Sig', $this->createSignature($ts, $request->getMethod(), $url, $request->getBody()));
        $request = $request->withHeader('X-App-Access-Ts', $ts);

        try {
            $response = $client->send($request);

            if ($response->getStatusCode() != 200 && $response->getStatusCode() != 201) {
                // https://developers.sumsub.com/api-reference/#errors
                // If an unsuccessful answer is received, please log the value of the 'correlationId' parameter.
                // Then perhaps you should throw the exception. (depends on the logic of your code)
            }
        } catch (GuzzleException $e) {
            Log::error($e);
        }

        return $response;
    }

    private function createSignature($ts, $httpMethod, $url, $httpBody)
    {
        return hash_hmac('sha256', $ts . strtoupper($httpMethod) . $url . $httpBody, $this->secretKey);
    }

    private function getFileExtention($type)
    {
        if ($type) {
            $type = explode('/', $type);

            return $type[count($type) - 1];
        }
    }
}
