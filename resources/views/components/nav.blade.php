<nav class="navbar navbar-expand-md navbar-light bg-transparent">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-0" href="{{ url('/') }}">
            <img width="80" height="80" src="{{ asset('images/icon.png') }}" alt="Logo" class="rounded-full">
            <h1 class="h2 mt-2">
                {{ config('app.name', 'Domain Manager') }}
            </h1>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                
            </ul>

          @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('plans.index') }}">{{ __('Plans') }}</a>
                </li>

                @can('admin')
                <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users.index') }}">{{ __('Users') }}</a>
                    </li>
                @endcan
            </ul>
          @endauth



            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto d-flex align-items-center gap-2">
                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endif
                @else
                @if($userPlan)
                    <span class=" bg-success text-white px-3 py-1 rounded-pill">
                     {{ $userPlan->name ? 'Plan ' . $userPlan->name : '' }}
                    </span>
                @endif
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                      document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
