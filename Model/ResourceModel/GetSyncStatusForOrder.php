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

namespace Rameera\ErpIntegration\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;
use Rameera\ErpIntegration\Ui\Component\Listing\Column\SyncStatus\Options;

class GetSyncStatusForOrder
{
    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        ResourceConnection $resourceConnection
    ) {
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * Get status by order ID
     *
     * @param int $orderId
     * @return string
     */
    public function execute(int $orderId): string
    {
        $salesConnection = $this->resourceConnection->getConnection('sales');
        $orderTableName = $this->resourceConnection->getTableName('sales_order', 'sales');

        $orderSelect = $salesConnection->select()
            ->from(
                ['sales_order' => $orderTableName],
                ['is_published_to_erp', 'is_synced_to_erp']
            )
            ->where('sales_order.entity_id = ?', $orderId);

        $data = $salesConnection->fetchRow($orderSelect);

        $isPublished = $data['is_published_to_erp'] ?? false;
        $isSynced = $data['is_synced_to_erp'] ?? false;

        if ($isSynced) {
            return Options::STATUS_SYNCED;
        } elseif ($isPublished && !$isSynced) {
            return Options::STATUS_PROCESSING;
        }

        return Options::STATUS_NOT_SYNCED;
    }
}
