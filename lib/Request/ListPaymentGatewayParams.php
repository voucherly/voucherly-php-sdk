<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\Enum\PaymentGatewayInclude;

final class ListPaymentGatewayParams extends RequestParams
{
    /**
     * The ID of an active Store of yours, in the form `sto_01jkqh8ksaeszr3kme0vcq0hbz`. Pass the same `storeId` you will send when creating the Payment: the list then shows the PaymentGateways of the configuration that Payment will use. The configuration is resolved as on Payment creation: `paymentGatewayConfigurationId` when given, then the default configuration of the API key used for the request, then the configuration of the Store, then the Merchant default configuration.
     */
    public ?string $storeId;

    /**
     * The `store.externalId1` you will send when creating the Payment, for when you identify the Store by your own identifier and do not know its `storeId`. The Store is looked up as on Payment creation, among your Stores only: by `storeExternalId1` first, then by `storeExternalId2` when `storeExternalId1` is missing or matches no Store. When none matches, nothing is created: the list shows the PaymentGateways a Payment would get with the new Store that its creation makes, which has no configuration of its own, so the default configuration of the API key or the Merchant default configuration applies. When `storeId` is also given, `storeId` wins, as on Payment creation.
     */
    public ?string $storeExternalId1;

    /**
     * The `store.externalId2` you will send when creating the Payment. It is looked up as on Payment creation, when `storeExternalId1` is missing or matches no Store.
     */
    public ?string $storeExternalId2;

    /**
     * Returns the PaymentGateways of one specific configuration of yours, in the form `pgc_01kg2gestgepdbmsn7hs6bsrwp`. It must be active, and it wins over the default configuration of the API key and over the one of the Store. When omitted, the configuration is resolved as on Payment creation: the default configuration of the API key used for the request, then the one of the Store given by `storeId`, `storeExternalId1` or `storeExternalId2`, then the Merchant default configuration.
     */
    public ?string $paymentGatewayConfigurationId;

    /**
     * Specifies whether to return all payment gateways or only those that are enabled. If true, returns all payment gateways regardless of their enabled status. If false or omitted, returns only enabled payment gateways.
     */
    public ?bool $all;

    /**
     * An array of nested objects to include in the response.
     * Each item is one of the {@see PaymentGatewayInclude} constants.
     *
     * @var null|list<string>
     */
    public ?array $include;
}
