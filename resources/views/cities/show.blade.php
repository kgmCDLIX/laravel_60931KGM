<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Город</title>
</head>
<body>

    <h1>Город</h1>

    <p>ID: {{ $city->id }}</p>
    <p>Название: {{ $city->name }}</p>

    <h2>Объявления в этом городе</h2>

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
            @foreach ($listings as $listing)
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>{{ $listing->title }}</td>
                    <td>{{ $listing->description }}</td>
                    <td>{{ $listing->price }}</td>
                    <td>{{ $listing->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>