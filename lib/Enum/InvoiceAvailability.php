<?php

namespace VoucherlyApi\Enum;

/**
 * `required` when every Payment of this sales channel gets an invoice, so the billing details must make one before the customer can pay. `onRequest` when the customer chooses: send a `taxCode` or a `vatNumber` in the billing details to ask for it. `unavailable` when the merchant issues no invoice at checkout.
 */
final class InvoiceAvailability
{
    public const REQUIRED = 'required';

    public const ON_REQUEST = 'onRequest';

    public const UNAVAILABLE = 'unavailable';
}
