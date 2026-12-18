<?php

namespace VoucherlyApi\Enum;

/**
 * `required` when every Payment gets an invoice, so the billing details must make one before the customer can pay. `onRequest` when the customer chooses: send a `taxCode` or a `vatNumber` in the billing details to ask for it. `unavailable` when the Merchant issues no invoice at checkout, so your checkout shows no invoice fields.
 */
final class InvoiceAvailability
{
    public const REQUIRED = 'required';

    public const ON_REQUEST = 'onRequest';

    public const UNAVAILABLE = 'unavailable';
}
