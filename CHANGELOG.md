# Changelog

## [Unreleased] — from 86e0c18 to 8228272 (2026-11-29)

### Added
- A new "After-payment message" field in the shop's CMS settings (Payments tab) lets site admins write a custom, rich-text message shown after checkout for direct credit payments. When set, it overrides the module's default message.
- Sensible default wording for direct credit: a "before payment" message ("Pay by direct credit into our bank account.") and an "after payment" message asking the customer to transfer payment, where previously both were empty.

### Changed
- The post-payment note stored on a direct credit payment now comes from the CMS-editable message first, falling back to the configured default.
- The ecommerce dependency is now pinned to `5.x-dev` rather than any version, aligning the module with Silverstripe 5.
- Installation docs rewritten to a short guide showing how to register the payment method in YAML config.

### Dependencies
- `sunnysideup/ecommerce`: constraint changed from `*` to `5.x-dev` (a development branch, not a tagged release).

### ⚠️ Review carefully
- **Database change:** a new `DirectCreditPaymentAfterMessage` (HTMLText) column is added to the ecommerce config table. Run `dev/build` on deploy.
- **Customer-facing content:** the new default messages will appear to customers at checkout unless overridden; the default after-payment text says "We will send you our bank account", so check it suits your process.
- **Payments:** this affects the message recorded on payments and shown after checkout.
- **Dependency:** requiring `5.x-dev` may affect installs that use stability constraints, and the module no longer accepts ecommerce versions outside that branch.



To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
