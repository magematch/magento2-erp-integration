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

namespace Rameera\ErpIntegration\Controller\Adminhtml\Sales\Order;

use Rameera\ErpIntegration\Controller\Adminhtml\Sales\Order;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Backend\App\Action\Context;
use Magento\Sales\Api\OrderRepositoryInterface;
use Rameera\ErpIntegration\Component\SyncOrderToErp;

class SyncToErp extends Order implements HttpGetActionInterface
{
    /**
     * @var SyncOrderToErp
     */
    protected SyncOrderToErp $syncOrderToErp;

    /**
     * @param Context                  $context
     * @param OrderRepositoryInterface $orderRepository
     * @param SyncOrderToErp           $syncOrderToErp
     */
    public function __construct(
        Context $context,
        OrderRepositoryInterface $orderRepository,
        SyncOrderToErp $syncOrderToErp
    ) {
        parent::__construct($context, $orderRepository);

        $this->syncOrderToErp = $syncOrderToErp;
    }

    public function execute()
    {
        $order = $this->_initOrder();
        if (!$order) {
            return $this->resultRedirectFactory->create()->setPath('sales/order/');
        }

        try {
            $isSynced = $this->syncOrderToErp->process((int)$order->getId());
            if ($isSynced) {
                $this->messageManager->addSuccessMessage(__('You synced the order to ERP.'));
            } else {
                $this->messageManager->addErrorMessage('We can\'t sync order to ERP right now.');
            }
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $this->resultRedirectFactory->create()->setPath(
            'sales/order/view',
            [
                'order_id' => $order->getEntityId()
            ]
        );
    }
}
