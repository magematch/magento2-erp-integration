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
namespace Rameera\ErpIntegration\Setup\Patch\Data;

use Rameera\ErpIntegration\Api\Data\OrderStatusStatesInterface as Oss;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Status;
use Magento\Sales\Model\Order\StatusFactory;
use Magento\Sales\Model\ResourceModel\Order\Status as StatusResource;
use Magento\Sales\Model\ResourceModel\Order\StatusFactory as StatusResourceFactory;
use Magento\Framework\Exception\AlreadyExistsException;

/**
 * Adds Custom Order Status
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class AddOrderStatusStates implements DataPatchInterface
{
    /**
     * @var array[]
     */
    private array $orderStatus = [
        Order::STATE_PROCESSING => [
            Oss::PAYMENT_CONFIRMED_STATUS => Oss::PAYMENT_CONFIRMED_LABEL,
            Oss::ACKNOWLEDGED_STATUS      => Oss::ACKNOWLEDGED_LABEL,
            Oss::ACCEPTED_STATUS          => Oss::ACCEPTED_LABEL,
            Oss::READY_FOR_PICKUP_STATUS  => Oss::READY_FOR_PICKUP_LABEL,
        ],
        Order::STATE_COMPLETE => [
            Oss::DELIVERED_STATUS => Oss::DELIVERED_LABEL,
            Oss::COLLECTED_STATUS => Oss::COLLECTED_LABEL
        ],
        Order::STATE_CLOSED => [
            Oss::REFUND_APPROVED_STATUS => Oss::REFUND_APPROVED_LABEL
        ],
        Oss::SHIPPED_STATE => [
            Oss::IN_TRANSIT_STATUS       => Oss::IN_TRANSIT_LABEL,
            Oss::OUT_FOR_DELIVERY_STATUS => Oss::OUT_FOR_DELIVERY_LABEL,
            Oss::SHIPMENT_DELAYED_STATUS => Oss::SHIPMENT_DELAYED_LABEL
        ],
        Oss::RETURN_SHIPMENT_STATE => [
            Oss::OUT_FOR_PICKUP_STATUS  => Oss::OUT_FOR_PICKUP_LABEL,
            Oss::RETURN_RECEIVED_STATUS => Oss::RETURN_RECEIVED_LABEL,
        ],
        Oss::FAILED_PAYMENT_STATE => [
            Oss::PAYMENT_FAILED_STATUS => Oss::PAYMENT_FAILED_LABEL,
        ],
        Oss::FAILED_DELIVERY_STATE => [
            Oss::FAILED_DELIVERY_STATUS => Oss::FAILED_DELIVERY_LABEL,
        ],
        Oss::RETURN_PROCESSING_STATE => [
            Oss::RETURN_ORDER_PLACED_STATUS => Oss::RETURN_ORDER_PLACED_LABEL
        ],
        Oss::RETURN_REJECTED_STATE => [
            Oss::RETURN_REJECTED_STATUS => Oss::RETURN_REJECTED_LABEL
        ],
    ];

    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * Status Factory
     *
     * @var StatusFactory
     */
    protected $statusFactory;

    /**
     * Status Resource Factory
     *
     * @var StatusResourceFactory
     */
    protected $statusResourceFactory;

    /**
     * AddOrderStatusStates constructor.
     *
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param StatusFactory $statusFactory
     * @param StatusResourceFactory $statusResourceFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        StatusFactory $statusFactory,
        StatusResourceFactory $statusResourceFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->statusFactory = $statusFactory;
        $this->statusResourceFactory = $statusResourceFactory;
    }

    /**
     * Apply
     *
     * @return void
     *
     * @throws \Exception
     */
    public function apply(): void
    {
        $this->moduleDataSetup->startSetup();
        $this->addNewOrderStateAndStatus();
        $this->moduleDataSetup->endSetup();
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * @return void
     * @throws \Exception
     */
    private function addNewOrderStateAndStatus()
    {
        foreach ($this->orderStatus as $state => $statuses) {
            $this->createOrderStatus($state, $statuses);
        }
    }

    /**
     * Create Custom Order Status
     *
     * @param string $state
     * @param array $statuses
     *
     * @return void
     * @throws \Exception
     */
    private function createOrderStatus(string $state, array $statuses): void
    {
        /**
         * @var $status Status
         * @var StatusResource $statusResource
         */
        $statusResource = $this->statusResourceFactory->create();
        $first          = true;

        foreach ($statuses as $code => $label) {
            $status = $this->statusFactory->create();
            $status->setData(['status' => $code, 'label'  => $label]);

            try {
                $statusResource->save($status);
            } catch (AlreadyExistsException $exception) {
                return;
            }

            $isDefault = !in_array($state, [
                Order::STATE_PROCESSING,
                Order::STATE_COMPLETE,
                Order::STATE_CLOSED
            ]) && $first;

            $status->assignState($state, $isDefault,true);
            $first = false;
        }
    }
}
