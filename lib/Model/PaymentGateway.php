<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\CheckoutAction;
use VoucherlyApi\Enum\PaymentGatewayType;
use VoucherlyApi\VoucherlyObject;

/**
 * Detailed information about a payment gateway, including merchant configuration and parameters.
 */
class PaymentGateway extends VoucherlyObject
{
    /**
     * Unique identifier for the payment gateway.
     */
    public ?string $id;

    /**
     * The display name of the payment gateway (e.g., "Visa", "Mastercard", "Edenred").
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
     * The name the Payment Component shows the customer for this payment gateway, such as "Credito personale" for the customer's Voucherly credit or "Quota prepagata" for the prepaid amount of their company. Use it for your own checkout option of a gateway with no modalities, so it reads the same as the component.
     */
    public ?string $checkoutName;

    /**
     * URLs of the images of this payment gateway, to show side by side in your own checkout option. Empty for the customer's own balances, the Voucherly credit and the prepaid amount, which are shown by name only.
     *
     * @var null|list<string>
     */
    public ?array $checkoutImages;

    /**
     * Indicates whether this payment gateway is currently active and available for use.
     */
    public ?bool $isActive;

    /**
     * Merchant-specific configuration for this payment gateway.
     */
    public ?MerchantPaymentGateway $merchantConfiguration;

    /**
     * An array of configuration parameters for this payment gateway.
     *
     * @var null|list<PaymentGatewayParameter>
     */
    public ?array $parameters;

    /**
     * The modalities of this payment gateway that the merchant has switched on, such as cards and express wallets for a card processor. Returned only with `include=Methods`.
     *
     * @var null|list<PaymentGatewayMethod>
     */
    public ?array $methods;

    protected static function types(): array
    {
        return [
            'merchantConfiguration' => MerchantPaymentGateway::class,
            'parameters' => [PaymentGatewayParameter::class],
            'methods' => [PaymentGatewayMethod::class],
        ];
    }
}
