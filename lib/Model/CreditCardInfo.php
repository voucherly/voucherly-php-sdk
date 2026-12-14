<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * If this is a card PaymentMethod, this contains the user’s card details.
 */
class CreditCardInfo extends VoucherlyObject
{
    /**
     * Card brand.
     */
    public ?string $brand;

    /**
     * Card masked PAN.
     */
    public ?string $pan;

    /**
     * The card's expiration date, typically in MM/YY format. Empty when the payment gateway did not report it.
     */
    public ?string $expiration;

    /**
     * Two-digit number representing the card’s expiration month. Null when the payment gateway did not report the expiration.
     */
    public ?int $expirationMonth;

    /**
     * Four-digit number representing the card’s expiration year. Null when the payment gateway did not report the expiration.
     */
    public ?int $expirationYear;

    /**
     * The card product type (e.g., "Visa Classic", "Mastercard Gold"). Null when the payment gateway does not provide it.
     */
    public ?string $product;

    /**
     * The identifier the payment gateway gives to the card number, the same on every payment made with that card. It is unique only within the gateway that issued it, so compare two fingerprints only when the payment methods share the gateway. Null when the gateway does not provide one.
     */
    public ?string $fingerprint;
}
