<!DOCTYPE html>
<html lang="en" data-theme="ultrakill">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MINOS PRIME HOTEL') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-base-100">

    <!-- NAVBAR -->
    <div class="navbar bg-neutral border-b border-blood px-8">
        <div class="navbar-start">
            <a href="/" class="text-2xl font-bold text-primary tracking-widest uppercase">
                Minos Prime Hotel
            </a>
        </div>
        <div class="navbar-end hidden md:flex">
            <ul class="menu menu-horizontal px-1 gap-2">
                <li><a href="/" class="text-white hover:text-primary uppercase tracking-wider">Home</a></li>
                <li><a href="/about" class="text-white hover:text-primary uppercase tracking-wider">Our Profile</a></li>
                <li><a href="/reservation" class="text-white hover:text-primary uppercase tracking-wider">Reservation</a></li>
                <li><a href="/contact" class="text-white hover:text-primary uppercase tracking-wider">Contact</a></li>
                @auth
                <li><a href="/dashboard" class="text-white hover:text-primary uppercase tracking-wider">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-white hover:text-primary uppercase tracking-wider">Logout</button>
                    </form>
                </li>
                @else
                <li><a href="/login" class="btn btn-primary btn-sm uppercase tracking-wider">Enter</a></li>
                @endauth
            </ul>
        </div>
        <!-- Mobile menu -->
        <div class="navbar-end md:hidden">
            <div class="dropdown dropdown-end">
                <label tabindex="0" class="btn btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>
                <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-neutral rounded-box w-52">
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">Our Profile</a></li>
                    <li><a href="/reservation">Reservation</a></li>
                    <li><a href="/contact">Contact</a></li>
                    @auth
                    <li><a href="/dashboard">Dashboard</a></li>
                    @else
                    <li><a href="/login">Enter</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer footer-center p-10 bg-neutral text-white border-t border-blood mt-20">
        <div>
            <p class="text-primary text-xl font-bold uppercase tracking-widest">Minos Prime Hotel</p>
            <p class="text-gray-400">"Thy end is now... but your stay begins."</p>
            <p class="text-gray-600 text-sm mt-2">© {{ date('Y') }} Minos Prime Hotel. All sinners welcome.</p>
        </div>
    </footer>

</body>

</html>