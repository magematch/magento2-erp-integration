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

namespace Rameera\ErpIntegration\Plugin\Model\Quote\Item;

use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Quote\Model\Quote\Item\ToOrderItem;
use Magento\Quote\Model\Quote\Item\AbstractItem;

class ToOrderItemPlugin
{
    /**
     * Apply offer data per item in order if available
     *
     * @param ToOrderItem        $subject
     * @param OrderItemInterface $result
     * @param AbstractItem       $item
     * @param array              $additional
     *
     * @return OrderItemInterface
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterConvert(
        ToOrderItem $subject,
        OrderItemInterface $result,
        AbstractItem $item,
        $additional = []
    ): OrderItemInterface {
        $result->setData(
            'offer_id',
            $item->getProduct()->getData('offer_id')
        );

        $result->setData(
            'offer_name',
            $item->getProduct()->getData('offer_name')
        );

        return $result;
    }
}
