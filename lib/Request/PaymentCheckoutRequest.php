<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\Enum\CompletionMode;
use VoucherlyApi\Enum\ExceedingAmountMode;
use VoucherlyApi\Enum\PaymentMode;
use VoucherlyApi\Model\PaymentBillingDetails;
use VoucherlyApi\Model\PaymentContactDetails;
use VoucherlyApi\VoucherlyObject;

/**
 * Request body for checking out a Payment. It takes the fields of Create a Payment, none of them required, and a missing `mode` is `Payment`.
 */
class PaymentCheckoutRequest extends VoucherlyObject
{
    /**
     * A unique string to reference the Payment. This can be a customer ID, a cart ID, or similar, and can be used to reconcile the Payment with your internal systems.
     */
    public ?string $referenceId;

    /**
     * The date this Payment refers to in your own system, when it differs from the date it is created on.
     */
    public ?\DateTimeInterface $referenceDate;

    /**
     * One of the {@see PaymentMode} constants.
     */
    public ?string $mode;

    /**
     * The ID of the Company of the Customer of this Payment. If empty, the Company associated with the Customer will be used, if one exists.
     * You cannot specify both `company` and `companyId`. A Company that doesn't exist, or of another merchant, answers 404.
     */
    public ?string $companyId;

    public ?CreatePaymentRequestCompany $company;

    /**
     * The ID of an existing Customer of this Payment.
     */
    public ?string $customerId;

    public ?CreatePaymentRequestCustomer $customer;

    /**
     * The email address of the customer associated with this Payment. Send `customer.email` instead.
     *
     * @deprecated
     */
    public ?string $customerEmail;

    /**
     * The first name of the customer associated with this Payment. Send `customer.firstName` instead.
     *
     * @deprecated
     */
    public ?string $customerFirstName;

    /**
     * The last name of the customer associated with this Payment. Send `customer.lastName` instead.
     *
     * @deprecated
     */
    public ?string $customerLastName;

    /**
     * The phone number of the customer associated with this Payment. Send `customer.phoneNumber` instead.
     *
     * @deprecated
     */
    public ?string $customerPhoneNumber;

    /**
     * The ID of the Customer's PaymentMethod to attach to this Payment.
     */
    public ?string $customerPaymentMethodId;

    /**
     * Default PaymentGateway used for the first transaction.
     */
    public ?string $selectedPaymentGatewayId;

    /**
     * The ID of the PaymentGatewayConfiguration to use for this Payment, in the form `pgc_01kg2gestgepdbmsn7hs6bsrwp`. Use it when the same gateway is configured more than once and you need a specific configuration. When omitted, the configuration is resolved in this order: the default configuration of the API key used for the request, then the one of the Store the Payment refers to, then the Merchant default configuration.
     */
    public ?string $paymentGatewayConfigurationId;

    /**
     * @var null|array<string, string>
     */
    public ?array $metadata;

    /**
     * An array of PaymentLine objects representing the line items (products or services) to include in this Payment. Each line must reference a product either by `productId`, by an inline `product` object, or both (in which case the inline `product` overrides the referenced Product configuration).
     *
     * @var null|list<PaymentLineRequest>
     */
    public ?array $lines;

    /**
     * The discounts of this Payment. A discount either states its own `amount`, taken off the subtotal, or carries only a `couponCode` that Voucherly prices. Not allowed with `mode` `Wallet` or `Setup`, nor on a Payment without lines.
     *
     * @var null|list<PaymentDiscountRequest>
     */
    public ?array $discounts;

    /**
     * Lets the customer apply promotion codes, loyalty card coupons and loyalty rewards on the Checkout page. Defaults to `false`.
     */
    public ?bool $allowPromotions;

    /**
     * Seconds the customer has to complete the checkout, after which the Payment is voided.
     */
    public ?int $timeout;

    /**
     * When the Payment counts as paid. Defaults to `Standard`. See Create a Payment.
     * One of the {@see CompletionMode} constants.
     */
    public ?string $completionMode;

    /**
     * The ID of an existing store, in the form `sto_01jkqh8ksaeszr3kme0vcq0hbz`. Use `store` instead to identify it by your own identifiers.
     */
    public ?string $storeId;

    public ?CreatePaymentRequestStore $store;

    /**
     * Transactions to prepare on the Payment, each bound to a specific payment gateway.
     *
     * @var null|list<CreatePaymentRequestTransaction>
     */
    public ?array $transactions;

    /**
     * Enable or disable auto confirm. Ignored here.
     */
    public ?bool $isAutoConfirm;

    /**
     * What to do when the amount to charge is below the minimum a payment gateway accepts. With `HideGateways` such a gateway is left out of the answer. If you don't specify anything the default Merchant configuration will be used.
     * One of the {@see ExceedingAmountMode} constants.
     */
    public ?string $exceedingAmountMode;

    /**
     * The URL to which Voucherly should send customers when payment is complete. Ignored here.
     */
    public ?string $redirectOkUrl;

    /**
     * The URL to which Voucherly should send customers when payment is cancelled or failed. Ignored here.
     */
    public ?string $redirectKoUrl;

    /**
     * The URL of the Server-to-Server (S2S) callback. Ignored here.
     */
    public ?string $callbackUrl;

    /**
     * The language of Voucherly Checkout page.
     */
    public ?string $language;

    /**
     * The country of the purchase. If different from Italy, voucher payment gateways are not offered.
     */
    public ?string $country;

    /**
     * Purchase shipping address, as free text. Send `shippingDetails` instead.
     *
     * @deprecated
     */
    public ?string $shippingAddress;

    /**
     * The billing details of the order. Ignored here.
     */
    public ?PaymentBillingDetails $billingDetails;

    /**
     * The delivery details of the order. Ignored here.
     */
    public ?PaymentContactDetails $shippingDetails;

    protected static function types(): array
    {
        return [
            'referenceDate' => 'date',
            'company' => CreatePaymentRequestCompany::class,
            'customer' => CreatePaymentRequestCustomer::class,
            'metadata' => 'map',
            'lines' => [PaymentLineRequest::class],
            'discounts' => [PaymentDiscountRequest::class],
            'store' => CreatePaymentRequestStore::class,
            'transactions' => [CreatePaymentRequestTransaction::class],
            'billingDetails' => PaymentBillingDetails::class,
            'shippingDetails' => PaymentContactDetails::class,
        ];
    }
}
