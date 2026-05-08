# MageMatch ERP Integration for Magento 2

Magento 2 module for ERP order synchronization, status publishing, admin sync tooling, queue consumers, and ERP request formatting.

**Composer Package:** `magematch/magento2-erp-integration`  
**Magento Module:** `Rameera_ErpIntegration`

## Features

- Publishes and consumes ERP order sync messages
- Formats ERP order payloads and access token requests
- Adds admin order grid ERP sync status column and manual sync action
- Synchronizes order status changes to ERP
- Includes setup patches for ERP-related order status/state bootstrapping
- Provides API and Web API endpoints for ERP status changes

## Requirements

| Dependency | Version |
|---|---|
| PHP | `^8.1 || ^8.2 || ^8.3 || ^8.4` |
| `magento/framework` | `^103.0` |
| `magematch/magento2-integration` | `^1.0` |

## Installation

```bash
composer require magematch/magento2-erp-integration
bin/magento module:enable Rameera_ErpIntegration
bin/magento setup:upgrade
bin/magento cache:flush
```

## Compatibility Notes

- This package is published under the `magematch` Composer vendor and GitHub organization.
- The Magento module name remains `Rameera_ErpIntegration` for backward compatibility.
- The shared base dependency is the Composer package `magematch/magento2-integration`, which provides the Magento module `Rameera_Integration`.

## License

MIT — see [LICENSE](LICENSE).
