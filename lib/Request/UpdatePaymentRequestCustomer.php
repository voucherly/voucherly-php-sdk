<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\VoucherlyObject;

/**
 * The details of the customer, known once they fill in your checkout.
 * A Customer you named by ID or by reference, or found by a verified contact, stays on the Payment and takes these details, as on creation. Otherwise the Customer is looked for again by `email`, as on creation, and a new one takes the details when nobody has them. A Customer found by an email nobody verified only has its empty fields filled.
 */
class UpdatePaymentRequestCustomer extends VoucherlyObject
{
    public ?string $email;

    public ?string $firstName;

    public ?string $lastName;

    public ?string $phoneNumber;
}
