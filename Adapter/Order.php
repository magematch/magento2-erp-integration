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

namespace Rameera\ErpIntegration\Adapter;

use Rameera\Integration\Adapter\AbstractAdapter;
use Rameera\Integration\Exception\CurlException;
use Magento\Framework\Exception\LocalizedException;

/**
 * ERP Orders Adapter Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Order extends AbstractAdapter
{
    /**
     * Constants for Response Code
     */
    const RESPONSE_READ_OK_CODE = 200;

    public function isSuccess(): bool
    {
        return $this->getResponseStatus() === self::RESPONSE_READ_OK_CODE;
    }

    /**
     * Send Request
     *
     * @return array|array[]|bool|float|int|mixed[]|string|string[]|null
     *
     * @throws \Exception
     */
    public function send()
    {
        return $this->makeRequest();
    }

    /**
     * Get Access Token for the request
     *
     * @return string
     *
     * @throws CurlException
     */
    public function getAccessToken(): string
    {
        return $this->accessToken->generate();
    }
}
