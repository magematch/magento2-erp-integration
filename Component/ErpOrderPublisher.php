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

namespace Rameera\ErpIntegration\Component;

use Rameera\ErpIntegration\Api\Data\OrderDataInterface;
use Rameera\ErpIntegration\Api\Data\OrderDataInterfaceFactory;
use Rameera\ErpIntegration\Api\Data\OrderStatusStatesInterface;
use Rameera\ErpIntegration\Configuration\Setting;
use Magento\Framework\MessageQueue\PublisherInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Model\ResourceModel\Order as OrderResource;
use Psr\Log\LoggerInterface;

class ErpOrderPublisher
{
    /**
     * @var Setting
     */
    protected Setting $setting;

    /**
     * @var PublisherInterface
     */
    protected PublisherInterface $publisher;

    /**
     * @var OrderDataInterfaceFactory
     */
    protected OrderDataInterfaceFactory $messageFactory;

    /**
     * @var OrderResource
     */
    protected OrderResource $orderResource;

    /**
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * Constructor.
     *
     * @param Setting                               $setting
     * @param PublisherInterface                    $publisher
     * @param OrderDataInterfaceFactory             $messageFactory
     * @param OrderResource                         $orderResource
     * @param LoggerInterface                       $logger
     */
    public function __construct(
        Setting                               $setting,
        PublisherInterface                    $publisher,
        OrderDataInterfaceFactory             $messageFactory,
        OrderResource                         $orderResource,
        LoggerInterface                       $logger
    ) {
        $this->setting                      = $setting;
        $this->publisher                    = $publisher;
        $this->messageFactory               = $messageFactory;
        $this->orderResource                = $orderResource;
        $this->logger                       = $logger;
    }

    /**
     * Publish order to Message queue
     *
     * @param OrderInterface $order
     *
     * @return bool
     */
    public function execute(OrderInterface $order): bool
    {
        if (!$this->setting->isEnabled()
            || $order->getIsPublishedToErp()
            || $order->getStatus() != OrderStatusStatesInterface::PAYMENT_PROCESSING_STATUS
        ) {
            return false;
        }

        $payment = $order->getPayment();
        if ($payment->getMethod() == 'adyen_hpp') {
            $paymentAdditional = $payment->getAdditionalInformation();

            if (empty($paymentAdditional['brand_code'])) {
                $this->logger->critical(
                    'Order Publish to ERP Error',
                    [
                        'message' => 'brand_code is not set',
                        'id'      => $order->getId(),
                    ]
                );

                return false;
            }
        }

        try {
            $message = $this->messageFactory->create(
                [
                    'data' => [
                        OrderDataInterface::QUEUE_ORDER_ID_FIELD => $order->getId(),
                    ]
                ]
            );

            $this->publisher->publish(
                OrderDataInterface::TOPIC_NAME,
                $message
            );

            $order->setIsPublishedToErp(true);
            $this->orderResource->saveAttribute($order, 'is_published_to_erp');
            $this->logger->info('Order is published to ERP :: Order ID : ' . $order->getId());

            return true;
        } catch (\Exception $e) {
            $this->logger->critical(
                'Order Publish to ERP Error',
                [
                    'message' => $e->getMessage(),
                    'id'      => $order->getId(),
                ]
            );
        }

        return false;
    }
}
