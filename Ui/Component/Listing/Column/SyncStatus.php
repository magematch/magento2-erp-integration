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

namespace Rameera\ErpIntegration\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;
use Rameera\ErpIntegration\Configuration\Setting;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Rameera\ErpIntegration\Model\ResourceModel\GetSyncStatusForOrder;

class SyncStatus extends Column
{
    /**
     * @var GetSyncStatusForOrder
     */
    protected GetSyncStatusForOrder $getSyncStatusForOrder;

    /**
     * @var Setting
     */
    protected Setting $setting;

    /**
     * Constructor
     *
     * @param ContextInterface      $context
     * @param UiComponentFactory    $uiComponentFactory
     * @param GetSyncStatusForOrder $getSyncStatusForOrder
     * @param Setting               $setting
     * @param array                 $components
     * @param array                 $data
     */
    public function __construct(
        ContextInterface      $context,
        UiComponentFactory    $uiComponentFactory,
        GetSyncStatusForOrder $getSyncStatusForOrder,
        Setting               $setting,
        array                 $components = [],
        array                 $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);

        $this->getSyncStatusForOrder = $getSyncStatusForOrder;
        $this->setting               = $setting;
    }

    /**
     * Prepare data source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['totalRecords'])
            && $dataSource['data']['totalRecords'] > 0
        ) {
            foreach ($dataSource['data']['items'] as &$row) {
                $row['rameera_erpintegration_sync_status'] = $this->getSyncStatusForOrder->execute((int)$row['entity_id']);
            }
        }
        unset($row);

        return $dataSource;
    }

    /**
     * @inerhitDoc
     */
    public function prepare()
    {
        parent::prepare();
        if (!$this->setting->isEnabled()) {
            $this->_data['config']['componentDisabled'] = true;
        }
    }

}
