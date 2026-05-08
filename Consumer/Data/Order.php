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

namespace Rameera\ErpIntegration\Consumer\Data;

use Rameera\ErpIntegration\Api\Data\OrderDataInterface;
use Magento\Framework\DataObject;

/**
 * Order Data Model
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Order extends DataObject implements OrderDataInterface
{
    /**
     * Set Order ID
     *
     * @param string|int $orderId
     *
     * @return void
     */
    public function setOrderId($orderId): void
    {
        $this->setData(self::QUEUE_ORDER_ID_FIELD, $orderId);
    }

    /**
     * Get Order ID
     *
     * @return string|int
     */
    public function getOrderId()
    {
        return $this->getData(self::QUEUE_ORDER_ID_FIELD);
    }
}
