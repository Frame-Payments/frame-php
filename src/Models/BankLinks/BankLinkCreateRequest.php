<?php

declare(strict_types=1);

namespace Frame\Models\BankLinks;

final class BankLinkCreateRequest implements \JsonSerializable
{
    public function __construct(
        public readonly string $account,
        public readonly string $connectionId,
    ) {
    }

    public function toArray(): array
    {
        return [
            'account' => $this->account,
            'connection_id' => $this->connectionId,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
