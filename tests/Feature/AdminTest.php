<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_regular_user_cannot_access_admin_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.tables.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.bookings.index'))->assertForbidden();
    }

    public function test_admin_dashboard_shows_todays_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create();

        Booking::factory()->for($table, 'table')->create([
            'booking_date' => now()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
            'guests' => 2,
            'status' => BookingStatus::Confirmed,
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Гостей сегодня');
    }

    public function test_admin_can_change_booking_status(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.bookings.status', $booking), ['status' => BookingStatus::Confirmed->value])
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => BookingStatus::Confirmed->value,
        ]);
    }

    public function test_admin_cannot_confirm_booking_with_conflicting_table(): void
    {
        $admin = User::factory()->admin()->create();
        $table = RestaurantTable::factory()->create();

        $existing = Booking::factory()->for($table, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
            'status' => BookingStatus::Confirmed,
        ]);

        $conflicting = Booking::factory()->for($table, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '19:00',
            'end_time' => '21:00',
            'status' => BookingStatus::New,
        ]);

        $response = $this->actingAs($admin)->from(route('admin.bookings.index'))
            ->post(route('admin.bookings.status', $conflicting), ['status' => BookingStatus::Confirmed->value]);

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('bookings', [
            'id' => $conflicting->id,
            'status' => BookingStatus::New->value,
        ]);
        $this->assertNotNull($existing);
    }

    public function test_admin_can_create_update_and_delete_table(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.tables.store'), [
            'number' => 42,
            'seats' => 6,
            'location' => 'Терраса',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('restaurant_tables', ['number' => 42]);

        $table = RestaurantTable::query()->where('number', 42)->first();

        $this->actingAs($admin)->put(route('admin.tables.update', $table), [
            'number' => 43,
            'seats' => 8,
            'location' => 'VIP-кабинет',
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('restaurant_tables', ['number' => 43]);

        $this->actingAs($admin)->delete(route('admin.tables.destroy', $table))->assertRedirect();

        $this->assertDatabaseMissing('restaurant_tables', ['id' => $table->id]);
    }

    public function test_admin_can_delete_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create();

        $this->actingAs($admin)->delete(route('admin.bookings.destroy', $booking))->assertRedirect();

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}
