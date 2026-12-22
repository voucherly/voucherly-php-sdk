<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\DiscountLevel;
use VoucherlyApi\Enum\DiscountOrigin;
use VoucherlyApi\VoucherlyObject;

class PaymentDiscount extends VoucherlyObject
{
    /**
     * The discount’s name, meant to be displayable to the customer.
     */
    public ?string $discountName;

    /**
     * The discount’s description. Use this field to optionally store a long form explanation of the product being sold for your own rendering purposes.
     */
    public ?string $discountDescription;

    /**
     * `Line` when the discount is already in the `discountAmount` of the lines it applies to, `Subtotal` when it comes off the sum of the lines and leaves them as they are.
     * One of the {@see DiscountLevel} constants.
     */
    public ?string $level;

    /**
     * Who prices the discount again when the order changes. `Creator` is a discount you declared, which a confirmation with `lines` sends back with what it is worth on the order as delivered, when you declared it with a `promotion.externalId`. `Coupon` is a Voucherly coupon, which Voucherly prices again. `LoyaltySystem` is a promotion of the merchant's loyalty system or POS, which that system prices again.
     * One of the {@see DiscountOrigin} constants.
     */
    public ?string $origin;

    /**
     * In cents, what the discount is worth. A discount of `level` `Subtotal` comes off the sum of the lines; one of `level` `Line` is already in their `discountAmount` and is not taken off again.
     */
    public ?int $amount;

    /**
     * In cents, what the discount is worth on what a confirmation with `lines` delivered, as `confirmedFinalAmount` is for a line. `null` while it is worth its `amount`, before such a confirmation or when the confirmation leaves it whole. A discount you added at confirmation has `amount` `0` and is worth this. The lines confirmed, less the `confirmedAmount` of the discounts of `level` `Subtotal`, make the `confirmedAmount` of the Payment.
     */
    public ?int $confirmedAmount;

    /**
     * Primary external reference for the discount, used by Voucherly to reconcile it across systems and to correctly compute reporting.
     */
    public ?string $externalId1;

    /**
     * Secondary external reference for the discount, used by Voucherly to reconcile it across systems and to correctly compute reporting.
     */
    public ?string $externalId2;

    /**
     * The code of the Voucherly coupon that produced this discount, as passed in the `couponCode` of a discount of the request.
     */
    public ?string $couponCode;

    /**
     * The code the customer entered to get this discount, outside Voucherly. Either the code of a discount you declared, as passed in the `promotion.code` of a discount of the request, or the code of a promotion priced by the merchant's POS, such as one entered at the table, which Voucherly passes back to the POS. Voucherly does not validate it.
     */
    public ?string $externalCouponCode;

    /**
     * The loyalty points spent to obtain this discount.
     */
    public ?int $points;
}
