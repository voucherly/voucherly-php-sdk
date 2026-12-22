<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\VoucherlyObject;

/**
 * A discount you declared, in the shape of the creation.
 */
class ConfirmPaymentRequestDiscount extends VoucherlyObject
{
    /**
     * In cents, what the discount takes off the order as delivered, `0` when it no longer applies. It may be lower or higher than at creation.
     * Required.
     */
    public ?int $amount;

    /**
     * The promotion behind the discount, found by its `externalId`, case ignored, which is therefore required. An `externalId` no discount of the Payment carries adds a discount the merchant gave after the order was placed, and then requires `name`. For a discount the Payment already has, `name`, `description` and `code` are ignored.
     * Required.
     */
    public ?PaymentDiscountPromotion $promotion;

    protected static function types(): array
    {
        return [
            'promotion' => PaymentDiscountPromotion::class,
        ];
    }
}
