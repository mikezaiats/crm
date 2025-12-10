<?php

namespace App\Libraries\PaymentsApi\Neteller;

class CreateCustomer extends Neteller
{
    public $email;

    public $firstName;

    public $lastName;

    public $address1;

    public $address2;

    public $address3;

    public $city;

    public $country;

    public $countrySubdivisionCode;

    public $postCode;

    public $gender;

    public $dobDay;

    public $dobMonth;

    public $dobYear;

    public $currency;

    public $language;

    public $contactDetails = [];

    public $btag;

    public $redirectUrl;

    public $executionErrors;

    public $contactDetail;

    public $linkBackUrl;

    public function __construct()
    {
        $this->setApiCredentials(NETELLER_BASE_URL, NETELLER_CLIENT_ID, NETELLER_CLIENT_SECRET);
    }

    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    public function setFirstName($firstName)
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function setLastName($lastName)
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function setAddress1($address1)
    {
        $this->address1 = $address1;

        return $this;
    }

    public function setAddress2($address2)
    {
        $this->address2 = $address2;

        return $this;
    }

    public function setAddress3($address3)
    {
        $this->address3 = $address3;

        return $this;
    }

    public function setCity($city)
    {
        $this->city = $city;

        return $this;
    }

    public function setCountry($country)
    {
        $this->country = $country;

        return $this;
    }

    public function setCountrySubDivisionCode($countrySubdivisionCode)
    {
        $this->countrySubdivisionCode = $countrySubdivisionCode;

        return $this;
    }

    public function setPostCode($postCode)
    {
        $this->postCode = $postCode;

        return $this;
    }

    public function setGender($gender)
    {
        $this->gender = $gender;

        return $this;
    }

    public function setDobDay($dobDay)
    {
        $this->dobDay = $dobDay;

        return $this;
    }

    public function setDobMonth($dobMonth)
    {
        $this->dobMonth = $dobMonth;

        return $this;
    }

    public function setDobYear($dobYear)
    {
        $this->dobYear = $dobYear;

        return $this;
    }

    public function setLanguage($language)
    {
        $this->language = $language;

        return $this;
    }

    public function setContactDetails($contactDetail)
    {
        $this->contactDetails[] = $contactDetail;

        return $this;
    }

    public function setCurrency($currency)
    {
        $this->currency = $currency;

        return $this;
    }

    public function setBtag($btag)
    {
        $this->btag = $btag;

        return $this;
    }

    public function setMobile($mobile)
    {
        $this->contactDetail[] = [
            'type' => 'mobile',
            'value' => $mobile,
        ];

        return $this;
    }

    public function setLandLine($landLine)
    {
        $this->contactDetail[] = [
            'type' => 'landLine',
            'value' => $landLine,
        ];

        return $this;
    }

    public function setLinkBackUrl($linkBackUrl)
    {
        $this->linkBackUrl = $linkBackUrl;

        return $this;
    }

    public function doRequest()
    {
        $token = $this->getToken_ClientCredentials();

        if ($token == false) {
            return false;
        }

        $headers = [
            'Content-type' => 'application/json',
            'Authorization' => 'Bearer '.$token,
        ];

        $requestParams = [
            'accountProfile' => [
                'firstName' => $this->firstName,
                'lastName' => $this->lastName,
                'email' => $this->email,
                'address1' => $this->address1,
                'address2' => $this->address2,
                'address3' => $this->address3,
                'city' => $this->city,
                'country' => $this->country,
                'countrySubdivisionCode' => $this->countrySubdivisionCode,
                'postCode' => $this->postCode,
                'gender' => $this->gender,
                'dateOfBirth' => [
                    'year' => $this->dobYear,
                    'month' => $this->dobMonth,
                    'day' => $this->dobDay,
                ],
                'accountPreferences' => [
                    'lang' => $this->language,
                    'currency' => $this->currency,
                ],
            ],
            'linkBackUrl' => $this->linkBackUrl,
            'btag' => $this->btag,
        ];

        if (isset($this->contactDetails)) {
            $requestParams['contactDetails'] = $this->contactDetails;
        }

        $queryParams = [];

        $response = $this->post('v1/customers', $queryParams, $headers, $requestParams);
        $responseInfo = $response['info'];
        $responseBody = json_decode($response['body']);

        if ($responseInfo['http_code'] == 200) {
            foreach ($responseBody->links as $struct) {
                if ($struct->rel == 'member_signup_redirect') {
                    $this->redirectUrl = $struct->url;

                    break;
                }
            }

            return $responseBody;
        } elseif ($responseInfo['http_code'] >= 400) {
            $this->executionErrors = [
                'http_status_code' => $responseInfo['http_code'],
                'api_error_code' => $responseBody->error->code,
                'api_error_message' => $responseBody->error->message,
                'api_resource_used' => 'POST /v1/customers',
            ];

            return false;
        } else {
            return false;
        }
    }

    public function getRedirectUrl()
    {
        return $this->redirectUrl;
    }

    public function getExecutionErrors()
    {
        return $this->executionErrors;
    }
}
