<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\VoucherlyObject;

/**
 * A promotion of your system, such as a cart rule or a coupon of your shop, as `product` describes the product of a line.
 */
class PaymentDiscountPromotion extends VoucherlyObject
{
    /**
     * The ID of the promotion in your system. A promotion applies once to an order, so two discounts of a Payment cannot share it, case ignored, or the request is refused with a 400 whose `parameter` is `Discounts`. A confirmation with `lines` finds the discount by it and sends back what it is worth on the order as delivered. Returned as the `externalId1` of the discount, as `product.externalId` is returned as the `productExternalId1` of a line.
     */
    public ?string $externalId;

    /**
     * The name of the promotion, displayable to the customer. Required, except at confirmation for a discount the Payment already has. Returned as the `discountName` of the discount.
     */
    public ?string $name;

    /**
     * A longer explanation of the promotion. Returned as the `discountDescription` of the discount.
     */
    public ?string $description;

    /**
     * The code the customer entered in your shop to get the promotion. The payment page shows it among the codes applied, next to `name`, with nothing to remove it. Voucherly does not validate it. Returned as the `externalCouponCode` of the discount.
     */
    public ?string $code;
}
