@extends('layout')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <h2 class="mb-4">Редактирование объявления</h2>

            <form method="POST" action="{{ route('listings.update', $listing->id) }}">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Название</label>

                    <input type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           id="title"
                           name="title"
                           value="{{ old('title', $listing->title) }}">

                    @error('title')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="description" class="form-label">Описание</label>

                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description"
                              name="description"
                              rows="3">{{ old('description', $listing->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="price" class="form-label">Цена</label>

                    <input type="number"
                           step="0.01"
                           class="form-control @error('price') is-invalid @enderror"
                           id="price"
                           name="price"
                           value="{{ old('price', $listing->price) }}">

                    @error('price')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="category_id" class="form-label">Категория</label>

                    <select class="form-select @error('category_id') is-invalid @enderror"
                            id="category_id"
                            name="category_id">

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id', $listing->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="city_id" class="form-label">Город</label>

                    <select class="form-select @error('city_id') is-invalid @enderror"
                            id="city_id"
                            name="city_id">

                        @foreach($cities as $city)
                            <option value="{{ $city->id }}"
                                @selected(old('city_id', $listing->city_id) == $city->id)>
                                {{ $city->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('city_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="user_id" class="form-label">Пользователь</label>

                    <select class="form-select @error('user_id') is-invalid @enderror"
                            id="user_id"
                            name="user_id">

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                @selected(old('user_id', $listing->user_id) == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('user_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="size" class="form-label">Размер</label>

                    <input type="text"
                           class="form-control @error('size') is-invalid @enderror"
                           id="size"
                           name="size"
                           value="{{ old('size', $listing->size) }}">

                    @error('size')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="gender" class="form-label">Пол</label>

                    <select class="form-select @error('gender') is-invalid @enderror"
                            id="gender"
                            name="gender">

                        @foreach(['Мужской', 'Женский', 'Унисекс', 'Не указан'] as $gender)
                            <option value="{{ $gender }}"
                                @selected(old('gender', $listing->gender) == $gender)>
                                {{ $gender }}
                            </option>
                        @endforeach

                    </select>

                    @error('gender')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="offer_type" class="form-label">Тип сделки</label>

                    <select class="form-select @error('offer_type') is-invalid @enderror"
                            id="offer_type"
                            name="offer_type">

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

                    @error('offer_type')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="condition" class="form-label">Состояние</label>

                    <select class="form-select @error('condition') is-invalid @enderror"
                            id="condition"
                            name="condition">

                        @foreach(['Новое', 'Отличное', 'Хорошее', 'Удовлетворительное'] as $condition)
                            <option value="{{ $condition }}"
                                @selected(old('condition', $listing->condition) == $condition)>
                                {{ $condition }}
                            </option>
                        @endforeach

                    </select>

                    @error('condition')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="status" class="form-label">Статус</label>

                    <select class="form-select @error('status') is-invalid @enderror"
                            id="status"
                            name="status">

                        @foreach(['Активно', 'Завершено', 'Скрыто'] as $status)
                            <option value="{{ $status }}"
                                @selected(old('status', $listing->status) == $status)>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>

                    @error('status')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <button type="submit" class="btn btn-primary">
                    Сохранить изменения
                </button>

            </form>

        </div>
    </div>
</div>

@endsection