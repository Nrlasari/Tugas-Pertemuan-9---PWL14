@extends('layouts.guest')
@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div>
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
            class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 text-sm">
        @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
        <input id="password" type="password" name="password" required
            class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3 text-sm">
        @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="block mt-4">
        <label class="flex items-center">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm">
            <span class="ms-2 text-sm text-gray-600">Remember me</span>
        </label>
    </div>
    <div class="flex items-center justify-end mt-4">
        <a href="{{ route('register') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Don't have an account?</a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none transition ease-in-out duration-150">
            LOG IN
        </button>
    </div>
</form>
@endsection
