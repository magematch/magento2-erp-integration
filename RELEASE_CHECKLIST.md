# Release Checklist — magematch/magento2-erp-integration

## Pre-release
- [ ] `composer validate --no-check-lock --strict` passes
- [ ] All PHP files pass `php -l`
- [ ] All XML files are well-formed
- [ ] Shared dependency `magematch/magento2-integration` is available and installable
- [ ] `registration.php`, `composer.json`, and `etc/module.xml` use `Rameera_ErpIntegration`
- [ ] All PHP classes autoload under `Rameera\\ErpIntegration\\`
- [ ] Admin order grid sync status renders correctly
- [ ] ERP queue publisher and consumer configuration are present and enabled

## Release
- [ ] Tag release: `git tag v1.0.0 && git push --tags`
- [ ] Publish package on Packagist

## Post-release
- [ ] Run `bin/magento setup:upgrade`
- [ ] Flush Magento cache
- [ ] Verify manual admin sync action works
- [ ] Verify queue consumer can process ERP order sync messages
