<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\VoucherlyObject;

/**
 * Response object containing a list of available PaymentGateways.
 */
class PaymentGatewayList extends VoucherlyObject
{
    /**
     * The ID of the PaymentGatewayConfiguration the list comes from, in the form `pgc_01kg2gestgepdbmsn7hs6bsrwp`, resolved as on Payment creation. Pass it as `paymentGatewayConfigurationId` when creating the Payment to keep it on these PaymentGateways even if the Merchant changes the configuration of the Store in between.
     */
    public ?string $paymentGatewayConfigurationId;

    /**
     * The ID of the Store the configuration was resolved for, found by `storeId`, `storeExternalId1` or `storeExternalId2`. `null` when none of them was given, or when no Store has that `storeExternalId1` or `storeExternalId2` and Payment creation would make a new one.
     */
    public ?string $storeId;

    /**
     * An array of PaymentGateway objects representing all available PaymentGateways.
     *
     * @var null|list<PaymentGateway>
     */
    public ?array $items;

    protected static function types(): array
    {
        return [
            'items' => [PaymentGateway::class],
        ];
    }
}
