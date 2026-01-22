<?php

namespace App\Libraries\PaymentsApi\Zotapay;

/**
 * Abstarct Class AbstractApiClient.
 */
abstract class AbstractApiClient implements ApiClientInterface
{
    /**
     * ApiRequest instance
     *
     * @var \Zotapay\ApiRequest
     */
    protected $apiRequest;

    /**
     * @param  \Zotapay\Data  $data
     */
    public function __construct($data = null)
    {
        // Get the ApiRequest object
        $this->apiRequest = new ApiRequest();
    }

    /**
     * Zotapay API request.
     *
     * @codeCoverageIgnore
     *
     * @param  \Zotapay\Data  $data
     * @return void
     */
    public function request($data)
    {
    }

    /**
     * Set ApiResponse onject
     *
     * @return self
     */
    public function setApiRequest($apiRequest)
    {
        $this->apiRequest = $apiRequest;

        return $this;
    }

    /**
     * Get mock response data if available.
     *
     * @return array
     */
    public function getMockResponse()
    {
        $mockResponse = Zotapay::getMockResponse();
        if (!empty($mockResponse)) {
            Zotapay::setMockResponse(null);
        }

        return $mockResponse;
    }

    /**
     * Prepare data for the request.
     *
     * @codeCoverageIgnore
     *
     * @param  \Zotapay\ZotapayOrder  $order
     * @return void
     */
    private function prepare($order)
    {
    }

    /**
     * Generate signature and add it to the data.
     *
     * @codeCoverageIgnore
     *
     * @param  array  $data
     * @return void
     */
    private function sign($data)
    {
    }
}
