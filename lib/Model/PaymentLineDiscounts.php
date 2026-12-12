<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

class PaymentLineDiscounts extends VoucherlyObject
{
    /**
     * The position of the discount in the `discounts` of the Payment, from 0.
     */
    public ?int $discountIndex;

    /**
     * In cents, what the discount takes off this line.
     */
    public ?int $amount;
}
