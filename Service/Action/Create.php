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

namespace Rameera\ErpIntegration\Service\Action;

use Rameera\ErpIntegration\Adapter\Order;
use Rameera\ErpIntegration\Service\BaseAction;
use Magento\Framework\Exception\LocalizedException;

/**
 * Search CRM Customer Service
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Create extends BaseAction
{
    /**
     * Create CRM Customer
     *
     * @param array $payload
     *
     * @return bool
     *
     * @throws \Exception
     */
    public function createOrder(array $payload): bool
    {
        $matches = [];
        $crmId   = '';

        $this->order
            ->setMethodType('POST')
            ->setHeaders([
                'oun'       => $this->setting->getOunNumber(),
                'secretkey' => $this->setting->getSecretKey(),
                'token'     => $this->order->getAccessToken()
            ])
            ->setRequestUrl($this->setting->getCreateOrderEndpoint())
            ->setRequestBody($payload)
            ->send();

        return true;
    }
}
