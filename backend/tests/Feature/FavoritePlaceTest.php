<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritePlaceTest extends TestCase
{
    use RefreshDatabase;

    // Helper untuk membuat data tempat milik pengguna
    private function createPlace(User $user, string $name)
    {
        return $user->places()->create([
            'name' => $name,
            'category' => 'Wisata',
            'visit_date' => '2026-11-20',
        ]);
    }

    // AC-01: Pengguna dapat menandai tempat sebagai favorit
    public function test_user_can_mark_own_place_as_favorite(): void
    {
        $user = User::factory()->create();
        $place = $this->createPlace($user, 'Pantai Parangtritis');

        $response = $this->actingAs($user, 'sanctum')
            ->patchJson("/api/places/{$place->id}/favorite");

        $response->assertStatus(200)
            ->assertJsonPath('data.is_favorite', true);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'is_favorite' => true,
        ]);

        $this->assertNotNull($place->fresh()->favorited_at);
    }

    // AC-02: Klik kedua membatalkan status favorit
    public function test_user_can_toggle_favorite_off(): void
    {
        $user = User::factory()->create();
        $place = $this->createPlace($user, 'Malioboro');

        $this->actingAs($user, 'sanctum')
            ->patchJson("/api/places/{$place->id}/favorite")
            ->assertStatus(200)
            ->assertJsonPath('data.is_favorite', true);

        $this->patchJson("/api/places/{$place->id}/favorite")
            ->assertStatus(200)
            ->assertJsonPath('data.is_favorite', false);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'is_favorite' => false,
            'favorited_at' => null,
        ]);
    }

    // AC-03: Favorit terbaru muncul sebelum favorit lama dan nonfavorit
    public function test_places_are_ordered_by_favorite_priority(): void
    {
        $user = User::factory()->create();

        $nonFavoriteOld = $this->createPlace($user, 'Tempat Biasa Lama');
        $nonFavoriteNew = $this->createPlace($user, 'Tempat Biasa Baru');

        $favoriteOld = $this->createPlace($user, 'Favorit Lama');
        $favoriteTieFirst = $this->createPlace($user, 'Favorit A');
        $favoriteTieSecond = $this->createPlace($user, 'Favorit B');

        // Atur tanggal pembuatan nonfavorit
        $nonFavoriteOld->forceFill([
            'created_at' => now()->subDays(5),
        ])->save();

        $nonFavoriteNew->forceFill([
            'created_at' => now()->subDay(),
        ])->save();

        // Favorit yang ditandai lebih dahulu
        $favoriteOld->forceFill([
            'is_favorite' => true,
            'favorited_at' => now()->subHours(3),
        ])->save();

        // Dua favorit dengan waktu sama: ID terbesar harus didahulukan
        $sameTime = now()->subHour()->startOfSecond();

        $favoriteTieFirst->forceFill([
            'is_favorite' => true,
            'favorited_at' => $sameTime,
        ])->save();

        $favoriteTieSecond->forceFill([
            'is_favorite' => true,
            'favorited_at' => $sameTime,
        ])->save();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/places');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.id', $favoriteTieSecond->id)
            ->assertJsonPath('data.1.id', $favoriteTieFirst->id)
            ->assertJsonPath('data.2.id', $favoriteOld->id)
            ->assertJsonPath('data.3.id', $nonFavoriteNew->id)
            ->assertJsonPath('data.4.id', $nonFavoriteOld->id);
    }

    // AC-04: Pengguna tidak boleh mengubah favorit milik orang lain
    public function test_user_cannot_favorite_another_users_place(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $place = $this->createPlace($owner, 'Tempat Milik Orang Lain');

        $this->actingAs($otherUser, 'sanctum')
            ->patchJson("/api/places/{$place->id}/favorite")
            ->assertStatus(404);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'is_favorite' => false,
            'favorited_at' => null,
        ]);
    }

    // AC-05: Pengguna tanpa login tidak dapat mengubah favorit
    public function test_guest_cannot_toggle_favorite(): void
    {
        $owner = User::factory()->create();
        $place = $this->createPlace($owner, 'Taman Sari');

        $this->patchJson("/api/places/{$place->id}/favorite")
            ->assertStatus(401);

        $this->assertDatabaseHas('places', [
            'id' => $place->id,
            'is_favorite' => false,
            'favorited_at' => null,
        ]);
    }
}
