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

namespace Rameera\ErpIntegration\Api\Data;

/**
 * Order Data Interface Structure
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
interface OrderDataInterface
{
    public const TOPIC_NAME           = 'erp_order_sync';
    public const QUEUE_ORDER_ID_FIELD = 'order_id';

    /**
     * Get Order ID
     *
     * @return string|int
     */
    public function getOrderId();

    /**
     * Set Order ID
     *
     * @param string|int $orderId
     *
     * @return void
     */
    public function setOrderId($orderId): void;
}
