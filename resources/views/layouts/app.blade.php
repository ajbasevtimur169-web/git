<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <script src="{{  asset('browser@4.js')  }}"></script>
</head>
<body class="bg-gray-900 text-white">
    <nav class="border-b border-red-500 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-bold">User Management</a>
            <div class="space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="border border-red-500 px-4 py-2 rounded">Login</a>
                    <a href="{{ route('register') }}" class="border border-red-500 px-4 py-2 rounded">Register</a>
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users') }}" class="border border-red-500 px-4 py-2 rounded">Admin Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="border border-red-500 px-4 py-2 rounded">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    <main class="container mx-auto p-4">
        @yield('content')
    </main>
</body>
</html>
