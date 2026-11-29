# FreshBooks PHP SDK Changelog

## Unreleased

## 1.1.0

- Support for PHP 8.6
- Fix accounting dates on systems without the legacy `US/Eastern` time zone name
  (Debian 13, Ubuntu 24.04)

## 1.0.0

- *Partial Breaking change*: Removing `spatie/data-transfer-object` usage.
  This converts the data models to handle requests and responses without Spatie,
  which is no longer in development. This is a partial breaking change, as the
  SDK's methods will accept and return the same data model classes, but the
  models will no longer inherit from `DataTransferObject`, so any code that relies
  on that will break.

## 0.9.0

- Support for PHP 8.5

## 0.8.0

- Support for PHP 8.3
- Handle file uploads and invoice, expense attachments
- Handle new API version webhook event errors

## 0.7.0

- Added Invoice Payment Options resource
- Added Webhook Callback resource
- Remove warnings in PHP 8.2
- Handle new API version accounting errors

## 0.6.0

- Added Projects resource
- Added Expense Categories resource
- Added list sort builder
- Updated list models with new `pages()` function to standardize pagination with different models
- Make invoice LineItem's taxNumber1 and taxNumber2 readonly due to FreshBooks API change

## 0.5.0

- Fixed issue with sending invoice models fields that are only write-on-create
- Support expense attachments
- Added support for invoice presentations
- Added fields to Business model (address and phone)

## 0.4.0

- Support for items
- Support for tasks
- Change quantity field on invoice lines and items to float

## 0.3.0

- Support for expenses
- Support for resource includes
- Support for resource list filters
- Support for PHP 8.1

## 0.2.0

- Add OAuth authentication methods
- Add current user and identity model (identity, business, business membership)
- Set dependencies to stable versions

## 0.1.0

Basic Invoicing workflow functionality

- Supports clients, invoices, line items, payments, taxes
