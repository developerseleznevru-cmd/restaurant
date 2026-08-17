<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(): View
    {
        return view('admin.tables.index', [
            'tables' => RestaurantTable::query()
                ->withCount('bookings')
                ->orderBy('number')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tables.create', [
            'locations' => ['Основной зал', 'Терраса', 'VIP-кабинет'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        RestaurantTable::query()->create($data);

        return redirect()->route('admin.tables.index')->with('status', 'Столик добавлен.');
    }

    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.edit', [
            'table' => $table,
            'locations' => ['Основной зал', 'Терраса', 'VIP-кабинет'],
        ]);
    }

    public function update(Request $request, RestaurantTable $table): RedirectResponse
    {
        $data = $request->validate($this->rules($table->id), $this->messages(), $this->attributes());

        $table->update($data);

        return redirect()->route('admin.tables.index')->with('status', 'Столик обновлён.');
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('status', 'Столик удалён.');
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'number' => ['required', 'integer', 'min:1', 'max:9999', 'unique:restaurant_tables,number'.($ignoreId ? ",{$ignoreId}" : '')],
            'seats' => ['required', 'integer', 'min:1', 'max:30'],
            'location' => ['required', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'number.unique' => 'Столик с таким номером уже существует.',
            'number.min' => 'Номер столика должен быть положительным числом.',
            'seats.between' => 'Количество мест должно быть от 1 до 30.',
        ];
    }

    private function attributes(): array
    {
        return [
            'number' => 'номер столика',
            'seats' => 'количество мест',
            'location' => 'расположение',
            'is_active' => 'активность',
        ];
    }
}
