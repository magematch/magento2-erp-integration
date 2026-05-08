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

namespace Rameera\ErpIntegration\Component\RequestFormatter;

use Rameera\ErpIntegration\Component\OrderComposite;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Model\OrderRepository;
use Magento\Sales\Api\OrderRepositoryInterfaceFactory;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Rameera\ErpIntegration\Configuration\Setting;
use Rameera\CrmIntegration\Component\RequestFormatter\ContactPayload;

/**
 * Create Order Request Payload
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class OrderPayload
{
    /**
     * @var OrderRepositoryInterfaceFactory
     */
    private OrderRepositoryInterfaceFactory $orderFactory;

    /**
     * @var TimezoneInterface
     */
    private TimezoneInterface $dateTime;

    /**
     * @var Setting
     */
    private Setting $setting;

    /**
     * @var ContactPayload
     */
    protected ContactPayload $contactPayload;

    /**
     * Constructor
     *
     * @param OrderRepositoryInterfaceFactory $orderFactory
     * @param TimezoneInterface               $dateTime
     * @param Setting                         $setting
     * @param ContactPayload                  $contactPayload
     */
    public function __construct(
        OrderRepositoryInterfaceFactory $orderFactory,
        TimezoneInterface               $dateTime,
        Setting                         $setting,
        ContactPayload                  $contactPayload
    ) {
        $this->orderFactory   = $orderFactory;
        $this->dateTime       = $dateTime;
        $this->setting        = $setting;
        $this->contactPayload = $contactPayload;
    }

    /**
     * Create Order Payload Generate
     *
     * @param OrderInterface $orderId
     *
     * @return array|array[]
     * @throws InputException
     * @throws NoSuchEntityException
     */
    public function create(OrderInterface $order): array
    {
        $payload = [];

        $payload  += $this->createOrderPayload($order);
        $payload  += $this->createOrderItemPayload($order);
        $payload  += $this->createAddressPayload($order);

        return $payload;
    }

    /**
     * Load Order
     *
     * @param int $orderId
     *
     * @return OrderInterface
     *
     * @throws InputException
     * @throws NoSuchEntityException
     */
    public function loadOrder(int $orderId): OrderInterface
    {
        /**
         * @var $order OrderRepository
         */
        $order = $this->orderFactory->create();
        return $order->get($orderId);
    }

    /**
     * Create Order Payload
     *
     * @param OrderInterface $order
     *
     * @return array
     * @throws \Exception
     */
    private function createOrderPayload(OrderInterface $order): array
    {
        $tenderTypeId = $this->setting->getOrderPaymentTenderId($order->getPayment());

        if (!$tenderTypeId) {
            throw new \Exception('TenderTypeId is empty!');
        }

        return [
            'OrderNumber'               => $order->getIncrementId(),
            'DeliveryMode'              => 'STANDARD',
            'receiptEmail'              => $order->getCustomerEmail(),
            'ShippingChargeAmount'      => $order->getShippingInclTax(),
            'HeaderDiscountAmount'      => 0.00,
            'IssueNewGiftCardId'        => '',
            'IssueNewGiftCardAmount'    => '',
            'TotalManualDiscountAmount' => abs((float)$order->getDiscountAmount()),
            'cartTenderLines'           => [
                'Currency'     => $order->getOrderCurrencyCode(),
                'TenderTypeId' => $tenderTypeId,
                'Amount'       => $order->getGrandTotal(),
            ]
        ];
    }

    private function createOrderItemPayload(OrderInterface $order): array
    {
        $orderItems = [
            'cartLines' => []
        ];

        /**
         * @var $item OrderItemInterface
         */
        foreach ($order->getAllVisibleItems() as $item) {
            $originalPrice = $item->getOriginalPrice();
            $price         = $item->getPriceInclTax();
            $discountPrice = $originalPrice - $price;
            $qty           = $item->getQtyOrdered();

            $offerId = $item->getData('offer_id');
            if ($item->getProductType() === Configurable::TYPE_CODE && $item->getHasChildren()) {
                $childItem = $item->getChildrenItems()[0];
                $offerId = $childItem->getData('offer_id');
            }

            if ($price == $originalPrice) {
                $offerId     = '';
                $discountPrice = 0.00;
            }

            $orderItems['cartLines'][] = [
                'LineId'              => $item->getId(),
                'ProductId'           => $item->getSku(),
                'Quantity'            => $qty,
                'Price'               => $originalPrice,
                'LineDiscountAmount'  => $discountPrice * $qty,
                'ExtensionProperties' => [
                    [
                        'Key'   => 'DISC_HEADER',
                        'Value' => [
                            'StringValue' => 'HeaderDiscountOfferName'
                        ]
                    ],
                    [
                        'Key' => 'DISC_ROW',
                        'Value' => [
                            'StringValue' => $offerId,
                        ],
                    ]
                ]
            ];
        }

        return $orderItems;
    }

    /**
     * Create Order Address Payload
     *
     * @param OrderInterface $order
     *
     * @return array
     */
    private function createAddressPayload(OrderInterface $order): array
    {
        $isoRegionName   = 'MLT';
        $shippingAddress = $order->getShippingAddress();
        $fullName        = $shippingAddress->getFirstname()." ".$shippingAddress->getLastname();
        $streetName      = implode(', ', $shippingAddress->getStreet());
        $fullAddress     = $streetName;
        $fullAddress     .= ' - ' . $shippingAddress->getCity();
        $fullAddress     .= ' ' . $shippingAddress->getPostcode();
        $fullAddress     .= ' - ' . $isoRegionName;
        return [
            'ShippingAddress' => [
                'RecordId'                 => 0,
                'Name'                     => $fullName,
                'FullAddress'              => $fullAddress,
                'Street'                   => $streetName,
                'City'                     => $shippingAddress->getCity(),
                'ZipCode'                  => $shippingAddress->getPostcode(),
                'State'                    => '',
                'County'                   => '',
                'ThreeLetterISORegionName' => $isoRegionName,
            ]
        ];
    }


    /**
     * Get Customer From Order Information and prepare payload for CRM Customer creation
     *
     * @param OrderInterface $order
     *
     * @return array
     */
    public function createCustomer(OrderInterface $order): array
    {

        $payload  = [];

        $payload += $this->contactPayload->createCustomerPayload(
            null,
            [
                'firstname'      => $order->getCustomerFirstname(),
                'lastname'       => $order->getCustomerLastname(),
                'emailaddress1'  => $order->getCustomerEmail(),
                'msdyn_sellable' => true,
            ]
        );
        $payload += $this->contactPayload->createExternalAttributesPayload(null);
        $payload += $this->contactPayload->createCustomerConsentPayload(null);
        $payload += $this->createCustomerAddressPayload($order);

        return $payload;
    }

    /**
     * Get Customer From Order Information and prepare payload for CRM Customer update
     *
     * @param OrderInterface $order
     *
     * @return array
     */
    public function updateCustomer(OrderInterface $order): array
    {
        $payload  = [];

        $payload += $this->contactPayload->createCustomerPayload(
            null,
            [
                'firstname'      => $order->getCustomerFirstname(),
                'lastname'       => $order->getCustomerLastname(),
                'emailaddress1'  => $order->getCustomerEmail(),
                'msdyn_sellable' => true,
            ]
        );

        $payload += $this->contactPayload->createCustomerConsentPayload(null, $order);
        $payload += $this->createCustomerAddressPayload($order);

        return $payload;
    }

    /**
     * Create Customer Address Payload for CRM
     *
     * @param OrderInterface $order
     *
     * @return array
     */
    private function createCustomerAddressPayload(OrderInterface $order): array
    {
        $payload         = [];
        $shippingAddress = $order->getShippingAddress();
        $billingAddress  = $order->getBillingAddress();

        $payload += [
            'address1_city'            => $billingAddress->getCity(),
            'address1_postalcode'      => $billingAddress->getPostcode(),
            'address1_country'         => $billingAddress->getCountryId(),
            'telephone1'               => $billingAddress->getTelephone(),
            'address1_stateorprovince' => $billingAddress->getRegion(),
            'address2_city'            => $shippingAddress->getCity(),
            'address2_postalcode'      => $shippingAddress->getPostcode(),
            'address2_country'         => $shippingAddress->getCountryId(),
            'address2_stateorprovince' => $shippingAddress->getRegion(),
        ];

        $streets = $billingAddress->getStreet();
        if (isset($streets[0])) {
            $payload['address1_line1'] = $streets[0];
        }

        if (isset($streets[1])) {
            $payload['address1_line2'] = $streets[1];
        }

        if (isset($streets[2])) {
            $payload['address1_line3'] = $streets[2];
        }

        $streets = $shippingAddress->getStreet();
        if (isset($streets[0])) {
            $payload['address2_line1'] = $streets[0];
        }

        if (isset($streets[1])) {
            $payload['address2_line2'] = $streets[1];
        }

        if (isset($streets[2])) {
            $payload['address2_line3'] = $streets[2];
        }

        return $payload;
    }
}
