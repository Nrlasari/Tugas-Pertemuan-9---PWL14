@extends('layouts.guest')
@section('content')
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div>
        <label for="npm" class="block font-medium text-sm text-gray-700">NPM</label>
        <input id="npm" type="number" name="npm" value="{{ old('npm') }}" required autofocus
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
        @error('npm')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="first_name" class="block font-medium text-sm text-gray-700">First Name</label>
        <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
        @error('first_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="last_name" class="block font-medium text-sm text-gray-700">Last Name</label>
        <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
        @error('last_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
        @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
        <input id="password" type="password" name="password" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
        @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4">
        <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirm Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 border py-2 px-3">
    </div>
    <div class="flex items-center justify-end mt-4">
        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Already registered?</a>
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
            REGISTER
        </button>
    </div>
</form>
@endsection
