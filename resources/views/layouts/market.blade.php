<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href=" https://use.fontawesome.com/releases/v6.7.2/css/all.css">
    <title>@yield('title')</title>
</head>

<body>
    <header>
        <div class="header">
            <nav class="spic">
                <a href="/" class="logo">Logo</a>
                <div class="login">
                    @if (Route::has('login'))
                    <nav class="-mx-3 flex flex-1 justify-end" style="display: flex; gap:15px; align-items: center;">
                        @auth
                        <form action="{{ route('posts.create') }}">
                            <button class="butt">Создать</button>
                        </form>
                        <a
                            href="{{ url('/dashboard') }}"
                            class="logo rounded-md px-3 py-2 text-black ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                            Личный кабинет
                        </a>
                        @yield('log')
                        @else
                        <a href="{{ route('login') }}" class="logo gap">Вход</a>

                        @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="logo">Регистрация</a>
                        @endif
                        @endauth
                    </nav>
                    @endif
                </div>
                <!-- <img src="img/burger.svg" class="burger" alt=""> -->
            </nav>
        </div>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>
        <p class="logo">Logo</p>
        <div class="adrec">
            <p class="adr">Адрес:</p>
            <p class="piter">Санкт-Петербург,<br>
                ул. Большая Конюшенная, 19</p>
        </div>
        <div class="telef">
            <p class="adr">Телефон:</p>
            <p class="piter">8 (800) 777-33-25</p>
        </div>
        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3A1c20da87c29a6326cb937d1c2ec660f06830a87212f9d4201c20862413750ce3&amp;width=400&amp;height=300&amp;lang=ru_RU&amp;scroll=true"></script>
    </footer>
</body>

</html>