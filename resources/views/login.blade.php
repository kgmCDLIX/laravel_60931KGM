<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand" href="{{ url('/listings') }}">
                Laravel Project
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">

                <ul class="navbar-nav me-auto mb-2 mb-md-0">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active"
                           href="#"
                           data-bs-toggle="dropdown">
                            Объявления
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ url('/listings') }}">
                                    Все объявления
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ url('/listings/create') }}">
                                    Добавить объявление
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>

                @if(!Auth::user())

                    <form class="d-flex" method="post" action="{{ url('auth') }}">
                        @csrf

                        <input class="form-control me-2"
                               type="text"
                               placeholder="Логин"
                               name="email"
                               value="{{ old('email') }}">

                        <input class="form-control me-2"
                               type="password"
                               placeholder="Пароль"
                               name="password"
                               value="{{ old('password') }}">

                        <button class="btn btn-outline-success"
                                type="submit">
                            Войти
                        </button>
                    </form>

                @else

                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <span class="navbar-text me-2">
                                {{ Auth::user()->name }}
                            </span>

                            <a class="btn btn-outline-success"
                               href="{{ url('logout') }}">
                                Выйти
                            </a>
                        </li>
                    </ul>

                @endif

            </div>
        </div>
    </nav>
</header>