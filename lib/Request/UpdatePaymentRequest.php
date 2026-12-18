<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\Model\PaymentBillingDetails;
use VoucherlyApi\Model\PaymentContactDetails;
use VoucherlyApi\VoucherlyObject;

/**
 * Request body for updating a Payment. Every field is optional, and a field left out stays as it is.
 */
class UpdatePaymentRequest extends VoucherlyObject
{
    /**
     * The whole new cart. It replaces every line of the Payment, together with the discounts you declared on it, and the Payment is priced again as on creation. A Payment created without lines takes none.
     *
     * @var null|list<PaymentLineRequest>
     */
    public ?array $lines;

    /**
     * The discounts of the new cart, sent together with `lines`. Leaving them out with new `lines` removes the ones you declared before. A coupon code can't be sent here.
     *
     * @var null|list<PaymentDiscountRequest>
     */
    public ?array $discounts;

    /**
     * The new reference of the Payment, unique among your Payments. An empty string takes the reference away.
     */
    public ?string $referenceId;

    /**
     * Merged key by key into the metadata of the Payment. A key you send takes its value, an empty value removes the key, and the keys you don't send stay. The Payment holds up to 10 keys once merged.
     *
     * @var null|array<string, string>
     */
    public ?array $metadata;

    public ?UpdatePaymentRequestCustomer $customer;

    /**
     * The ID of an existing store to move the Payment to, in the form `sto_01jkqh8ksaeszr3kme0vcq0hbz`. Use `store` instead to identify it by your own identifiers, never both. `null` takes the store away.
     */
    public ?string $storeId;

    public ?CreatePaymentRequestStore $store;

    /**
     * The billing details of the order. They replace the ones of the Payment whole, and `null` takes them away. With the invoice on request, a `taxCode` or a `vatNumber` asks for the invoice instead of the scontrino, and leaving both out goes back to the scontrino. Billing details that ask for the invoice must make one, as on creation, or the update fails with `VALIDATION_ERROR` on the field to fix. The customer may have corrected them on the payment page or in the receipt and invoice element of Voucherly.js, so read `billingDetails` of the Payment first and send those, or the customer's corrections are lost.
     */
    public ?PaymentBillingDetails $billingDetails;

    /**
     * The delivery details of the order. They replace the ones of the Payment whole, and `null` takes them away.
     */
    public ?PaymentContactDetails $shippingDetails;

    protected static function types(): array
    {
        return [
            'lines' => [PaymentLineRequest::class],
            'discounts' => [PaymentDiscountRequest::class],
            'metadata' => 'map',
            'customer' => UpdatePaymentRequestCustomer::class,
            'store' => CreatePaymentRequestStore::class,
            'billingDetails' => PaymentBillingDetails::class,
            'shippingDetails' => PaymentContactDetails::class,
        ];
    }
}
