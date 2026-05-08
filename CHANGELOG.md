# Changelog

All notable changes to `magematch/magento2-erp-integration` are documented here.

## [1.0.0] - 2026-04-16

### Added
- Initial release as `Rameera_ErpIntegration` with standardized module identity
- Standard packaging, MIT licensing, README, release checklist, and CI workflow

### Changed
- Renamed PHP namespaces from legacy vendor namespace to `Rameera\\ErpIntegration`
- Renamed Magento module identity from legacy vendor module name to `Rameera_ErpIntegration`
- Updated ERP integration dependency references to the shared package `magematch/magento2-integration` while preserving the Magento module dependency `Rameera_Integration` / `Rameera\\Integration`
- Renamed internal admin route and grid sync-status identifiers to `rameera_erpintegration_*`
- Normalized authorship and metadata to `MageMatch <arjundhiman90@gmail.com>`
