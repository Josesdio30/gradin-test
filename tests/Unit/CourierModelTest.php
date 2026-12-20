<?php

namespace Tests\Unit;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CourierModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_courier_sets_registered_at_automatically_when_omitted(): void
    {
        $courier = Courier::factory()->create(['registered_at' => null]);

        $this->assertInstanceOf(Carbon::class, $courier->registered_at);
        $this->assertIsInt($courier->level);
    }

    public function test_search_scope_matches_multiple_tokens_case_insensitively(): void
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);

        $results = Courier::query()->search('BUDI agung')->pluck('name')->all();

        $this->assertSame(['Budiono Hadi Agung'], $results);
    }

    public function test_filter_by_levels_scope_handles_valid_and_invalid_inputs(): void
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);

        $filtered = Courier::query()->filterByLevels('2, 3, 99, abc')->pluck('level')->all();
        sort($filtered);

        $this->assertSame([2, 3], $filtered);
        $this->assertCount(3, Courier::query()->filterByLevels(null)->get());
    }
}
