<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактирование объявления</title>
    <style>.is-invalid { color: red; }</style>
</head>

<body>

<h2>Редактирование объявления</h2>

<form method="post" action="{{ route('listings.update', $listing->id) }}">
    @csrf

    <label>Название:</label>
    <input type="text" name="title" value="{{ old('title', $listing->title) }}">
    @error('title') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Описание:</label>
    <textarea name="description">{{ old('description', $listing->description) }}</textarea>
    @error('description') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Цена:</label>
    <input type="number" name="price" step="0.01" value="{{ old('price', $listing->price) }}">
    @error('price') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Категория:</label>
    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $listing->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Город:</label>
    <select name="city_id">
        @foreach($cities as $city)
            <option value="{{ $city->id }}"
                @selected(old('city_id', $listing->city_id) == $city->id)>
                {{ $city->name }}
            </option>
        @endforeach
    </select>
    @error('city_id') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Пользователь:</label>
    <select name="user_id">
        @foreach($users as $user)
            <option value="{{ $user->id }}"
                @selected(old('user_id', $listing->user_id) == $user->id)>
                {{ $user->name }}
            </option>
        @endforeach
    </select>
    @error('user_id') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Размер:</label>
    <input type="text" name="size" value="{{ old('size', $listing->size) }}">
    @error('size') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Пол:</label>
    <select name="gender">
        @foreach(['Мужской', 'Женский', 'Унисекс', 'Не указан'] as $gender)
            <option value="{{ $gender }}"
                @selected(old('gender', $listing->gender) == $gender)>
                {{ $gender }}
            </option>
        @endforeach
    </select>
    @error('gender') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Тип сделки:</label>
    <select name="offer_type">
        <option value="sell"
            @selected(old('offer_type', $listing->offer_type) == 'sell')>
            Продажа
        </option>

        <option value="free"
            @selected(old('offer_type', $listing->offer_type) == 'free')>
            Бесплатно
        </option>

        <option value="change"
            @selected(old('offer_type', $listing->offer_type) == 'change')>
            Обмен
        </option>
    </select>
    @error('offer_type') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Состояние:</label>
    <select name="condition">
        @foreach(['Новое', 'Отличное', 'Хорошее', 'Удовлетворительное'] as $condition)
            <option value="{{ $condition }}"
                @selected(old('condition', $listing->condition) == $condition)>
                {{ $condition }}
            </option>
        @endforeach
    </select>
    @error('condition') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <label>Статус:</label>
    <select name="status">
        @foreach(['Активно', 'Завершено', 'Скрыто'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $listing->status) == $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
    @error('status') <span class="is-invalid">{{ $message }}</span> @enderror
    <br><br>

    <button type="submit">Сохранить изменения</button>

</form>

</body>
</html>