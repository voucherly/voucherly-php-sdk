# Changelog

## 2.6.0 - 2026-12-22

- `$client->payments->checkout()` answers what the Payment Component would offer to pay a Payment built from a `PaymentCheckoutRequest`, without creating it: a `PaymentCheckout` with the payment gateways it would show, as `CheckoutPaymentGateway`, the customer's credit (`CheckoutWallet`) and prepaid amount (`CheckoutPrepaid`), the amounts (`PaymentCheckoutAmounts`), the lines, the discounts and the invoice availability. No property is required, and an empty request returns the catalog of the configuration.
- `$client->payments->retrieveCheckout()` answers the same for what is left to pay of a saved Payment, and throws `ConflictException` with `PAYMENT_CLOSED` when the Payment is no longer requested.
- `$client->payments->quote()` and `PaymentQuote` are removed, because the API no longer has the operation: call `checkout()` instead.
- `PaymentGatewayList::$invoice`, `$storeId` and `$paymentGatewayConfigurationId` are removed, because the API no longer returns them: read them from `checkout()`.
- `PaymentDiscountRequest::$promotion`, a `PaymentDiscountPromotion` with `$externalId`, `$name`, `$description` and `$code`, names the promotion of your system behind a discount. It replaces `$discountName` and `$discountDescription`, which are removed.
- `ConfirmPaymentRequest::$discounts`, as `ConfirmPaymentRequestDiscount`: with `$lines`, what each discount you declared with a `promotion.externalId` takes off the order once it is changed. A missing or extra one fails with `DISCOUNTS_MISMATCH`.
- `PaymentDiscount::$origin` says who prices the discount again when the order changes (`DiscountOrigin`: `Creator`, `Coupon`, `LoyaltySystem`), and `$confirmedAmount` what it is worth after a confirmation with lines.

## 2.5.0 - 2026-12-18

- `PaymentGatewayList::$invoice`, a `PaymentGatewayListInvoice`: `$availability` (`InvoiceAvailability`) says whether your checkout should collect the invoice data, before any Payment exists.
- `PaymentInvoice::$missing` lists what the invoice asked for still lacks, as `InvoiceMissingData` values (`name`, `taxId`, `address`, `email`, `sdi`, `pec`); empty when nothing is missing.
- `PaymentInvoice::$availability` and `$problem`, with the `InvoiceProblem` enum, are removed, because the API no longer returns them: read the availability from `$client->paymentGateways->list()` and what is missing from `$missing`.
- Billing details with a `$taxCode` or a `$vatNumber` that cannot make an invoice are refused with `VALIDATION_ERROR`, and `getParameter()` names the field to fix, such as `BillingDetails.TaxCode`.
- A transaction while the invoice lacks data is refused with `INVOICE_DATA_REQUIRED`, with the list in `getExtensions()['missing']`.
- `LineOrigin::COUPON`: the line is the gift product of a coupon.

## 2.4.0 - 2026-12-17

- `$billingDetails` and `$shippingDetails` on `CreatePaymentRequest`, `UpdatePaymentRequest` and `Payment`: the billing and delivery details of the order, with a `PaymentAddress`. On `UpdatePaymentRequest` each replaces the details of the Payment whole, and an explicit `null` takes them away.
- `$billingDetails` is a `PaymentBillingDetails`, which also carries the invoice data `$taxCode`, `$vatNumber`, `$sdi` and `$pec`. With the invoice on request, a `$taxCode` or a `$vatNumber` asks for the invoice instead of the scontrino. `$shippingDetails` is a `PaymentContactDetails`.
- `Payment::$invoice`, a `PaymentInvoice`: `$availability` says whether your checkout should collect the invoice data (`InvoiceAvailability`), `$requested` whether the Payment asks for an invoice, and `$problem` what in the billing details keeps it from being issued (`InvoiceProblem`).
- `CreatePaymentRequest::$shippingAddress` is `@deprecated`: send `$shippingDetails` instead.

## 2.3.0 - 2026-12-13

- `ListPaymentGatewayParams::$storeExternalId1` and `$storeExternalId2` list the PaymentGateways of a Store you know only by your own identifiers, looked up as on Payment creation.
- `PaymentGatewayList::$paymentGatewayConfigurationId` and `$storeId` say which configuration and which Store the list was resolved for.
- `$client->paymentGateways->list()` throws `NotFoundException` when the Store or the configuration you name does not exist.

## 2.2.0 - 2026-12-12

