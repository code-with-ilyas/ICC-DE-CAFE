<nav class="custom-navbar navbar navbar-expand-lg navbar-dark fixed-top" data-spy="affix" data-offset-top="10">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/') }}#home">𝓗𝓸𝓶𝓮</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/') }}#gallary">𝓖𝓪𝓵𝓵𝓮𝓻𝔂</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/') }}#testmonial">𝓡𝓮𝓿𝓲𝓮𝔀𝓼</a>
            </li>
            <!-- ✅ Online Order Link -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cafe.menu') }}" style="color: #ff6b35 !important; font-weight: bold;">
                    🍔 𝓞𝓷𝓵𝓲𝓷𝓮 𝓞𝓻𝓭𝓮𝓻
                </a>
            </li>
        </ul>

        <a class="navbar-brand m-auto" href="{{ url('/') }}">
            <img src="{{ asset('assets/imgs/GreenBurger.png') }}" class="brand-img" alt="ICC DE CAFE" style="width: 150px; height: auto;">
            <span class="brand-txt" style="color: white;">𝓲𝓬𝓬 <span style="color: red;">𝓓𝓮</span> 𝓬𝓪𝓯𝓮</span>
        </a>

        <ul class="navbar-nav">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                            📊 Dashboard
                        </a>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            👤 My Profile
                        </a>
                        @if(Auth::user()->is_admin ?? false)
                            <a class="dropdown-item" href="{{ route('cafe.admin.dashboard') }}">
                                ☕ Cafe Admin
                            </a>
                        @endif
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item" style="color: red;">
                                🚪 Logout
                            </button>
                        </form>
                    </div>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">𝓛𝓸𝓰𝓲𝓷</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">𝓡𝓮𝓰𝓲𝓼𝓽𝓮𝓻</a>
                </li>
            @endauth
        </ul>
    </div>
</nav>