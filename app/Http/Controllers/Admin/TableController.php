<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
        }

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

        if ($request->boolean('remove_image')) {
            $this->deleteImage($table);
            $data['image'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteImage($table);
            $data['image'] = $this->storeImage($request);
        }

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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'number.unique' => 'Столик с таким номером уже существует.',
            'number.min' => 'Номер столика должен быть положительным числом.',
            'seats.between' => 'Количество мест должно быть от 1 до 30.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Допустимые форматы фото: JPG, PNG, WebP.',
            'image.max' => 'Размер фото не должен превышать 2 МБ.',
        ];
    }

    private function attributes(): array
    {
        return [
            'number' => 'номер столика',
            'seats' => 'количество мест',
            'location' => 'расположение',
            'is_active' => 'активность',
            'image' => 'фото',
        ];
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');

        return $file->storeAs(
            'tables',
            'table_'.Str::random(10).'.'.$file->getClientOriginalExtension(),
            'public',
        );
    }

    private function deleteImage(RestaurantTable $table): void
    {
        if ($table->image) {
            Storage::disk('public')->delete($table->image);
        }
    }
}
