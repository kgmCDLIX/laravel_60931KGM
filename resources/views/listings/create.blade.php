@extends('layout')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <h2 class="mb-4">Добавление объявления</h2>

            <form method="POST" action="{{ route('listings.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">Название</label>

                    <input type="text"
                           class="form-control @error('title') is-invalid @enderror"
                           id="title"
                           name="title"
                           value="{{ old('title') }}">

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
                              rows="3">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label for="price" class="form-label">Цена</label>

                    <input type="number"
                           class="form-control @error('price') is-invalid @enderror"
                           id="price"
                           name="price"
                           value="{{ old('price') }}">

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

                        <option value="">Выберите категорию</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @if(old('category_id') == $category->id) selected @endif>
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

                        <option value="">Выберите город</option>

                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}"
                                @if(old('city_id') == $city->id) selected @endif>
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

                        <option value="">Выберите пользователя</option>

                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                @if(old('user_id') == $user->id) selected @endif>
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
                           value="{{ old('size') }}">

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

                        <option value="Мужской"
                            @if(old('gender') == 'male') selected @endif>
                            Мужской
                        </option>

                        <option value="Женский"
                            @if(old('gender') == 'female') selected @endif>
                            Женский
                        </option>

                        <option value="Унисекс"
                            @if(old('gender') == 'unisex') selected @endif>
                            Унисекс
                        </option>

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
                            @if(old('offer_type') == 'sell') selected @endif>
                            Продажа
                        </option>

                        <option value="free"
                            @if(old('offer_type') == 'free') selected @endif>
                            Бесплатно
                        </option>

                        <option value="change">
                            @if(old('offer_type') == 'change') selected @endif>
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

                        <option value="Новое"
                            @if(old('condition') == 'Новое') selected @endif>
                            Новое
                        </option>

                        <option value="Отличное"
                            @if(old('condition') == 'Отличное') selected @endif>
                            Отличное
                        </option>

                        <option value="Хорошее"
                            @if(old('condition') == 'Хорошее') selected @endif>
                            Хорошее
                        </option>

                        <option value="Удовлетворительное"
                            @if(old('condition') == 'Удовлетворительное') selected @endif>
                            Удовлетворительное
                        </option>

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

                        <option value="Активно"
                            @if(old('status') == 'Активно') selected @endif>
                            Активно
                        </option>

                        <option value="Завершено"
                            @if(old('status') == 'Завершено') selected @endif>
                            Завершено
                        </option>

                        <option value="Скрыто"
                            @if(old('status') == 'Скрыто') selected @endif>
                            Скрыто
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                <button type="submit" class="btn btn-primary">
                    Добавить объявление
                </button>

            </form>

        </div>
    </div>
</div>

@endsection