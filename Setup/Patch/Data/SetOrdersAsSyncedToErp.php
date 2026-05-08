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

namespace Rameera\ErpIntegration\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\App\ResourceConnection;

class SetOrdersAsSyncedToErp implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    protected ModuleDataSetupInterface $moduleDataSetup;

    /**
     * @var ResourceConnection
     */
    protected ResourceConnection $resourceConnection;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param ResourceConnection       $resourceConnection
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        ResourceConnection       $resourceConnection
    ) {
        $this->moduleDataSetup    = $moduleDataSetup;
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * @inerhitDoc
     */
    public function apply(): void
    {
        $connection = $this->moduleDataSetup->getConnection();

        $connection->update(
            $this->resourceConnection->getTableName('sales_order'), // Get correct table prefix using resourceConnection
            [
                'is_published_to_erp' => 1,
                'is_synced_to_erp'    => 1,
            ]
        );
    }

    /**
     * @inerhitDoc
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * @inerhitDoc
     */
    public function getAliases()
    {
        return [];
    }
}
