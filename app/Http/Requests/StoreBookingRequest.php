<?php

namespace App\Http\Requests;

use App\Models\RestaurantTable;
use App\Services\TableAvailabilityService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxDays = config('booking.max_days_ahead');

        return [
            'booking_date' => ['required', 'date', 'after_or_equal:today', "before_or_equal:+{$maxDays} days"],
            'start_time' => ['required', Rule::in($this->allowedTimes())],
            'guests' => ['required', 'integer', 'between:1,'.config('booking.max_party_size')],
            'table_id' => ['required', 'integer', 'exists:restaurant_tables,id'],
            'comment' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'booking_date' => 'дата',
            'start_time' => 'время',
            'guests' => 'количество гостей',
            'table_id' => 'столик',
            'comment' => 'комментарий',
        ];
    }

    public function messages(): array
    {
        return [
            'booking_date.after_or_equal' => 'Дата бронирования не может быть в прошлом.',
            'booking_date.before_or_equal' => 'Бронирование доступно не более чем на :value дней вперёд.',
            'start_time.in' => 'Выбранное время недоступно для бронирования.',
            'guests.between' => 'Количество гостей должно быть от 1 до :max.',
            'table_id.exists' => 'Выбранного столика не существует.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $start = Carbon::parse($this->booking_date)->setTimeFromTimeString($this->start_time);

            if ($start->isPast()) {
                $validator->errors()->add('start_time', 'Нельзя забронировать столик на прошедшее время.');

                return;
            }

            $table = RestaurantTable::query()->find($this->table_id);

            if (! $table?->is_active) {
                $validator->errors()->add('table_id', 'Этот столик недоступен для бронирования.');

                return;
            }

            if ($table->seats < (int) $this->guests) {
                $validator->errors()->add('guests', "Столик №{$table->number} рассчитан максимум на {$table->seats} гостей.");
            }

            if (! TableAvailabilityService::fromConfig()->isTableFree($table, $start, $this->start_time)) {
                $validator->errors()->add('table_id', 'Этот столик уже занят на выбранное время. Пожалуйста, выберите другой.');
            }
        });
    }

    private function allowedTimes(): array
    {
        $opening = Carbon::createFromFormat('H:i', config('booking.opening_time'));
        $last = Carbon::createFromFormat('H:i', config('booking.last_booking_time'));
        $step = (int) config('booking.time_step_minutes');

        $times = [];

        while ($opening->lte($last)) {
            $times[] = $opening->format('H:i');
            $opening->addMinutes($step);
        }

        return $times;
    }
}
