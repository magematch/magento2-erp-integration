<?php
declare(strict_types=1);
/**
 * Rameera_ErpIntegration
 *
 * @category  MageMatch
 * @package   Rameera\ErpIntegration
 * @author    MageMatch <arjundhiman90@gmail.com>
 * @copyright 2024 MageMatch
 * @license   MIT
 */

namespace Rameera\ErpIntegration\Service;

use Rameera\Integration\Service\AbstractCreateAccessToken;
use Rameera\Integration\Exception\CurlException;

/**
 * Generate Access Token Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class CreateAccessToken extends AbstractCreateAccessToken
{
    /**
     * Generate Access Token
     *
     * @return string
     *
     * @throws CurlException
     */
    public function generate(): string
    {
        return $this->authorize();
    }

    /**
     * Authorize Access Token
     *
     * @return string
     *
     * @throws CurlException
     */
    private function authorize(): string
    {
        $scope = $this->setting->getAccessScope();

        if ($this->accessTokenCache->test($scope)) {
            $cachedToken = $this->accessTokenCache->load($scope);
            $this->curl->getLogger()->info(
                "Loaded from cache",
                [
                    'scope'        => $scope,
                    'access_token' => $cachedToken
                ]
            );
            return $cachedToken;
        }

        //Start Request
        $this->curl->setHeaders([
            'OUN'    => $this->setting->getOunNumber(),
            'UserId' => $this->setting->getUserId()
        ]);

        $this->curl->post(
            $this->setting->getAuthUrl(),
            [
                'client_id'     => $this->setting->getClientId(),
                'client_secret' => $this->setting->getClientSecret(),
                'grant_type'    => $this->setting->getGrantType(),
                'resource'      => $scope
            ]
        );

        if ($this->curl->getStatus() !== self::OK_CODE) {
            throw new CurlException($this->curl->getBody());
        }

        $responseBody = $this->json->unserialize($this->curl->getBody());

        if (!isset($responseBody['access_token'])) {
            throw new CurlException('Access Token was not generated');
        }

        $this->accessTokenCache->save(
            $responseBody['access_token'],
            $scope,
            [],
            // reducing cache expiry to avoid edge
            // cases of next second expiry
            $responseBody['expires_in'] - 100
        );

        return $responseBody['access_token'];
    }
}
