<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed md:relative z-30 md:translate-x-0 transform transition-transform duration-200
              w-64 bg-white shadow-lg min-h-screen">

    <!-- Logo -->
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold text-purple-600">Smart Event 🎉</h2>
        <button class="md:hidden" @click="sidebarOpen = false">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="p-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-purple-100 hover:text-purple-600 transition">
            <i class="fa fa-chart-line mr-3"></i> Dashboard
        </a>
        <a href="{{ route('events.index') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-purple-100 hover:text-purple-600 transition">
            <i class="fa fa-calendar-days mr-3"></i> Events
        </a>
        <a href="{{ route('guests.index') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-purple-100 hover:text-purple-600 transition">
            <i class="fa fa-users mr-3"></i> Guests
        </a>
        <a href="{{ route('scanner') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-purple-100 hover:text-purple-600 transition">
            <i class="fa fa-qrcode mr-3"></i> QR Scanner
        </a>
        <a href="{{ route('generate.cards') }}" class="flex items-center p-3 rounded-lg text-gray-700 hover:bg-purple-100 hover:text-purple-600 transition">
            <i class="fa fa-image mr-3"></i> Generate Cards
        </a>
    </nav>
</aside>