- `$client->payments->update()` changes the lines, discounts, store, customer, `$referenceId` and metadata of a Payment, with `UpdatePaymentRequest`: only the properties you assign are sent, and an explicit `null` on `$storeId` takes the store away.
- `PaymentGatewayInclude::METHODS` returns the modalities of each payment gateway in `PaymentGateway::$methods`, as `PaymentGatewayMethod`; `$checkoutName` and `$checkoutImages` on both.
- `$metadata` on `Company`, `CreateCompanyRequest` and `UpdateCompanyRequest`. A `CreateCompanyRequest` with a `$referenceId` already in use updates that Company instead of failing.
- `$company` on `CreateCustomerRequest` and `UpdateCustomerRequest`, and `$registeredAt` on `UpdateCustomerRequest`.
- `$allowPromotions` on `CreatePaymentRequest` and `Payment`, `PaymentQuote::$subtotalAmount`, and `PaymentLine::$discounts`, the share of each discount on the line.
- `PaymentLineRequest::$giftCard`, the dedication and recipients of the vouchers a line issues.
- `CreditCardInfo::$fingerprint`, `Transaction::$confirmedOnUtc`, `PrepaidPolicy::$hidesPrices` and `OperationType::AUTHORIZATION_EXPIRED`.
- `Company::$priceAdjustmentPercentage` is removed: the API no longer returns it.

## 2.1.0 - 2026-11-03

- `$client->payments->quote()` prices the body of a Payment without creating it, and returns a `PaymentQuote`.
- `$client->companies->update()` updates a Company by ID or join code, with `UpdateCompanyRequest`: only the properties you assign are sent, and an explicit `null` removes the `$referenceId`.
- `$referenceId` on `Company`, `CreateCompanyRequest` and `ListCompanyParams`, and on `CreateCustomerRequest`, `UpdateCustomerRequest` and `ListCustomerParams`: the ID in your own system.
- `CreatePaymentRequest::$customer`, a `CreatePaymentRequestCustomer` with `$referenceId`, `$email`, `$firstName`, `$lastName`, `$phoneNumber`, `$emailVerified` and `$phoneVerified`. It replaces `$customerEmail`, `$customerFirstName`, `$customerLastName` and `$customerPhoneNumber`, which are now `@deprecated`.
- `CreatePaymentRequest::$company`, a `CreatePaymentRequestCompany` with `$referenceId`, `$name` and `$joinCode`: the Payment finds the Company by its reference or creates it, and its Customer joins it.
- On the Customer: `$language`, `$birthDate`, `$consents`, `$origin` and `$registered`; on the requests that create and update it, `$language`, `$birthDate` and `$consents`, plus `$origin` and `$registeredAt` on creation.
- `Payment::$subtotalAmount`, `PaymentLine::$subtotalDiscountAmount`, options of an option on `PaymentLineModifier::$modifiers`, and `CustomerAddress::$additionalInformation`.
- The meal-voucher amounts and counts, confirmed and refunded, on the revenues reports.
- `LineOrigin::LIVE_OFFER`.
- `Store::$reservationIsActive`, reservations used at all, and `Store::$reservationOnlineIsActive`, reservations open on the site, in place of `$ecommerceReservationIsActive`, also on `StoreRequest`.
- A discount has `$level`, `LINE` or `SUBTOTAL` from `DiscountLevel`, its `$amount` in cents and `$externalCouponCode`, in place of `$type`, `$value`, `$index` and `DiscountType`. The discounts of `CreatePaymentRequest` are `PaymentDiscountRequest`.
- `$refundMode` on `RefundPaymentRequest` and `RefundPaymentRequestTransaction`, in place of `$asCredit`: `RefundMode::CREDIT` credits the customer's wallet.

## 2.0.0 - 2026-10-01

Rewritten from the OpenAPI spec of the Voucherly API, as published on 2026-10-01. The upgrade from 1.x is described in [UPGRADE-2.0.md](https://github.com/voucherly/voucherly-php-sdk/blob/main/UPGRADE-2.0.md).

- Every public operation of the API: 43 operations over companies, customers and their addresses, wallet and prepaid balance, payment methods, payments, receipts, terminals, stores, concept stores, store areas, payment gateways and the volumes report.
- `VoucherlyClient`, created with an array of options, replaces the static `Api` configuration, so one process can use more than one key.
- Typed models, request and parameter classes, and enums as class constants. A request sends only the properties assigned to it, an explicit `null` included.
- Responses accept fields and enum values that the SDK does not know yet.
- Exceptions carry the HTTP status, the problem details and the raw body, with a subclass for each error status of the spec, and a `ConnectionException` for network errors and timeouts.
- The HTTP transport can be replaced through `TransportInterface`. The default cURL transport has a connection timeout of 10 seconds and a total timeout of 30 seconds.
- Platform keys, with the `merchantId` and `tenant` options.
- PHP 7.4 or later; `ext-mbstring` is no longer required.

## 1.x

See the [releases on GitHub](https://github.com/voucherly/voucherly-php-sdk/releases).
