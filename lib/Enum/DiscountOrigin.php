<?php

namespace VoucherlyApi\Enum;

/**
 * Who prices the discount again when the order changes. `Creator` is a discount you declared, which a confirmation with `lines` sends back with what it is worth on the order as delivered, when you declared it with a `promotion.externalId`. `Coupon` is a Voucherly coupon, which Voucherly prices again. `LoyaltySystem` is a promotion of the merchant's loyalty system or POS, which that system prices again.
 */
final class DiscountOrigin
{
    public const CREATOR = 'Creator';

    public const COUPON = 'Coupon';

    public const LOYALTY_SYSTEM = 'LoyaltySystem';
}
