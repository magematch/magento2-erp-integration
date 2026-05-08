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

namespace Rameera\ErpIntegration\Ui\Component\Listing\Column\SyncStatus;

use Magento\Framework\Data\OptionSourceInterface;

class Options implements OptionSourceInterface
{
    public const STATUS_NOT_SYNCED = 'Not Synced';
    public const STATUS_PROCESSING = 'Processing';
    public const STATUS_SYNCED     = 'Synced';

    /**
     * @ingeritDoc
     */
    public function toOptionArray()
    {
        return [
            self::STATUS_NOT_SYNCED,
            self::STATUS_PROCESSING,
            self::STATUS_SYNCED,
        ];
    }
}
