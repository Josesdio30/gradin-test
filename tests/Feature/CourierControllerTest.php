<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Zaki Pratama']);
        Courier::factory()->create(['name' => 'Andi Wijaya']);
        Courier::factory()->create(['name' => 'Budi Santoso']);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'code',
                        'name',
                        'email',
                        'phone',
                        'level',
                        'vehicle_type',
                        'vehicle_plate',
                        'service_area',
                        'status',
                        'registered_at',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 3);

        $names = array_column($response->json('data'), 'name');
        $this->assertSame(['Andi Wijaya', 'Budi Santoso'], $names);
    }

    public function test_index_can_override_default_sort_by_registered_at(): void
    {
        Courier::factory()->create([
            'name' => 'Andi Pertama',
            'registered_at' => '2026-03-10 10:00:00',
        ]);
        Courier::factory()->create([
            'name' => 'Zaki Kedua',
            'registered_at' => '2026-01-05 08:00:00',
        ]);
        Courier::factory()->create([
            'name' => 'Budi Ketiga',
            'registered_at' => '2026-02-15 12:00:00',
        ]);

        $ascResponse = $this->getJson('/api/couriers?sort_by=registered_at&sort_dir=asc');
        $ascResponse->assertOk();
        $this->assertSame(
            ['Zaki Kedua', 'Budi Ketiga', 'Andi Pertama'],
            array_column($ascResponse->json('data'), 'name')
        );

        $descResponse = $this->getJson('/api/couriers?sort=registered_at&sort_dir=desc');
        $descResponse->assertOk();
        $this->assertSame(
            ['Andi Pertama', 'Budi Ketiga', 'Zaki Kedua'],
            array_column($descResponse->json('data'), 'name')
        );
    }

    public function test_index_search_matches_non_adjacent_words_like_budi_agung(): void
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Prasetyo']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_filters_by_comma_separated_levels(): void
    {
        Courier::factory()->create(['name' => 'Level Satu', 'level' => 1]);
        Courier::factory()->create(['name' => 'Level Dua', 'level' => 2]);
        Courier::factory()->create(['name' => 'Level Tiga', 'level' => 3]);
        Courier::factory()->create(['name' => 'Level Empat', 'level' => 4]);
        Courier::factory()->create(['name' => 'Level Lima', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()
            ->assertJsonCount(2, 'data');

        $levels = array_column($response->json('data'), 'level');
        sort($levels);
        $this->assertSame([2, 3], $levels);
    }

    public function test_show_returns_all_courier_data(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-001',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono@example.com',
            'phone' => '081234567890',
            'level' => 3,
            'vehicle_type' => 'motorcycle',
            'vehicle_plate' => 'B 1234 XYZ',
            'service_area' => 'Jakarta Selatan',
            'status' => 'active',
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $courier->id,
                    'code' => 'KUR-001',
                    'name' => 'Budiono Hadi Agung',
                    'email' => 'budiono@example.com',
                    'phone' => '081234567890',
                    'level' => 3,
                    'vehicle_type' => 'motorcycle',
                    'vehicle_plate' => 'B 1234 XYZ',
                    'service_area' => 'Jakarta Selatan',
                    'status' => 'active',
                ],
            ]);
    }

    public function test_show_returns_not_found_for_missing_courier(): void
    {
        $this->getJson('/api/couriers/99999')->assertNotFound();
    }

    public function test_store_validates_input_and_persists_courier_in_database(): void
    {
        $invalidResponse = $this->postJson('/api/couriers', [
            'code' => '',
            'name' => 'A',
            'email' => 'not-an-email',
            'phone' => 'abc',
            'level' => 6,
            'vehicle_type' => 'spaceship',
            'status' => 'unknown',
        ]);

        $invalidResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'name', 'email', 'phone', 'level', 'vehicle_type', 'status']);

        $payload = [
            'code' => 'KUR-100',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budi.agung@example.com',
            'phone' => '081298765432',
            'level' => 4,
            'vehicle_type' => 'van',
            'vehicle_plate' => 'B 4321 ABC',
            'service_area' => 'Bandung',
            'status' => 'active',
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.code', 'KUR-100')
            ->assertJsonPath('data.name', 'Budiono Hadi Agung')
            ->assertJsonPath('data.level', 4);

        $this->assertDatabaseHas('couriers', [
            'code' => 'KUR-100',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budi.agung@example.com',
            'phone' => '081298765432',
            'level' => 4,
            'vehicle_type' => 'van',
            'vehicle_plate' => 'B 4321 ABC',
            'service_area' => 'Bandung',
            'status' => 'active',
        ]);
    }

    public function test_store_rejects_duplicate_unique_fields(): void
    {
        Courier::factory()->create([
            'code' => 'KUR-DUP',
            'email' => 'dup@example.com',
            'phone' => '081111111111',
        ]);

        $response = $this->postJson('/api/couriers', [
            'code' => 'KUR-DUP',
            'name' => 'Kurir Duplikat',
            'email' => 'dup@example.com',
            'phone' => '081111111111',
            'level' => 2,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'email', 'phone']);
    }

    public function test_update_validates_input_and_persists_changes_in_database(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-200',
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'phone' => '081200000001',
            'level' => 1,
        ]);

        $otherCourier = Courier::factory()->create([
            'code' => 'KUR-201',
            'email' => 'other@example.com',
            'phone' => '081200000002',
        ]);

        $invalidResponse = $this->putJson("/api/couriers/{$courier->id}", [
            'code' => $otherCourier->code,
            'email' => $otherCourier->email,
            'phone' => $otherCourier->phone,
            'level' => 0,
        ]);

        $invalidResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'email', 'phone', 'level']);

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'code' => 'KUR-200',
            'name' => 'Nama Baru',
            'email' => 'lama@example.com',
            'phone' => '081200000001',
            'level' => 5,
            'status' => 'inactive',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.level', 5)
            ->assertJsonPath('data.status', 'inactive');

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Nama Baru',
            'level' => 5,
            'status' => 'inactive',
        ]);
    }

    public function test_destroy_deletes_courier_from_database(): void
    {
        $courier = Courier::factory()->create();

        $this->assertDatabaseHas('couriers', ['id' => $courier->id]);

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJson(['message' => 'Courier deleted successfully.']);

        $this->assertDatabaseMissing('couriers', ['id' => $courier->id]);
    }
}
