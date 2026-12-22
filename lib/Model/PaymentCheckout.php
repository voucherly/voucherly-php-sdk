<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * What the Payment Component offers to pay a Payment, saved or only built from a body. Draw from it only the options of your own checkout.
 */
class PaymentCheckout extends VoucherlyObject
{
    /**
     * The ID of the PaymentGatewayConfiguration the methods come from, resolved as on Payment creation.
     */
    public ?string $paymentGatewayConfigurationId;

    /**
     * The ID of the Store of the Payment. `null` when the body names no Store, or one that does not exist yet.
     */
    public ?string $storeId;

    /**
     * The invoice a Payment of the Merchant offers, so your checkout can show its invoice fields. It depends on the Merchant and the environment only.
     */
    public ?PaymentGatewayListInvoice $invoice;

    /**
     * The amounts of the Payment, priced as on creation. `null` without lines, and when the Company of the customer hides its prices.
     */
    public ?PaymentCheckoutAmounts $amounts;

    /**
     * The lines of the Payment, the products given by a coupon included (`origin` `Coupon`). `null` without lines, and when the prices are hidden.
     *
     * @var null|list<PaymentLine>
     */
    public ?array $lines;

    /**
     * The discounts of the Payment. `null` without lines, and when the prices are hidden.
     *
     * @var null|list<PaymentDiscount>
     */
    public ?array $discounts;

    /**
     * The payment gateways the Payment Component offers, the customer's credit (`WALLET`) and prepaid amount (`PREPAID`) first. A gateway with modalities carries in `methods` only the ones left, and is listed only while one is left; a gateway without modalities, such as a meal voucher circuit, has empty `methods` and counts as one option of its `type`.
     * Draw one option per modality, except meal vouchers: everything of `type` `MealVoucher` goes into a single option, which mounts the Payment Component with `paymentGateways.allowed: ["MealVoucher"]`.
     *
     * @var null|list<CheckoutPaymentGateway>
     */
    public ?array $paymentGateways;

    protected static function types(): array
    {
        return [
            'invoice' => PaymentGatewayListInvoice::class,
            'amounts' => PaymentCheckoutAmounts::class,
            'lines' => [PaymentLine::class],
            'discounts' => [PaymentDiscount::class],
            'paymentGateways' => [CheckoutPaymentGateway::class],
        ];
    }
}
