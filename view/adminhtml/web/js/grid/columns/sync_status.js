define([
    'underscore',
    'Magento_Ui/js/grid/columns/column'
], function (_, Column) {
    'use strict';

    return Column.extend({
        defaults: {
            bodyTmpl: 'Rameera_ErpIntegration/ui/grid/cells/text'
        },

        getSyncStatusColor: function (row) {
            let label = this.getLabel(row);

            if (label === 'Processing') {
                return 'sync-processing';
            } else if (label === 'Synced') {
                return 'sync-synced';
            }

            return 'sync-not-synced';
        },

        getLabel: function (row) {
            return row.rameera_erpintegration_sync_status;
        }
    });
});


