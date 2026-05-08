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

namespace Rameera\ErpIntegration\Component;

use Rameera\ErpIntegration\Service\Action\Create;

/**
 * Order Composite Class
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class OrderComposite
{
    /**
     * @var array
     */
    private array $actions = [];

    /**
     * @param array $actions
     */
    public function __construct(array $actions)
    {
        $this->actions = $actions;
    }

    /**
     * Get ERP Order Create Action
     *
     * @return Create
     */
    public function create(): Create
    {
        return $this->actions['create']->create();
    }
}
