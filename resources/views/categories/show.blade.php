<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Категория</title>
</head>
<body>

    <h1>Категория</h1>

    <p>ID: {{ $category->id }}</p>
    <p>Название: {{ $category->name }}</p>
    <p>Описание: {{ $category->description }}</p>
    <p>Родительская категория: {{ $category->parent_id }}</p>

    <h2>Объявления этой категории</h2>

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