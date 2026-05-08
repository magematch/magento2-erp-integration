<?php declare(strict_types=1);
/**
 * Rameera_ErpIntegration
 *
 * @category  MageMatch
 * @package   Rameera\ErpIntegration
 * @author    MageMatch <arjundhiman90@gmail.com>
 * @copyright 2024 MageMatch
 * @license   MIT
 */

namespace Rameera\ErpIntegration\Observer\Sales;

use Magento\Framework\Event\Observer;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Framework\Event\ObserverInterface;
use Rameera\ErpIntegration\Component\ErpOrderPublisher;

class OrderSaveAfter implements ObserverInterface
{
    /**
     * @var ErpOrderPublisher
     */
    protected ErpOrderPublisher $erpOrderPublisher;

    /**
     * @param ErpOrderPublisher $erpOrderPublisher
     */
    public function __construct(ErpOrderPublisher $erpOrderPublisher)
    {
        $this->erpOrderPublisher = $erpOrderPublisher;
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        /** @var OrderInterface $order */
        $order = $observer->getEvent()->getOrder();

        if (!$order || !$order->getId()) {
            return;
        }

        // Handle Status Update
        if ($order->getOrigData('status') != $order->getStatus()) {
            $this->erpOrderPublisher->execute($order);
        }
    }
}
