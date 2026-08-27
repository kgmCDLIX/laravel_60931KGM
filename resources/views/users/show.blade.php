<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователь</title>
</head>
<body>

    <h1>Пользователь</h1>

    <p>ID: {{ $user->id }}</p>
    <p>Имя: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>

    <h2>Избранные объявления</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Цена</th>
                <th>Статус</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($favorites as $listing)
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>{{ $listing->title }}</td>
                    <td>{{ $listing->description }}</td>
                    <td>{{ $listing->price }}</td>
                    <td>{{ $listing->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">В избранном нет объявлений</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>