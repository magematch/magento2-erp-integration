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
 * Adds Additional Custom Order Status
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class AddAdditionalOrderStatusStates implements DataPatchInterface
{
    /**
     * @var array[]
     */
    private array $orderStatus = [
        Order::STATE_PROCESSING => [
            Oss::ORDER_PLACED_STATUS => Oss::ORDER_PLACED_LABEL,
            Oss::CONTACT_CS_STATUS   => Oss::CONTACT_CS_LABEL,
        ],
        Oss::SHIPPED_STATE => [
            Oss::SHIPPED_STATUS => Oss::SHIPPED_LABEL,
        ],
        Order::STATE_CLOSED => [
            Oss::VENDOR_CANCELLED_STATUS  => Oss::VENDOR_CANCELLED_LABEL,
            Oss::CARRIER_CANCELLED_STATUS => Oss::CARRIER_CANCELLED_LABEL,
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
    public static function getDependencies(): array
    {
        return [
            AddOrderStatusStates::class
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases(): array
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

            $status->assignState($state, false,true);
            $first = false;
        }
    }
}
