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

use Rameera\CrmIntegration\Component\ContactComposite;
use Rameera\CrmIntegration\Component\RequestFormatter\ContactPayload;
use Rameera\ErpIntegration\Component\OrderComposite;
use Magento\Sales\Model\ResourceModel\Order as OrderResource;
use Rameera\ErpIntegration\Component\RequestFormatter\OrderPayload;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\Data\OrderInterface;
use Psr\Log\LoggerInterface;

/**
 * Sync Magento Order To ERP
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class SyncOrderToErp
{
    protected OrderResource $orderResource;
    /**
     * @var ContactComposite
     */
    private ContactComposite $contact;

    /**
     * @var OrderComposite
     */
    private OrderComposite $order;

    /**
     * @var OrderPayload
     */
    private OrderPayload $orderPayload;

    /**
     * @var ContactPayload
     */
    private ContactPayload $contactPayload;

    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * Constructor
     *
     * @param OrderComposite   $order
     * @param ContactComposite $contact
     * @param OrderPayload     $orderPayload
     * @param ContactPayload   $contactPayload
     * @param LoggerInterface  $logger
     */
    public function __construct(
        OrderComposite   $order,
        OrderResource    $orderResource,
        ContactComposite $contact,
        OrderPayload     $orderPayload,
        ContactPayload   $contactPayload,
        LoggerInterface  $logger
    ) {
        $this->order          = $order;
        $this->contact        = $contact;
        $this->orderPayload   = $orderPayload;
        $this->contactPayload = $contactPayload;
        $this->logger         = $logger;
        $this->orderResource = $orderResource;
    }

    /**
     * Process Order Sync
     *
     * @param int $orderId
     *
     * @return bool
     * @throws InputException
     * @throws NoSuchEntityException
     * @throws \Exception
     */
    public function process(int $orderId): bool
    {
        $order = $this->orderPayload->loadOrder($orderId);

        if ($order->getIsSyncedToErp()) {
            return false;
        }

        $createOrderInErp = false;
        try {
            $orderPayload = $this->orderPayload->create($order);

            $this->syncUpdateToCrm($order);

            $createOrderInErp = $this->order->create()->createOrder($orderPayload);
        } catch (\Exception $e) {
            $this->setSyncedToErpFlag($order, false, 'Order not synced to ERP :: Error : ' . $e->getMessage());

            throw $e;
        }

        $this->setSyncedToErpFlag($order, $createOrderInErp);

        return $createOrderInErp;
    }

    /**
     * Sync Updates to CRM for Contacts
     *
     * @param OrderInterface $order
     *
     * @return void
     *
     * @throws LocalizedException
     */
    private function syncUpdateToCrm(OrderInterface $order): void
    {
        $customerId    = (int) $order->getCustomerId();
        $customerEmail = $order->getCustomerEmail();
        $customer      = [];
        $crmDetails    = [];
        $crmId         = '';

        if ($customerId) {
            $customer = $this->contactPayload->quickFetchCustomer($customerId);
        }

        if (isset($customer['crm_id']) && $customer['crm_id']) {
            $crmDetails = $this->contact->search()->getCustomerByCrmId($customer['crm_id']);
        } else {
            $crmDetails = $this->contact->search()->getCustomerByEmailId($customerEmail);
        }

        if (!isset($crmDetails['contactid'])) {
            $crmId = $this->contact->create()->createCustomer(
                $this->orderPayload->createCustomer($order)
            );
        } else {
            $crmId = $crmDetails['contactid'];

            $this->contact->update()->updateCustomer(
                $crmId,
                $this->orderPayload->updateCustomer($order)
            );
        }

        if ($crmId && empty($customer['crm_id'])) {
            $this->contactPayload->assignCrmIdToCustomer($crmId, $customerId);
        }
    }

    /**
     * Mark order as synced to ERP and add comment
     *
     * @param OrderInterface $order
     * @param bool           $createOrderInErp
     * @param string|null    $comment
     *
     * @return void
     * @throws \Magento\Framework\Exception\AlreadyExistsException
     */
    private function setSyncedToErpFlag(OrderInterface $order, bool $createOrderInErp, ?string $comment = null): void
    {
        if ($createOrderInErp) {
            try {
                $order->setIsPublishedToErp(true)
                    ->setIsSyncedToErp(true);
                $this->orderResource->saveAttribute($order, ['is_published_to_erp', 'is_synced_to_erp']);
            } catch (\Exception $e) {
                $this->logger->critical(
                    'Order not synced to ERP Flags update error',
                    [
                        'message' => $e->getMessage(),
                        'id'      => $order->getId(),
                    ]
                );
            }

            $this->logger->info('Order synced to ERP for Order ID: ' . $order->getId(), [
                'message' => $comment
            ]);
        } else {
            $this->logger->error('Order not synced to ERP for Order ID: ' . $order->getId(), [
                'message' => $comment
            ]);
        }
    }
}
