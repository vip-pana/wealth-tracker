<?php

declare(strict_types=1);

namespace Tests\Feature\Actions;

use App\Actions\Prices\FetchWalletBalances;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FetchWalletBalancesTest extends TestCase
{
    use RefreshDatabase;

    private const string ADDRESS = 'bc1qexample';

    private int $cryptoId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cryptoId = Category::factory()->create()->id;
    }

    private function fakeBalanceBtc(float $btc): void
    {
        Http::fake(['blockstream.info/*' => Http::response([
            'chain_stats' => ['funded_txo_sum' => (int) round($btc * 100_000_000), 'spent_txo_sum' => 0],
        ])]);
    }

    /** @param  array<string, mixed>  $attributes */
    private function bitcoin(string $date, array $attributes = []): Asset
    {
        return Asset::factory()->create([
            'category_id' => $this->cryptoId,
            'name' => 'Bitcoin',
            'ticker' => 'BTC',
            'wallet_address' => self::ADDRESS,
            'quantity' => 0.1,
            'value' => 0,
            'date' => $date,
            'notes' => 'cold wallet',
            ...$attributes,
        ]);
    }

    public function test_updates_the_current_month_row(): void
    {
        $asset = $this->bitcoin(now()->format('Y-m-01'));
        $this->fakeBalanceBtc(0.25);

        $result = app(FetchWalletBalances::class)->run();

        $this->assertSame(['Bitcoin'], $result->updated);
        $this->assertEqualsWithDelta(0.25, (float) $asset->refresh()->quantity, 1e-9);
        $this->assertSame(1, Asset::count());
    }

    public function test_follows_the_asset_into_a_new_month(): void
    {
        $previous = $this->bitcoin(now()->subMonthNoOverflow()->format('Y-m-01'));
        $this->fakeBalanceBtc(0.3);

        app(FetchWalletBalances::class)->run();

        $current = Asset::whereDate('date', now()->format('Y-m-01'))->sole();
        $this->assertSame('Bitcoin', $current->name);
        $this->assertSame($this->cryptoId, $current->category_id);
        $this->assertSame('BTC', $current->ticker);
        $this->assertSame(self::ADDRESS, $current->wallet_address);
        $this->assertSame('cold wallet', $current->notes);
        $this->assertEqualsWithDelta(0.3, (float) $current->quantity, 1e-9);
        // The past month keeps the quantity it held.
        $this->assertEqualsWithDelta(0.1, (float) $previous->refresh()->quantity, 1e-9);
    }

    public function test_restores_a_deleted_current_month_row_instead_of_duplicating(): void
    {
        $this->bitcoin(now()->subMonthNoOverflow()->format('Y-m-01'));
        $deleted = $this->bitcoin(now()->format('Y-m-01'));
        $deleted->delete();
        $this->fakeBalanceBtc(0.2);

        app(FetchWalletBalances::class)->run();

        $this->assertSame(2, Asset::withTrashed()->count());
        $this->assertFalse($deleted->refresh()->trashed());
    }

    public function test_a_failed_fetch_leaves_rows_untouched(): void
    {
        $previous = $this->bitcoin(now()->subMonthNoOverflow()->format('Y-m-01'));
        Http::fake(['blockstream.info/*' => Http::response('', 500)]);

        $result = app(FetchWalletBalances::class)->run();

        $this->assertSame(['Bitcoin'], $result->failed);
        $this->assertSame(1, Asset::count());
        $this->assertEqualsWithDelta(0.1, (float) $previous->refresh()->quantity, 1e-9);
    }
}
