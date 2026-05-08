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

namespace Rameera\ErpIntegration\Api\Data;

/**
 * Custom Order Status and States
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
interface OrderStatusStatesInterface
{
    /**
     * Custom Order States
     */
    public const SHIPPED_STATE           = 'shipped';
    public const RETURN_SHIPMENT_STATE   = 'return_shipment';
    public const FAILED_PAYMENT_STATE    = 'payment_failed';
    public const FAILED_DELIVERY_STATE   = 'failed_delivery';
    public const RETURN_PROCESSING_STATE = 'return_processing';
    public const RETURN_REJECTED_STATE   = 'return_rejected';

    /**
     * Custom Order Status for Shipping
     */
    public const ACKNOWLEDGED_STATUS        = 'acknowledged';
    public const ORDER_PLACED_STATUS        = 'order_placed';
    public const SHIPPED_STATUS             = 'shipped';
    public const IN_TRANSIT_STATUS          = 'in_transit';
    public const CONTACT_CS_STATUS          = 'contact_cs';
    public const OUT_FOR_DELIVERY_STATUS    = 'out_for_delivery';
    public const DELIVERED_STATUS           = 'delivered';
    public const SHIPMENT_DELAYED_STATUS    = 'shipment_delayed';
    public const FAILED_DELIVERY_STATUS     = 'failed_delivery';
    public const VENDOR_CANCELLED_STATUS    = 'vendor_cancelled';
    public const CARRIER_CANCELLED_STATUS   = 'carrier_cancelled';

    /**
     * Custom Order Status Label for Shipping
     */
    public const ACKNOWLEDGED_LABEL      = 'Acknowledged';
    public const ORDER_PLACED_LABEL      = 'Order Placed';
    public const SHIPPED_LABEL           = 'Shipped';
    public const IN_TRANSIT_LABEL        = 'InTransit';
    public const CONTACT_CS_LABEL        = 'Contact Customer Care';
    public const OUT_FOR_DELIVERY_LABEL  = 'Out For Delivery';
    public const DELIVERED_LABEL         = 'Delivered';
    public const SHIPMENT_DELAYED_LABEL  = 'Shipment Delayed';
    public const FAILED_DELIVERY_LABEL   = 'Failed Delivery';
    public const VENDOR_CANCELLED_LABEL  = 'Cancelled';
    public const CARRIER_CANCELLED_LABEL = 'Cancelled Order';

    /**
     * Custom Order Status for Payments
     */
    public const PAYMENT_CONFIRMED_STATUS   = 'payment_confirmed';
    public const ACCEPTED_STATUS            = 'accepted';
    public const PAYMENT_FAILED_STATUS      = 'payment_failed';
    public const PAYMENT_PROCESSING_STATUS  = 'processing';

    /**
     * Custom Order Status Label for Payments
     */
    public const PAYMENT_CONFIRMED_LABEL   = 'Payment Confirmed';
    public const ACCEPTED_LABEL            = 'Accepted';
    public const PAYMENT_FAILED_LABEL      = 'Payment Failed';

    /**
     * Custom Order Status for Pickup
     */
    public const READY_FOR_PICKUP_STATUS = 'ready_for_pickup';
    public const COLLECTED_STATUS        = 'collected';

    /**
     * Custom Order Status Label for Payments
     */
    public const READY_FOR_PICKUP_LABEL = 'Ready For Pickup';
    public const COLLECTED_LABEL        = 'Collected';


    /**
     * Custom Order Status for Returns
     */
    public const RETURN_ORDER_PLACED_STATUS = 'return_order_placed';
    public const OUT_FOR_PICKUP_STATUS      = 'out_for_pickup';
    public const RETURN_RECEIVED_STATUS     = 'return_received';
    public const REFUND_APPROVED_STATUS     = 'refund_approved';
    public const RETURN_REJECTED_STATUS     = 'return_rejected';


    /**
     * Custom Order Status Label for Returns
     */
    public const RETURN_ORDER_PLACED_LABEL = 'Return Order Placed';
    public const OUT_FOR_PICKUP_LABEL      = 'Out For Pickup';
    public const RETURN_RECEIVED_LABEL     = 'Return Received';
    public const REFUND_APPROVED_LABEL     = 'Refund Approved';
    public const RETURN_REJECTED_LABEL     = 'Return Rejected';
}
