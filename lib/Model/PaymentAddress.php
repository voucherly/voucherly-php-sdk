<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * A postal address.
 */
class PaymentAddress extends VoucherlyObject
{
    /**
     * The street and the street number.
     */
    public ?string $line1;

    /**
     * Apartment, floor, building or any other detail of the address.
     */
    public ?string $line2;

    public ?string $postalCode;

    public ?string $city;

    /**
     * The code of the subdivision without the country prefix, such as `MI` for Milano.
     */
    public ?string $province;

    /**
     * The ISO 3166-1 alpha-2 code of the country, such as `IT`.
     */
    public ?string $country;
}
