<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Объявления</title>
</head>
<body>
    <h1>Объявления</h1>
    <table border ="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Описание</th>
                <th>Автор</th>
                <th>Город</th>
                <th>Цена</th>
                <th>Категория</th>
                <th>Тип сделки</th>
                <th>Размер</th>
                <th>Пол</th>
                <th>Действия</th>
            </tr>
        </thead>
            <tbody>
                @foreach ($listings as $listing)
                <tr>
                    <td>{{ $listing->id }}</td>
                    <td>{{ $listing->title }}</td>
                    <td>{{ $listing->description }}</td>
                    <td>{{ $listing->user->name }}</td>
                    <td>{{ $listing->city->name }}</td>
                    <td>{{ $listing->price }}</td>
                    <td>{{ $listing->category->name }}</td>
                    <td>{{ $listing->offer_type }}</td>
                    <td>{{ $listing->size }}</td>
                    <td>{{ $listing->gender }}</td>
                    <td> <a href="/listings/edit/{{ $listing->id }}"> Редактировать </a>
                         <a href="/listings/destroy/{{ $listing->id }}"> Удалить </a> </td>
                </tr>
                    
                @endforeach
  
          </tbody>
    </table>
</html>