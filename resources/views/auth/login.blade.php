@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-gray-800 p-6 rounded border border-red-500">
    <h1 class="text-2xl font-bold mb-4">Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="block mb-2">Email</label>
            <input type="email" name="email" id="email" required 
                   class="w-full p-2 bg-gray-700 border border-gray-600 rounded" 
                   value="{{ old('email') }}">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label for="password" class="block mb-2">Password</label>
            <input type="password" name="password" id="password" required 
                   class="w-full p-2 bg-gray-700 border border-gray-600 rounded">
        </div>
        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded">
            Login
        </button>
    </form>
</div>
@endsection
