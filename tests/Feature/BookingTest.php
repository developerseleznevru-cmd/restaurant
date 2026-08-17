<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private RestaurantTable $table;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->table = RestaurantTable::factory()->create(['seats' => 4, 'is_active' => true]);
    }

    public function test_guest_is_redirected_to_login_when_booking(): void
    {
        $this->get('/bookings/create')->assertRedirect('/login');
    }

    public function test_user_can_create_booking(): void
    {
        $response = $this->actingAs($this->user)->post('/bookings', $this->validData());

        $response->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'user_id' => $this->user->id,
            'table_id' => $this->table->id,
            'guests' => 3,
            'status' => BookingStatus::New->value,
        ]);
    }

    public function test_double_booking_of_same_table_is_rejected(): void
    {
        $this->actingAs($this->user)->post('/bookings', $this->validData())->assertRedirect();

        $response = $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData());

        $response->assertSessionHasErrors('table_id');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_overlapping_booking_within_duration_is_rejected(): void
    {
        $this->actingAs($this->user)->post('/bookings', $this->validData(time: '18:00'))->assertRedirect();

        $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData(time: '19:30'))
            ->assertSessionHasErrors('table_id');

        $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData(time: '20:00'))
            ->assertSessionDoesntHaveErrors('table_id');
    }

    public function test_cancelled_booking_frees_the_table(): void
    {
        $booking = Booking::factory()->for($this->user)->for($this->table, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
            'status' => BookingStatus::Cancelled,
        ]);

        $response = $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData(time: '18:00'));

        $response->assertSessionDoesntHaveErrors('table_id');

        $this->assertDatabaseCount('bookings', 2);
        $this->assertNotNull($booking);
    }

    public function test_booking_in_the_past_is_rejected(): void
    {
        $response = $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData(
            date: now()->subDay()->toDateString(),
        ));

        $response->assertSessionHasErrors('booking_date');
    }

    public function test_inactive_table_cannot_be_booked(): void
    {
        $this->table->update(['is_active' => false]);

        $response = $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData());

        $response->assertSessionHasErrors('table_id');
    }

    public function test_table_with_fewer_seats_than_guests_is_rejected(): void
    {
        $response = $this->actingAs($this->user)->from('/bookings/create')->post('/bookings', $this->validData(guests: 6));

        $response->assertSessionHasErrors('guests');
    }

    public function test_select_page_shows_only_free_tables(): void
    {
        $busy = $this->table;
        $free = RestaurantTable::factory()->create(['seats' => 4, 'is_active' => true]);

        Booking::factory()->for($this->user)->for($busy, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
            'status' => BookingStatus::Confirmed,
        ]);

        $response = $this->actingAs($this->user)->get(route('bookings.select', [
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'guests' => 2,
        ]));

        $response->assertOk();
        $response->assertSee('Стол №'.$free->number);
        $response->assertDontSee('Стол №'.$busy->number);
    }

    public function test_user_can_cancel_own_upcoming_booking(): void
    {
        $booking = Booking::factory()->for($this->user)->for($this->table, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
            'status' => BookingStatus::New,
        ]);

        $this->actingAs($this->user)->delete(route('bookings.cancel', $booking))->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => BookingStatus::Cancelled->value,
        ]);
    }

    public function test_user_cannot_view_or_cancel_other_users_booking(): void
    {
        $other = User::factory()->create();

        $booking = Booking::factory()->for($other)->for($this->table, 'table')->create([
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '18:00',
            'end_time' => '20:00',
        ]);

        $this->actingAs($this->user)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($this->user)->delete(route('bookings.cancel', $booking))->assertForbidden();
    }

    private function validData(?string $date = null, string $time = '18:00', int $guests = 3): array
    {
        return [
            'booking_date' => $date ?? now()->addDay()->toDateString(),
            'start_time' => $time,
            'guests' => $guests,
            'table_id' => $this->table->id,
            'comment' => '',
        ];
    }
}
