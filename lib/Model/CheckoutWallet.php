<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * The customer's Voucherly credit, with the names of Customers.CustomerWalletTotals. Its balance is the sum of the parts topped up with meal vouchers, in cash and through a payment.
 */
class CheckoutWallet extends VoucherlyObject
{
    /**
     * In cents, the balance of the credit. Show it in the note of your option.
     */
    public ?int $totalAmount;

    /**
     * In cents, the part topped up with meal vouchers, which pays only food products.
     */
    public ?int $totalVoucherAmount;

    /**
     * In cents, the part topped up in cash.
     */
    public ?int $totalCashAmount;

    /**
     * In cents, the part topped up through a payment, with a card or another digital method.
     */
    public ?int $totalDigitalAmount;

    /**
     * In cents, what the credit pays on this Payment. With a cart of non-food products only, the meal vouchers of the credit pay nothing.
     */
    public ?int $spendableAmount;

    /**
     * The customer can top the credit up, so the option is shown even with an empty balance.
     */
    public ?bool $isTopUpEnabled;
}
