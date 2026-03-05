<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Smart Event Invitation</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

<div x-data="{ sidebarOpen: false }" class="flex min-h-screen">

    <!-- Include Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Top Navbar -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

            <!-- Mobile sidebar toggle -->
            <button class="md:hidden" @click="sidebarOpen = true">
                <i class="fa fa-bars text-xl"></i>
            </button>

            <h1 class="text-lg font-semibold hidden md:block">@yield('title')</h1>

            <!-- User Dropdown -->
            <div class="relative" x-data="{ dropdown:false }">
                <button @click="dropdown = !dropdown"
                        class="flex items-center space-x-2 text-gray-600 hover:text-purple-600">
                    <i class="fa-solid fa-user-circle text-xl"></i>
                    <span>{{ auth()->user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-sm"></i>
                </button>

                <div x-show="dropdown" @click.away="dropdown=false"
                     class="absolute right-0 mt-2 w-40 bg-white border rounded shadow-md">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

        </header>

        <!-- Content Area -->
        <main class="p-6 flex-1">

            <!-- Alerts -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="bg-white border-t py-4 text-center text-gray-500">
            © {{ date('Y') }} Smart Event Invitation System | Designed for All Occasions 🎉
        </footer>

    </div>
</div>

<!-- AlpineJS for sidebar & dropdown -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>
</html>
