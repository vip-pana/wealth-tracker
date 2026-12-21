<?php

// SPDX-FileCopyrightText: 2026 Vincenzo Panacciulli
// SPDX-License-Identifier: AGPL-3.0-only

declare(strict_types=1);

namespace App\Actions\Prices;

use App\Actions\Action;
use App\Http\Clients\CoinGeckoClient;
use App\Models\Asset;
use App\Models\AssetPrice;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class FetchCryptoPrices extends Action
{
    private const string CURRENCY = 'EUR';

    private const string BTC_COINGECKO_ID = 'bitcoin';

    public function __construct(
        private readonly CoinGeckoClient $coinGecko,
    ) {}

    /** @param string[] $tickers */
    public function run(array $tickers): PriceRefreshResult
    {
        $this->carryManualHoldingsForward($tickers);

        $coinIds = array_map(fn (string $t) => strtolower($t) === 'btc' ? self::BTC_COINGECKO_ID : strtolower($t), $tickers);

        $data = $this->coinGecko->getPricesInEur($coinIds);

        $updated = [];
        $failed = [];

        foreach ($tickers as $ticker) {
            $coinId = strtolower($ticker) === 'btc' ? self::BTC_COINGECKO_ID : strtolower($ticker);

            if (! isset($data[$coinId]['eur'])) {
                Log::warning('CoinGecko missing price', ['ticker' => $ticker]);
                AssetPrice::recordFailure($ticker, 'Prezzo non disponibile da CoinGecko.');
                $failed[] = $ticker;

                continue;
            }

            AssetPrice::recordSuccess($ticker, $data[$coinId]['eur'], self::CURRENCY);
            $updated[] = $ticker;
        }

        return new PriceRefreshResult($updated, $failed);
    }

    /**
     * Crypto held without a wallet address has no sync to move it into the new
     * month, unlike wallets, bank accounts and Scalable holdings. Its value is
     * quantity times the live price, so carrying the latest quantity forward is
     * enough for the current month to count it.
     *
     * A current-month row that already exists, even soft-deleted, is left alone:
     * deleting it is how the user says the holding is gone.
     *
     * @param  string[]  $tickers
     */
    private function carryManualHoldingsForward(array $tickers): void
    {
        $currentMonth = Carbon::now()->format('Y-m-01');

        $latestByHolding = Asset::query()
            ->whereIn('ticker', $tickers)
            ->whereNull('wallet_address')
            ->orderByDesc('date')
            ->get()
            ->unique(fn (Asset $asset): string => $asset->category_id.'|'.$asset->name);

        foreach ($latestByHolding as $latest) {
            if ($latest->date->format('Y-m-d') >= $currentMonth) {
                continue;
            }

            $asset = Asset::withTrashed()->firstOrNew([
                'name' => $latest->name,
                'category_id' => $latest->category_id,
                'date' => $currentMonth,
            ]);

            if ($asset->exists) {
                continue;
            }

            $asset->fill([
                'ticker' => $latest->ticker,
                'isin' => $latest->isin,
                'quantity' => $latest->quantity,
                'value' => $latest->value,
                'notes' => $latest->notes,
            ])->save();
        }
    }
}
