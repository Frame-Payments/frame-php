<?php

declare(strict_types=1);

namespace Frame\Endpoints;

use Frame\Client;
use Frame\Models\BankLinks\BankLink;
use Frame\Models\BankLinks\BankLinkCreateRequest;

final class BankLinks
{
    private const BASE_PATH = '/v1/bank_links';

    public function create(BankLinkCreateRequest $params): BankLink
    {
        $json = Client::post(self::BASE_PATH, $params->toArray());

        return BankLink::fromArray($json);
    }

    public function retrieve(string $id): BankLink
    {
        $json = Client::get(self::BASE_PATH . "/{$id}");

        return BankLink::fromArray($json);
    }
}
