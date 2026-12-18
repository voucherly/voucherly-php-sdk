<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\InvoiceAvailability;
use VoucherlyApi\VoucherlyObject;

/**
 * The invoice the Merchant offers at checkout, before a Payment exists.
 */
class PaymentGatewayListInvoice extends VoucherlyObject
{
    /**
     * `required` when every Payment gets an invoice, so the billing details must make one before the customer can pay. `onRequest` when the customer chooses: send a `taxCode` or a `vatNumber` in the billing details to ask for it. `unavailable` when the Merchant issues no invoice at checkout, so your checkout shows no invoice fields.
     * One of the {@see InvoiceAvailability} constants.
     */
    public ?string $availability;
}
