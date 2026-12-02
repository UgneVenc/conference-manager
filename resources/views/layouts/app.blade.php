<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('site.name'))</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark navbar-expand-md bg-dark"
         aria-label="{{ __('site.navigation') }}"
         x-data="navigation">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                {{ __('site.name') }}
            </a>

            <button type="button"
                    class="btn btn-outline-light d-md-none"
                    aria-controls="mobile-navigation"
                    aria-expanded="false"
                    x-bind:aria-expanded="menuExpanded"
                    x-on:click="toggleMenu">
                {{ __('site.menu') }}
            </button>

            <a class="nav-link text-white d-none d-md-block" href="{{ url('/') }}">
                {{ __('site.conferences') }}
            </a>

            <div id="mobile-navigation" class="w-100 pt-2 d-md-none"
                 x-cloak x-show="menuOpen">
                <a class="nav-link text-white" href="{{ url('/') }}">
                    {{ __('site.conferences') }}
                </a>
            </div>
            <div class="ms-auto d-flex flex-wrap gap-2">
                <div class="d-flex gap-1" role="group" aria-label="{{ __('site.language') }}">
                    <form method="POST" action="{{ route('language.update', 'lt') }}">
                        @csrf
                        <button class="btn btn-outline-light" type="submit"
                                aria-pressed="{{ app()->isLocale('lt') ? 'true' : 'false' }}"
                                lang="lt">Lietuvių</button>
                    </form>
                    <form method="POST" action="{{ route('language.update', 'en') }}">
                        @csrf
                        <button class="btn btn-outline-light" type="submit"
                                aria-pressed="{{ app()->isLocale('en') ? 'true' : 'false' }}"
                                lang="en">English</button>
                    </form>
                </div>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light">
                            {{ __('site.logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        {{ __('site.login') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>
</body>
</html>