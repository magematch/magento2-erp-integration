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
namespace Rameera\ErpIntegration\Consumer;

use Rameera\ErpIntegration\Component\SyncOrderToErp;
use Rameera\ErpIntegration\Api\Data\OrderDataInterface;
use Psr\Log\LoggerInterface;

/**
 * Order Sync Consumer
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Order
{
    /**
     * @var SyncOrderToErp
     */
    private SyncOrderToErp $sync;

    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * @param SyncOrderToErp $sync
     * @param LoggerInterface $logger
     */
    public function __construct(
        SyncOrderToErp $sync,
        LoggerInterface $logger
    ) {
        $this->sync   = $sync;
        $this->logger = $logger;
    }

    /**
     * ERP Order Sync Processor
     *
     * @param OrderDataInterface $message
     *
     * @return void
     */
    public function process(OrderDataInterface $message): void
    {
        try {
            $this->sync->process((int) $message->getOrderId());
            $this->logger->info('Order sync process started for Order ID: ' . $message->getOrderId());
        } catch (\Exception $ex) {
            $this->logger->critical(
                'Order could not be processed ' . $message->getOrderId(),
                [
                    'message' => $ex->getMessage(),
                    'id'      => $message->getOrderId(),
                ]
            );
        }
    }
}
