<?php

// SPDX-FileCopyrightText: 2026 Vincenzo Panacciulli
// SPDX-License-Identifier: AGPL-3.0-only

declare(strict_types=1);

namespace App\Actions\Prices;

use App\Actions\Action;
use App\Http\Clients\BlockstreamClient;
use App\Models\Asset;
use Illuminate\Support\Carbon;

class FetchWalletBalances extends Action
{
    public function __construct(
        private readonly BlockstreamClient $blockstream,
    ) {}

    public function run(): PriceRefreshResult
    {
        $updated = [];
        $failed = [];

        foreach ($this->latestAssetsByWallet() as $address => $latest) {
            $btc = $this->blockstream->getBalanceBtc($address);

            if ($btc === null) {
                $failed[] = $latest->name;

                continue;
            }

            // Only the current-month row takes the live balance: past months keep
            // the quantity they held, so their history is not rewritten.
            $asset = $this->currentMonthAsset($latest);
            $asset->quantity = $btc;
            $asset->save();
            $updated[] = $asset->name;
        }

        return new PriceRefreshResult($updated, $failed);
    }

    /**
     * The most recent asset row per wallet address — the identity the balance
     * binds to, the same way the Scalable sync resolves a holding by its ISIN.
     *
     * @return array<string, Asset>
     */
    private function latestAssetsByWallet(): array
    {
        $byWallet = [];

        $assets = Asset::query()
            ->whereNotNull('wallet_address')
            ->orderByDesc('date')
            ->get();

        foreach ($assets as $asset) {
            $address = (string) $asset->wallet_address;

            $byWallet[$address] ??= $asset;
        }

        return $byWallet;
    }

    /**
     * Resolve (creating if needed) the current-month row of $latest's asset, so
     * the wallet follows the asset across months like bank and broker syncs do.
     * A deleted current-month row is restored in place rather than duplicated.
     */
    private function currentMonthAsset(Asset $latest): Asset
    {
        $asset = Asset::withTrashed()->firstOrNew([
            'name' => $latest->name,
            'category_id' => $latest->category_id,
            'date' => Carbon::now()->format('Y-m-01'),
        ]);

        if (! $asset->exists) {
            $asset->fill([
                'ticker' => $latest->ticker,
                'isin' => $latest->isin,
                'value' => $latest->value,
                'notes' => $latest->notes,
            ]);
        }

        $asset->wallet_address = $latest->wallet_address;
        $asset->deleted_at = null;

        return $asset;
    }
}
