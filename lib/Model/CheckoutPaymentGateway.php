<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\CheckoutAction;
use VoucherlyApi\Enum\PaymentGatewayType;
use VoucherlyApi\VoucherlyObject;

/**
 * A payment gateway of the checkout of a Payment, as in List all PaymentGateways with `include=Methods`, and the customer's balance for the credit and the prepaid amount.
 */
class CheckoutPaymentGateway extends VoucherlyObject
{
    /**
     * Unique identifier for the payment gateway.
     */
    public ?string $id;

    /**
     * The display name of the payment gateway.
     */
    public ?string $name;

    /**
     * The type of payment gateway.
     * One of the {@see PaymentGatewayType} constants.
     */
    public ?string $type;

    /**
     * The type of checkout action required by this payment gateway.
     * One of the {@see CheckoutAction} constants.
     */
    public ?string $paymentAction;

    /**
     * URL of the image to display for this payment gateway.
     */
    public ?string $image;

    /**
     * URL of the image to display for this payment gateway in the checkout page.
     */
    public ?string $checkoutImage;

    /**
     * URL of the icon to display for this payment gateway.
     */
    public ?string $icon;

    /**
     * The name the Payment Component shows the customer for this payment gateway. Use it for your own checkout option of a gateway with no modalities.
     */
    public ?string $checkoutName;

    /**
     * URLs of the images of this payment gateway, to show side by side in your own checkout option. Empty for the credit and the prepaid amount, which are shown by name only.
     *
     * @var null|list<string>
     */
    public ?array $checkoutImages;

    /**
     * Always `true` here.
     */
    public ?bool $isActive;

    /**
     * Merchant-specific configuration for this payment gateway.
     */
    public ?MerchantPaymentGateway $merchantConfiguration;

    /**
     * Never returned here.
     *
     * @var null|list<PaymentGatewayParameter>
     */
    public ?array $parameters;

    /**
     * The modalities left to offer for this Payment, the express ones included. Empty for a gateway without modalities.
     *
     * @var null|list<PaymentGatewayMethod>
     */
    public ?array $methods;

    /**
     * The customer's credit, on `WALLET` only. Missing without a `customerId` and without lines.
     */
    public ?CheckoutWallet $wallet;

    /**
     * The prepaid amount of the customer's Company, on `PREPAID` only. Missing without a `customerId` and without lines.
     */
    public ?CheckoutPrepaid $prepaid;

    protected static function types(): array
    {
        return [
            'merchantConfiguration' => MerchantPaymentGateway::class,
            'parameters' => [PaymentGatewayParameter::class],
            'methods' => [PaymentGatewayMethod::class],
            'wallet' => CheckoutWallet::class,
            'prepaid' => CheckoutPrepaid::class,
        ];
    }
}
