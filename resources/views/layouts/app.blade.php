<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') | Smart Event Invitation</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com"></script>


<style>
body { font-family: 'Poppins', sans-serif; }
[x-cloak] { display: none !important; }
</style>

</head>
<body class="bg-gray-100">

<div x-data="{ sidebarOpen:false }" class="flex min-h-screen">

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main content -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        <header class="bg-white/80 backdrop-blur-md shadow-sm px-6 py-4 flex justify-between items-center">

            <!-- Mobile menu button -->
            <button class="md:hidden text-gray-600" @click="sidebarOpen = true">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <h1 class="text-lg font-semibold text-gray-700 hidden md:block">@yield('title')</h1>

            <!-- User dropdown -->
            <div class="relative" x-data="{dropdown:false}">
                <button @click="dropdown = !dropdown" class="flex items-center space-x-2 text-gray-600 hover:text-purple-600 transition">
                    <i class="fa-solid fa-circle-user text-xl"></i>
                    <span class="hidden sm:block font-medium">{{ auth()->user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </button>

                <div x-show="dropdown" x-transition x-cloak @click.away="dropdown=false"
                     class="absolute right-0 mt-3 w-44 bg-white rounded-xl shadow-lg border overflow-hidden">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-3 hover:bg-gray-100 text-red-600">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

        </header>

        <!-- Page content -->
        <main class="p-6 flex-1">

            @if(session('success'))
            <div class="bg-green-50 border border-green-400 text-green-700 px-5 py-4 rounded-lg mb-6 flex items-center">
                <i class="fa-solid fa-circle-check mr-3"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-50 border border-red-400 text-red-700 px-5 py-4 rounded-lg mb-6 flex items-center">
                <i class="fa-solid fa-triangle-exclamation mr-3"></i> {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-400 text-red-700 px-5 py-4 rounded-lg mb-6">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="bg-white border-t py-4 text-center text-gray-500 text-sm">
            © {{ date('Y') }} Smart Event Invitation System | Designed for All Occasions 🎉
        </footer>

    </div>

</div>

<!-- AlpineJS -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@yield('scripts')
</body>
</html>
