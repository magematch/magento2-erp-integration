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

namespace Rameera\ErpIntegration\Api;

/**
 * Order Change Status Interface
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
interface OrderChangeStatusInterface
{
    /**
     * Change order status from ERP notification.
     *
     * @return void
     */
    public function changeStatus(): void;
}
