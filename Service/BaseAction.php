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

use Rameera\ErpIntegration\Adapter\Order;
use Rameera\ErpIntegration\Configuration\Setting;

/**
 * Search CRM Customer Service
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
abstract class BaseAction
{
    /**
     * @var Order
     */
    protected Order $order;

    /**
     * @var Setting
     */
    protected Setting $setting;

    /**
     * Constructor
     *
     * @param Order $order
     * @param Setting $setting
     */
    public function __construct(
        Order $order,
        Setting $setting
    ) {
        $this->order = $order;
        $this->setting = $setting;
    }
}
