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

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Sales\Model\Order;
use Magento\Framework\Setup\ModuleDataSetupInterface;

/**
 * Alter Order Increment ID Prefix for ERP
 *
 * @author MageMatch <arjundhiman90@gmail.com>
 */
class AlterIncrementId implements DataPatchInterface
{
    private const NEW_ORDER_PREFIX = '9';

    /**
     * @var string
     */
    private $profileTableName = 'sales_sequence_profile';

    /**
     * @var string
     */
    private $metaTableName = 'sales_sequence_meta';

    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetp;

    /**
     * AlterIncrementId constructor.
     * @param ModuleDataSetupInterface $moduleDataSetp
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetp
    ) {
        $this->moduleDataSetp = $moduleDataSetp;
    }

    /**
     * @return $this
     */
    public function apply(): self
    {
        $connection = $this->moduleDataSetp->getConnection();
        $select = $connection->select();
        $select->distinct(true)
            ->from($this->metaTableName, 'meta_id')
            ->where('entity_type = ?', Order::ENTITY);

        $metaIds = $connection->fetchAssoc($select);
        $connection->update(
            [
                'main' => $this->profileTableName
            ],
            [
                'prefix' => self::NEW_ORDER_PREFIX
            ],
            [
                'meta_id IN (?)' => array_keys($metaIds)
            ]
        );

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public static function getDependencies()
    {
        return [];
    }
}
