<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * Who and where, as your order has them. Every field is optional, so you can send what your checkout holds while the customer is still typing.
 * Only the length of each field and the `country` code are checked: an email or a postal code half written does not fail the request. A blank field counts as missing, and an object with nothing in it counts as no object.
 */
class PaymentContactDetails extends VoucherlyObject
{
    public ?string $firstName;

    public ?string $lastName;

    public ?string $company;

    public ?string $email;

    public ?string $phoneNumber;

    public ?PaymentAddress $address;

    protected static function types(): array
    {
        return [
            'address' => PaymentAddress::class,
        ];
    }
}
