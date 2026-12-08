<?php

declare(strict_types=1);

namespace Frame\Models\BankLinks;

final class BankLinkSession implements \JsonSerializable
{
    public function __construct(
        public readonly string $sessionToken,
        public readonly string $connectorId,
        public readonly int $expiresAt,
        public readonly ?string $connectionId,
    ) {
    }

    public static function fromArray(array $p): self
    {
        return new self(
            sessionToken: $p['session_token'],
            connectorId: $p['connector_id'],
            expiresAt: (int)$p['expires_at'],
            connectionId: $p['connection_id'] ?? null,
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'session_token' => $this->sessionToken,
            'connector_id' => $this->connectorId,
            'expires_at' => $this->expiresAt,
            'connection_id' => $this->connectionId,
        ];
    }
}
