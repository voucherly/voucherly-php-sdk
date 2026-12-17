<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * Who pays and where, as your order has them, and the data of the invoice when the customer asks for one. Every field is optional, so you can send what your checkout holds while the customer is still typing.
 * Only the length of each field and the `country` code are checked when you send them: a tax code half written does not fail the request. Whether the data make an invoice is checked when the Payment needs one, and `invoice.problem` of the Payment says what is missing.
 * A company is invoiced by `company` and `vatNumber`. A private customer by `firstName`, `lastName` and, in Italy, `taxCode`, with an `email` for the copy of the invoice. The invoice also needs the `address`, with `postalCode`, `city` and, in Italy, `province`.
 */
class PaymentBillingDetails extends VoucherlyObject
{
    public ?string $firstName;

    public ?string $lastName;

    public ?string $company;

    public ?string $email;

    public ?string $phoneNumber;

    public ?PaymentAddress $address;

    /**
     * The codice fiscale of the customer, or of the company when it has one apart from the VAT number.
     */
    public ?string $taxCode;

    /**
     * The VAT number of the company. With one, the invoice goes to the company.
     */
    public ?string $vatNumber;

    /**
     * The recipient code of the company at the SdI, which delivers the invoice to it.
     */
    public ?string $sdi;

    /**
     * The certified email the SdI delivers the invoice to, when the company has no `sdi`.
     */
    public ?string $pec;

    protected static function types(): array
    {
        return [
            'address' => PaymentAddress::class,
        ];
    }
}
