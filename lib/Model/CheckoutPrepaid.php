<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * The prepaid amount of the customer's Company, with the names of the prepaid balance of a Customer. Every amount is `null` when the Company hides its prices, and the prepaid amount is offered then only when it covers all that is left to pay.
 */
class CheckoutPrepaid extends VoucherlyObject
{
    /**
     * In cents, what is left of the daily allowance on the `referenceDate` of the Payment. `null` with no daily cap.
     */
    public ?int $availableAmount;

    /**
     * In cents, what was already spent on that day.
     */
    public ?int $usedAmount;

    /**
     * In cents, what the prepaid amount pays on this Payment.
     */
    public ?int $spendableAmount;
}
