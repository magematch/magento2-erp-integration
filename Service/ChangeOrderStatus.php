<?php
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

use Rameera\ErpIntegration\Api\Data\OrderStatusStatesInterface;
use Rameera\ErpIntegration\Api\OrderChangeStatusInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Model\Order;
use Magento\Shipping\Model\ShipmentNotifier;
use Magento\Sales\Model\Convert\Order as ConvertOrder;
use Magento\Framework\Webapi\Rest\Request as RestRequest;
use Magento\Framework\Webapi\Rest\Response as RestResponse;
use Magento\Sales\Model\Service\OrderService;
use Magento\Sales\Model\ResourceModel\Status\Collection as StatusCollection;
use Magento\Sales\Model\Order\Status;

/**
 * Change Order Status
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class ChangeOrderStatus implements OrderChangeStatusInterface
{
    /**
     * Constants
     */
    private const RESPONSE_CODE   = 200;
    private const REQUIRED_FIELDS = [
        'om_operating_unit',
        'order_id',
        'order_level_status',
        'order_ack_error_code',
        'order_ack_error_msg',
        'item_level_status',
    ];

    /**
     * @var Order
     */
    private Order $order;

    /**
     * @var RestRequest
     */
    private RestRequest $request;

    /**
     * @var RestResponse
     */
    private RestResponse $response;

    /**
     * @var OrderService
     */
    private OrderService $orderService;

    /**
     * @var StatusCollection
     */
    private StatusCollection $statusCollection;

    /**
     * @var OrderRepositoryInterface
     */
    private OrderRepositoryInterface $orderRepository;

    /**
     * @var ConvertOrder
     */
    private ConvertOrder $convertOrder;

    /**
     * @var ShipmentNotifier
     */
    private ShipmentNotifier $shipmentNotifier;

    /**
     * @var array
     */
    private array $payload = [];

    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param StatusCollection $statusCollection
     * @param Order $order
     * @param OrderService $orderService
     * @param RestRequest $request
     * @param RestResponse $response
     * @param ConvertOrder $convertOrder
     * @param ShipmentNotifier $shipmentNotifier
     */
    public function __construct(
        OrderRepositoryInterface $orderRepository,
        StatusCollection         $statusCollection,
        Order                    $order,
        OrderService             $orderService,
        RestRequest              $request,
        RestResponse             $response,
        ConvertOrder             $convertOrder,
        ShipmentNotifier         $shipmentNotifier
    ) {
        $this->order            = $order;
        $this->request          = $request;
        $this->response         = $response;
        $this->orderService     = $orderService;
        $this->statusCollection = $statusCollection;
        $this->orderRepository  = $orderRepository;
        $this->convertOrder     = $convertOrder;
        $this->shipmentNotifier = $shipmentNotifier;
    }

    /**
     * Change Order Status
     *
     * @return void
     */
    public function changeStatus(): void
    {
        $status  = true;
        $message = '';
        try {
            $this->initRequestData();
            $this->validateRequestPayload();
            $this->updateOrderStatus();
            $message = 'Order status has been successfully updated.';
        } catch (\Exception $exception) {
            $status  = false;
            $message = $exception->getMessage();
        }

        $this->response->prepareResponse(
            [
                'code'    => self::RESPONSE_CODE,
                'status'  => $status,
                'message' => $message,
            ]
        )->sendResponse();
    }

    /**
     * Validate Request Payload
     *
     * @return void
     *
     * @throws \Exception
     */
    private function validateRequestPayload()
    {
        foreach (self::REQUIRED_FIELDS as $field) {
            if ($this->hasRequestInfo($field)) {
                continue;
            }
            throw new \Exception(
                sprintf('Required field %s is missing', $field)
            );
        }
    }

    /**
     * Validate Order Status
     *
     * @return void
     *
     * @throws \Exception
     */
    private function updateOrderStatus()
    {
        $comment         = 'Order status updated by ERP Notification';
        $status          = $this->formatOrderStatus($this->getRequestInfo('order_level_status'));
        $orderId         = $this->getRequestInfo('order_id');
        $orderStatusInfo = $this->validateProvidedOrderStatus($status);
        $order           = $this->order->loadByIncrementId($orderId);
        $errCode         = $this->getRequestInfo('order_ack_error_code');
        $errMsg          = $this->getRequestInfo('order_ack_error_msg');

        if (!$order->getId()) {
            throw new \Exception(
                sprintf('Invalid Order Increment Id %s', $orderId)
            );
        }

        $this->createShipment($order, (array)$this->getRequestInfo('item_level_status'));

        if ($errCode || $errMsg) {
            $comment = sprintf(
                'Got Error Code: %s and Error Message: %s from ERP',
                $errCode,
                $errMsg
            );
        }

        $this->orderService->setState(
            $order,
            $orderStatusInfo->getState(),
            $orderStatusInfo->getStatus(),
            $comment,
            true,
            false
        );

        $this->orderRepository->save($order);
    }

    /**
     * Initialize Request Data
     *
     * @return void
     * @throws \Exception
     */
    private function initRequestData()
    {
        if (!$this->request->getRequestData()) {
            throw new \Exception(
                'Request Data is Empty'
            );
        }
        $this->payload = $this->request->getRequestData();
    }

    /**
     * Get Request Data
     *
     * @param string $key
     *
     * @return array|string
     */
    private function getRequestInfo(string $key = '')
    {
        if (!$key) {
            return $this->payload;
        }

        if (isset($this->payload[$key])) {
            return $this->payload[$key];
        }

        return null;
    }

    /**
     * Has Request Data
     *
     * @param string $key
     *
     * @return bool
     */
    private function hasRequestInfo(string $key = ''): bool
    {
        return isset($this->payload[$key]);
    }

    /**
     * Validate Provided Order Status
     *
     * @param string $status
     *
     * @return Status
     * @throws \Exception
     */
    private function validateProvidedOrderStatus(string $status): Status
    {
        $this->statusCollection->addFieldToFilter(
            'main_table.label',
            ['like' => $status]
        )->getSelect()->limit(1);

        if (!$this->statusCollection->count()) {
            throw new \Exception(
                sprintf('Invalid Order Status %s provided', $status)
            );
        }
        /**
         * @var Status $status
         */
        $status = $this->statusCollection->getFirstItem();
        return $status;
    }

    /**
     * Create Shipment
     *
     * @param OrderInterface $order
     * @param array|null     $itemLevelStatuses
     *
     * @return void
     * @throws LocalizedException
     * @throws \Magento\Framework\Exception\MailException
     */
    private function createShipment(OrderInterface $order, ?array $itemLevelStatuses)
    {
        $shipment    = $this->convertOrder->toShipment($order);
        $itemsToShip = $this->extractItemsToShip($itemLevelStatuses);

        if (!$itemsToShip) {
            return;
        }

        /** @var \Magento\Sales\Model\Order\Item $orderItem */
        foreach ($order->getAllItems() as $orderItem) {
            if (!$orderItem->getQtyToShip()
                || $orderItem->getIsVirtual()
                || !$orderItem->canShip()
                || !isset($itemsToShip[$orderItem->getSku()])
            ) {
                continue;
            }

            $qtyShipped = $itemsToShip[$orderItem->getSku()];
            if ($qtyShipped > $orderItem->getQtyToShip()) {
                $qtyShipped = $orderItem->getQtyToShip();
            }

            $shipmentItem = $this->convertOrder
                ->itemToShipmentItem($orderItem)
                ->setQty($qtyShipped);
            $shipment->addItem($shipmentItem);
        }

        if (!$shipment->getItems()) {
            return;
        }

        $shipment->register();
        $shipment->getOrder()->setIsInProcess(true);
        $shipment->save();
        $shipment->getOrder()->save();
        $this->shipmentNotifier->notify($shipment);
        $shipment->save();
    }

    /**
     * Extract item QTYs to ship from payload
     *
     * @param array|null $itemLevelStatuses
     *
     * @return array
     */
    private function extractItemsToShip(?array $itemLevelStatuses): array
    {
        if (empty($itemLevelStatuses) || !is_array($itemLevelStatuses)) {
            return [];
        }

        $itemsToShip = [];

        foreach ($itemLevelStatuses as $itemLevelStatus) {
            if (!isset($itemLevelStatus['item_sku'])
                || empty($itemLevelStatus['item_qty'])
                || !is_array($itemLevelStatus['item_qty'])
            ) {
                continue;
            }

            foreach ($itemLevelStatus['item_qty'] as $itemQty) {
                if (isset($itemQty['shipped_qty'], $itemQty['item_qty_status'])
                    && $this->formatOrderStatus(
                        $itemQty['item_qty_status']
                    ) == OrderStatusStatesInterface::SHIPPED_LABEL
                ) {
                    $itemsToShip[$itemLevelStatus['item_sku']] = $itemQty['shipped_qty'];
                }
            }
        }

        return $itemsToShip;
    }

    /**
     * Format Order Status
     *
     * @param string $status
     *
     * @return string
     */
    private function formatOrderStatus(string $status): string
    {
        return ucwords(
            strtolower(str_replace("_", " ", $status))
        );
    }
}
