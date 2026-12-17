<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\InvoiceAvailability;
use VoucherlyApi\Enum\InvoiceProblem;
use VoucherlyApi\VoucherlyObject;

/**
 * The invoice of the Payment, as your checkout needs it to collect the invoice data.
 */
class PaymentInvoice extends VoucherlyObject
{
    /**
     * `required` when every Payment of this sales channel gets an invoice, so the billing details must make one before the customer can pay. `onRequest` when the customer chooses: send a `taxCode` or a `vatNumber` in the billing details to ask for it. `unavailable` when the merchant issues no invoice at checkout.
     * One of the {@see InvoiceAvailability} constants.
     */
    public ?string $availability;

    /**
     * Whether the Payment asks for an invoice, or already has one.
     */
    public ?bool $requested;

    /**
     * What in the billing details keeps the requested invoice from being issued, or `null` when nothing does. Until it is fixed, the payment page shows the reason and the customer cannot pay.
     * One of the {@see InvoiceProblem} constants.
     */
    public ?string $problem;
}
