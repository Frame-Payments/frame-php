<?php

declare(strict_types=1);

namespace Frame\Endpoints;

use Frame\Client;
use Frame\Models\Accounts\Account;
use Frame\Models\Accounts\AccountCreateRequest;
use Frame\Models\Accounts\AccountListResponse;
use Frame\Models\Accounts\AccountUpdateRequest;
use Frame\Models\BankLinks\BankLinkSession;
use Frame\Models\PaymentMethods\PaymentMethodListResponse;

final class Accounts
{
    private const BASE_PATH = '/v1/accounts';

    public function list(int $perPage = 10, int $page = 1): AccountListResponse
    {
        $json = Client::get(self::BASE_PATH, ['per_page' => $perPage, 'page' => $page]);

        return AccountListResponse::fromArray($json);
    }

    public function create(AccountCreateRequest $params): Account
    {
        $json = Client::post(self::BASE_PATH, $params->toArray());

        return Account::fromArray($json);
    }

    public function retrieve(string $id): Account
    {
        $json = Client::get(self::BASE_PATH . "/{$id}");

        return Account::fromArray($json);
    }

    public function update(string $id, AccountUpdateRequest $params): Account
    {
        $json = Client::update(self::BASE_PATH . "/{$id}", $params->toArray());

        return Account::fromArray($json);
    }

    public function disable(string $id): Account
    {
        $json = Client::delete(self::BASE_PATH . "/{$id}");

        return Account::fromArray($json);
    }

    public function search(array $params = []): AccountListResponse
    {
        $json = Client::get(self::BASE_PATH . '/search', $params);

        return AccountListResponse::fromArray($json);
    }

    public function restrict(string $id): Account
    {
        $json = Client::post(self::BASE_PATH . "/{$id}/restrict");

        return Account::fromArray($json);
    }

    public function unrestrict(string $id): Account
    {
        $json = Client::post(self::BASE_PATH . "/{$id}/unrestrict");

        return Account::fromArray($json);
    }

    public function electPayoutMethod(string $id, string $paymentMethodId): Account
    {
        $json = Client::post(self::BASE_PATH . "/{$id}/elect_payout_method", [
            'payment_method_id' => $paymentMethodId,
        ]);

        return Account::fromArray($json);
    }

    public function confirmKycPrefill(string $id): Account
    {
        $json = Client::post(self::BASE_PATH . "/{$id}/kyc_prefill/confirm", []);

        return Account::fromArray($json);
    }

    /**
     * Creates a bank-link session for the Quiltt Connector.
     * Pass `$bankLink` to reconnect an existing bank link.
     */
    public function createBankLinkSession(string $id, ?string $bankLink = null): BankLinkSession
    {
        $query = [];
        if ($bankLink !== null) {
            $query['bank_link'] = $bankLink;
        }

        $json = Client::get(self::BASE_PATH . "/{$id}/bank_link_session", $query);

        return BankLinkSession::fromArray($json);
    }

    /**
     * @deprecated Prefer {@see createBankLinkSession()}. Removed at v2.
     */
    public function getPlaidLinkToken(string $id): array
    {
        return Client::get(self::BASE_PATH . "/{$id}/plaid_link_token");
    }

    public function getPaymentMethods(string $id, int $perPage = 10, int $page = 1): PaymentMethodListResponse
    {
        $json = Client::get(self::BASE_PATH . "/{$id}/payment_methods", ['per_page' => $perPage, 'page' => $page]);

        return PaymentMethodListResponse::fromArray($json);
    }

    public function getGeoCompliance(string $id): array
    {
        return Client::get(self::BASE_PATH . "/{$id}/geo_compliance");
    }

    /**
     * @deprecated Use {@see getGeoCompliance()} (canonical). Removed at v2.
     */
    public function geoCompliance(string $id): array
    {
        return $this->getGeoCompliance($id);
    }
}
