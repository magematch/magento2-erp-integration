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

namespace Rameera\ErpIntegration\Configuration;

use Magento\Sales\Api\Data\OrderPaymentInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\ScopeInterface;
use Rameera\Integration\Configuration\AbstractSetting;

/**
 * Configuration Setting
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class Setting extends AbstractSetting
{
    /**
     * General System Paths
     */
    const AUTH_BASE_URL                   = 'erp_integration/access_token/base_url';
    const AUTH_ENDPOINT                   = 'erp_integration/access_token/auth_endpoint_url';
    const CLIENT_ID                       = 'erp_integration/access_token/client_id';
    const CLIENT_SECRET                   = 'erp_integration/access_token/client_secret';
    const GRANT_TYPE                      = 'erp_integration/access_token/grant_type';
    const BASE_URL                        = 'erp_integration/orders/base_url';
    const ERP_USER_ID                     = 'erp_integration/access_token/user_id';
    const ERP_ACCESS_SCOPE                = 'erp_integration/orders/scope';
    const ERP_SECRET_KEY                  = 'erp_integration/orders/secret_key';
    const ERP_OUN_NUMBER                  = 'erp_integration/orders/oun';
    const ERP_CREATE_CONTACT_ENDPOINT     = 'erp_integration/orders/create_endpoint_url';
    const ERP_PAYMENT_TENDER_ID           = 'erp_integration/orders/payment_tender_id';
    const ERP_ENABLED                     = 'erp_integration/orders/enabled';

    /**
     * @var SerializerInterface
     */
    protected SerializerInterface $serializer;

    /**
     * Constructor
     *
     * @param ScopeConfigInterface $scopeConfig
     * @param SerializerInterface  $serializer
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        SerializerInterface $serializer
    ) {
        parent::__construct($scopeConfig);

        $this->serializer = $serializer;
    }

    /**
     * Get the API Authentication Username
     *
     * @return string
     */
    public function getClientId(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::CLIENT_ID,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get the API Authentication Password
     *
     * @return string
     */
    public function getClientSecret(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::CLIENT_SECRET,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Grant Header Value
     *
     * @return string
     */
    public function getGrantType(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::GRANT_TYPE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get CRM Access Scope
     *
     * @return string
     */
    public function getAccessScope(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::ERP_ACCESS_SCOPE,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get ERP Secret Key
     *
     * @return string
     */
    public function getSecretKey(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::ERP_SECRET_KEY,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get OUN Number
     *
     * @return string
     */
    public function getOunNumber(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::ERP_OUN_NUMBER,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get User ID
     *
     * @return string
     */
    public function getUserId(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::ERP_USER_ID,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get the API Authentication Endpoint
     *
     * @return string
     */
    public function getAuthUrl(): string
    {
        return (string) $this->buildUrl(
            self::AUTH_ENDPOINT,
            $this->getAuthBaseUrl()
        );
    }

    /**
     * Get the API Authentication Base URL
     *
     * @return string
     */
    public function getAuthBaseUrl(): string
    {
        return (string) $this->scopeConfig->getValue(
            self::AUTH_BASE_URL,
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get Create Order Endpoint
     *
     * @return string
     */
    public function getCreateOrderEndpoint(): string
    {
        return (string) $this->buildUrl(self::ERP_CREATE_CONTACT_ENDPOINT);
    }

    /**
     * Get Payment Tender ID
     *
     * @param OrderPaymentInterface $payment
     *
     * @return string
     */
    public function getOrderPaymentTenderId(OrderPaymentInterface $payment): string
    {
        $paymentMethodTenderIdsConfig = $this->serializer->unserialize(
            (string)$this->scopeConfig->getValue(self::ERP_PAYMENT_TENDER_ID)
        );

        foreach ($paymentMethodTenderIdsConfig as $item) {
            $paymentMethod = explode('|', (string)$item['payment_method']);
            $paymentMethodCode = $paymentMethod[0] ?? '';

            if ($paymentMethodCode != $payment->getMethod()) {
                continue;
            } elseif (!empty($paymentMethod[1])) {
                $paymentConfigAdditional = explode(':', (string)$paymentMethod[1]);
                $paymentConfigAdditionalKey = $paymentConfigAdditional[0] ?? '';
                $paymentConfigAdditionalValue = $paymentConfigAdditional[1] ?? '';

                $paymentAdditional = $payment->getAdditionalInformation();
                if (isset($paymentAdditional[$paymentConfigAdditionalKey])
                    && $paymentAdditional[$paymentConfigAdditionalKey] == $paymentConfigAdditionalValue
                ) {
                    return $item['tender_id'];
                } elseif ($payment->getCcType() == $paymentConfigAdditionalValue) {
                    return $item['tender_id'];
                }
            } else {
                return $item['tender_id'];
            }
        }

        return '';
    }

    /**
     * Is ERP Sync Enabled
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return (bool) $this->scopeConfig->isSetFlag(
            self::ERP_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
}
