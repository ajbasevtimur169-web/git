@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4 border-b border-red-500 pb-2">Users List</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($users as $user) <!-- Теперь $users определена -->
            <div class="bg-gray-800 p-4 rounded border border-red-500">
                <h2 class="font-bold">{{ $user->name }}</h2>
                <p class="text-sm">{{ $user->email }}</p>
                <p class="text-xs mt-1">Role: {{ $user->role }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
