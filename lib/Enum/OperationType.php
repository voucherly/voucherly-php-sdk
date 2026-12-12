<?php

namespace VoucherlyApi\Enum;

/**
 * The kind of operation performed on a Transaction. `AuthorizationExpired` is the payment gateway releasing an authorization nobody captured in time.
 */
final class OperationType
{
    public const CONFIRM = 'Confirm';

    public const REFUND = 'Refund';

    public const CANCEL = 'Cancel';

    public const REVERSE = 'Reverse';

    public const AUTHORIZATION_EXPIRED = 'AuthorizationExpired';
}
