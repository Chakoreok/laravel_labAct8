@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex justify-center items-center min-h-screen bg-gray-100">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8">
            <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

            @if(session('error'))
                <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required autofocus>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium">Password</label>
                    <input type="password" name="password"
                        class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-blue-500" required>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
            <div class="flex items-center">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2"> Remember Me
                </label>
            </div>


                {{-- Submit --}}
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold">
                    Login
                </button>
            </form>

            <p class="text-center mt-6 text-sm">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Register</a>
            </p>
        </div>
    </div>
@endsection
