<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Объявление</title>
</head>
<body>

    <h1>Объявление</h1>

    <p>ID: {{ $listing->id }}</p>
    <p>Название: {{ $listing->title }}</p>
    <p>Описание: {{ $listing->description }}</p>
    <p>Цена: {{ $listing->price }}</p>
    <p>Размер: {{ $listing->size }}</p>
    <p>Состояние: {{ $listing->condition }}</p>
    <p>Статус: {{ $listing->status }}</p>

    <h2>Пользователи, добавившие объявление в избранное</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Никто не добавил это объявление в избранное</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>