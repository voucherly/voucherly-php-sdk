<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\PaymentGatewayType;
use VoucherlyApi\VoucherlyObject;

/**
 * A modality of a payment gateway. Its `code`, after the gateway `id` and a colon (`STRIPE:cards`), offers it alone in `paymentGateways.allowed` of the Payment Component.
 */
class PaymentGatewayMethod extends VoucherlyObject
{
    /**
     * Identifier of the modality within its payment gateway.
     */
    public ?string $code;

    /**
     * The display name of the modality.
     */
    public ?string $name;

    /**
     * The type of the modality, which can differ from the type of its gateway, as the meal vouchers of a digital wallet do.
     * One of the {@see PaymentGatewayType} constants.
     */
    public ?string $type;

    /**
     * The name the Payment Component shows the customer for this modality, such as "Carta di credito o debito" for cards or the name of the merchant's account. Use it for your own checkout option, so it reads the same as the component.
     */
    public ?string $checkoutName;

    /**
     * URLs of the images of this modality, to show side by side in your own checkout option. One for most modalities, such as the Apple Pay or Google Pay mark; both marks for the express button of a payment provider, which opens Apple Pay or Google Pay; empty for a modality with no image.
     *
     * @var null|list<string>
     */
    public ?array $checkoutImages;

    /**
     * True when the modality is paid from a button of its own, which opens its sheet or popup on the customer's click, such as Google Pay and Apple Pay. Mount it with `Voucherly.initExpress` in place of your own pay button. False when it is paid through the Payment Component, such as cards and meal vouchers.
     */
    public ?bool $isExpress;
}
