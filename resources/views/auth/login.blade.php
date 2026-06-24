@extends('layouts.app')

@section('title', 'Log in — SmartBooking')

@section('content')
    <div class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900">Log in</h1>

        <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded-md border-slate-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required
                       class="mt-1 w-full rounded-md border-slate-300 shadow-sm">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300"> Remember me
            </label>
            <button class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                Log in
            </button>
        </form>

        <p class="mt-4 text-sm text-slate-500">
            No account? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Sign up</a>
        </p>

        <div class="mt-5 rounded-md bg-slate-50 p-3 text-xs text-slate-500">
            <p class="font-medium text-slate-600">Demo accounts (password: <code>password</code>):</p>
            <p>admin@smartbooking.test · client@smartbooking.test</p>
        </div>
    </div>
@endsection
