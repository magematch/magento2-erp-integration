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

namespace Rameera\ErpIntegration\Plugin\Button;

use Magento\Backend\Model\UrlInterface;
use Magento\Backend\Block\Widget\Button\ButtonList;
use Magento\Backend\Block\Widget\Button\ToolbarInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Rameera\ErpIntegration\Configuration\Setting;

class ToolbarPlugin
{
    /**
     * @var Setting
     */
    protected Setting $setting;

    /**
     * @var UrlInterface
     */
    protected UrlInterface $backendUrl;

    /**
     * Constructor
     *
     * @param Setting      $setting
     * @param UrlInterface $backendUrl
     */
    public function __construct(
        Setting $setting,
        UrlInterface $backendUrl
    ) {

        $this->setting = $setting;
        $this->backendUrl = $backendUrl;
    }

    /**
     * Add ERP Integration buttons.
     *
     * @param ToolbarInterface $subject
     * @param AbstractBlock $context
     * @param ButtonList $buttonList
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforePushButtons(
        ToolbarInterface $subject,
        AbstractBlock $context,
        ButtonList $buttonList
    ): void {
        if (!$this->setting->isEnabled()) {
            return;
        }

        $order = false;
        if ($context->getNameInLayout() != 'sales_order_edit') {
            $order = $context->getOrder();
        }

        if (!$order) {
            return;
        }

        if (!$order->getIsSyncedToErp()) {
            $message = __('Are you sure you want to sync the order to ERP?');
            $buttonList->add(
                'sync_to_erp',
                [
                    'label' => __('Sync to ERP'),
                    'onclick' => "confirmSetLocation('{$message}', '{$this->getSyncToErpUrl($order->getId())}')",
                    'class' => 'reset',
                    'id' => 'sync_to_erp'
                ]
            );
        }
    }

    /**
     * Sync to ERP URL getter
     *
     * @param string $orderId
     *
     * @return string
     */
    public function getSyncToErpUrl(string $orderId): string
    {
        return $this->backendUrl->getUrl('rameera_erpintegration/sales_order/syncToErp', ['order_id' => $orderId]);
    }
}
