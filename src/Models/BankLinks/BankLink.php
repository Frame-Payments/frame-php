<?php

declare(strict_types=1);

namespace Frame\Models\BankLinks;

final class BankLink implements \JsonSerializable
{
    public function __construct(
        public readonly string $id,
        public readonly string $object,
        public readonly string $accountId,
        public readonly ?string $paymentMethodId,
        public readonly string $status,
        public readonly ?string $institutionName,
        public readonly ?string $lastFour,
        public readonly int $created,
        public readonly int $updated,
        public readonly bool $livemode,
    ) {
    }

    public static function fromArray(array $p): self
    {
        return new self(
            id: $p['id'],
            object: $p['object'],
            accountId: $p['account_id'],
            paymentMethodId: $p['payment_method_id'] ?? null,
            status: $p['status'],
            institutionName: $p['institution_name'] ?? null,
            lastFour: $p['last_four'] ?? null,
            created: (int)$p['created'],
            updated: (int)$p['updated'],
            livemode: (bool)$p['livemode'],
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'object' => $this->object,
            'account_id' => $this->accountId,
            'payment_method_id' => $this->paymentMethodId,
            'status' => $this->status,
            'institution_name' => $this->institutionName,
            'last_four' => $this->lastFour,
            'created' => $this->created,
            'updated' => $this->updated,
            'livemode' => $this->livemode,
        ];
    }
}
