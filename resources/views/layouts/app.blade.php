<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartBooking')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full text-slate-800">
<div class="min-h-full">
    <nav class="bg-white border-b border-slate-200">
        <div class="mx-auto max-w-5xl px-4">
            <div class="flex h-16 items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-indigo-600">
                    <span class="text-xl">📅</span> SmartBooking
                </a>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600">Services</a>
                    @auth
                        <a href="{{ route('appointments.index') }}" class="hover:text-indigo-600">My appointments</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">Admin</a>
                        @endif
                        <span class="text-slate-400">|</span>
                        <span class="text-slate-500">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-md bg-slate-100 px-3 py-1.5 hover:bg-slate-200">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-indigo-600">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-3 py-1.5 text-white hover:bg-indigo-500">Sign up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto max-w-5xl px-4 py-8 text-center text-xs text-slate-400">
        SmartBooking — Laravel demo · REST API at <code>/api</code> · Mailpit at :8025
    </footer>
</div>
</body>
</html>
