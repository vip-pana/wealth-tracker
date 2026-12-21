<?php

declare(strict_types=1);

namespace Tests\Feature\Actions;

use App\Actions\Prices\FetchCryptoPrices;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FetchCryptoPricesTest extends TestCase
{
    use RefreshDatabase;

    private int $cryptoId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cryptoId = Category::factory()->create()->id;
        Http::fake(['api.coingecko.com/*' => Http::response(['bitcoin' => ['eur' => 90_000]])]);
    }

    /** @param  array<string, mixed>  $attributes */
    private function bitcoin(string $date, array $attributes = []): Asset
    {
        return Asset::factory()->create([
            'category_id' => $this->cryptoId,
            'name' => 'Bitcoin Wallet',
            'ticker' => 'BTC',
            'wallet_address' => null,
            'quantity' => 0.18839,
            'value' => 12_000,
            'date' => $date,
            'notes' => 'cold wallet',
            ...$attributes,
        ]);
    }

    private function monthsAgo(int $months): string
    {
        return now()->subMonthsNoOverflow($months)->format('Y-m-01');
    }

    public function test_carries_a_holding_without_wallet_into_the_current_month(): void
    {
        $this->bitcoin($this->monthsAgo(3), ['quantity' => 0.1]);
        $this->bitcoin($this->monthsAgo(2));

        app(FetchCryptoPrices::class)->run(['BTC']);

        $current = Asset::whereDate('date', now()->format('Y-m-01'))->sole();
        $this->assertSame('Bitcoin Wallet', $current->name);
        $this->assertSame($this->cryptoId, $current->category_id);
        $this->assertSame('BTC', $current->ticker);
        $this->assertNull($current->wallet_address);
        $this->assertSame('cold wallet', $current->notes);
        $this->assertEqualsWithDelta(0.18839, (float) $current->quantity, 1e-9);
        $this->assertSame(3, Asset::count());
    }

    public function test_leaves_an_existing_current_month_row_alone(): void
    {
        $current = $this->bitcoin(now()->format('Y-m-01'), ['quantity' => 0.5]);
        $this->bitcoin($this->monthsAgo(1));

        app(FetchCryptoPrices::class)->run(['BTC']);

        $this->assertSame(2, Asset::count());
        $this->assertEqualsWithDelta(0.5, (float) $current->refresh()->quantity, 1e-9);
    }

    public function test_does_not_bring_back_a_deleted_current_month_row(): void
    {
        $this->bitcoin($this->monthsAgo(1));
        $this->bitcoin(now()->format('Y-m-01'))->delete();

        app(FetchCryptoPrices::class)->run(['BTC']);

        $this->assertSame(1, Asset::count());
        $this->assertSame(2, Asset::withTrashed()->count());
    }

    public function test_leaves_wallet_backed_holdings_to_the_wallet_sync(): void
    {
        $this->bitcoin($this->monthsAgo(1), ['wallet_address' => 'bc1qexample']);

        app(FetchCryptoPrices::class)->run(['BTC']);

        $this->assertSame(1, Asset::count());
    }

    public function test_ignores_holdings_with_other_tickers(): void
    {
        $this->bitcoin($this->monthsAgo(1), ['name' => 'ACWI', 'ticker' => 'ISAC']);

        app(FetchCryptoPrices::class)->run(['BTC']);

        $this->assertSame(1, Asset::count());
    }
}
