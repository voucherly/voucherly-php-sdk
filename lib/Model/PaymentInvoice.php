<?php

namespace VoucherlyApi\Model;

use VoucherlyApi\Enum\InvoiceMissingData;
use VoucherlyApi\VoucherlyObject;

/**
 * The invoice of the Payment. Whether to offer one at your checkout is `invoice` of `POST /v1/payments/checkout`, read before the Payment exists.
 */
class PaymentInvoice extends VoucherlyObject
{
    /**
     * Whether the Payment asks for an invoice, or already has one.
     */
    public ?bool $requested;

    /**
     * The billing data the invoice still lacks, when it is requested or the Merchant asks one for every Payment (`required` in `POST /v1/payments/checkout`), in this order: `name` is `company` or `firstName` and `lastName`, `taxId` is `taxCode` or `vatNumber`, `address` is the whole `address`, `email` is needed when there is no `vatNumber`. Empty when nothing is missing.
     * Creation and update refuse billing details that ask for the invoice and could not make one, so this lists data not sent yet, such as on a Payment created before the customer wrote them; `sdi` and `pec` appear only on Payments written before the Merchant offered the invoice.
     * While the list is not empty no transaction starts on the Payment: a request for one fails with `INVOICE_DATA_REQUIRED` and the same list in `missing`. Update the Payment with the data, or let the customer write them on the payment page or in the receipt and invoice element of Voucherly.js.
     * Each item is one of the {@see InvoiceMissingData} constants.
     *
     * @var null|list<string>
     */
    public ?array $missing;
}
