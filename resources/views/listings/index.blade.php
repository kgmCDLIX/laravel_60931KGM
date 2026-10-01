@extends('layout')

@section('content')

<!-- Список + пагинация + edit/delete -->
<div class="container">
    <h1 class="mb-4">Объявления</h1>
    <div class="table-responsive"> 

        <table class="table table-striped table-bordered table-hover align-middle">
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

                        <td>
                            <div class="d-grid gap-1">
                                <a href="/listings/edit/{{ $listing->id }}"
                                   class="btn btn-warning btn-sm">
                                    Редактировать
                                </a>
                                <a href="/listings/destroy/{{ $listing->id }}"
                                   class="btn btn-danger btn-sm">
                                    Удалить
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $listings->links() }}
        </div>
    </div>
</div>

@endsection