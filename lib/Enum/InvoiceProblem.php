<?php

namespace VoucherlyApi\Enum;

/**
 * What in the billing details keeps the requested invoice from being issued, or `null` when nothing does. Until it is fixed, the payment page shows the reason and the customer cannot pay.
 */
final class InvoiceProblem
{
    public const NAME_REQUIRED = 'nameRequired';

    public const ADDRESS_REQUIRED = 'addressRequired';

    public const TAX_ID_REQUIRED = 'taxIdRequired';

    public const VAT_NUMBER_INVALID = 'vatNumberInvalid';

    public const TAX_CODE_INVALID = 'taxCodeInvalid';

    public const SDI_INVALID = 'sdiInvalid';

    public const PEC_INVALID = 'pecInvalid';

    public const EMAIL_INVALID = 'emailInvalid';

    public const EMAIL_REQUIRED = 'emailRequired';

    public const NAME_TOO_LONG = 'nameTooLong';

    public const ADDRESS_TOO_LONG = 'addressTooLong';

    public const POSTAL_CODE_INVALID = 'postalCodeInvalid';

    public const PROVINCE_INVALID = 'provinceInvalid';
}
