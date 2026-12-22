<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * The amounts of a Payment, in cents.
 */
class PaymentCheckoutAmounts extends VoucherlyObject
{
    /**
     * In cents, the sum of the lines before any discount.
     */
    public ?int $totalAmount;

    /**
     * In cents, the sum of the `finalAmount` of the lines, before the discounts of `level` `Subtotal`.
     */
    public ?int $subtotalAmount;

    /**
     * In cents, every discount, on the lines and on the whole Payment.
     */
    public ?int $discountAmount;

    /**
     * In cents, what the customer pays.
     */
    public ?int $finalAmount;

    /**
     * In cents, the part of `finalAmount` that meal vouchers can pay.
     */
    public ?int $foodAmount;
}
