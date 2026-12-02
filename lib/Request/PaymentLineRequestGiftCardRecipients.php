<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\VoucherlyObject;

class PaymentLineRequestGiftCardRecipients extends VoucherlyObject
{
    /**
     * The recipient's name, printed on the voucher. At most 100 characters.
     */
    public ?string $name;

    /**
     * Where the voucher is sent. Without it the voucher goes only to the customer.
     */
    public ?string $email;

    /**
     * A message for this recipient, printed on their voucher instead of the dedication of the line. At most 300 characters.
     */
    public ?string $dedication;

    /**
     * When the recipient's email leaves, rounded up to the next quarter of an hour. With an offset or `Z` it is that instant; without one, such as `2026-12-24T09:30:00`, it is the merchant's local time. From today to 365 days ahead, and not after a fixed expiry of the voucher. Without it the email leaves when the payment is confirmed; without an email it is ignored.
     */
    public ?string $sendAt;

    /**
     * The day the recipient's email leaves, at 9:00 of the merchant's local time. Use `sendAt`, which also takes the time; `sendAt` wins when both are given.
     *
     * @deprecated
     */
    public ?\DateTimeInterface $sendOn;

    protected static function types(): array
    {
        return [
            'sendOn' => 'date',
        ];
    }
}
