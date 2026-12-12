<?php

namespace VoucherlyApi\Request;

use VoucherlyApi\VoucherlyObject;

/**
 * Request body for creating a Company, or for updating the one with the same `referenceId`.
 */
class CreateCompanyRequest extends VoucherlyObject
{
    /**
     * A unique 6-character code that can be used to join or reference this Company. Another Company with the same code answers 409. Without it a new Company gets a generated code, and an existing one keeps its own.
     */
    public string $joinCode;

    /**
     * Company name. It renames the Company with the same `referenceId` when it differs.
     * Required.
     */
    public string $name;

    /**
     * The ID of the Company in your own system. When a Company already has it, that Company is updated instead of creating another one.
     */
    public ?string $referenceId;

    /**
     * The fields of the Company, with the limits of the Customer. On the Company with the same `referenceId` it is the whole set, and a key left out is removed. Two keys that differ only in case are one key, and answer 400.
     *
     * @var null|array<string, string>
     */
    public ?array $metadata;

    protected static function types(): array
    {
        return [
            'metadata' => 'map',
        ];
    }
}
