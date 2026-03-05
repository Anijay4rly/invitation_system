<aside :class="open ? 'translate-x-0' : '-translate-x-full'"
       class="fixed md:relative z-30 md:translate-x-0 transform transition-transform duration-200
              w-64 bg-white shadow-lg min-h-screen">

    <!-- Logo -->
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold text-purple-600">
            Smart Event 🎉
        </h2>
        <button class="md:hidden" @click="open = false">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="p-4 space-y-2">

        <x-sidebar-link route="dashboard" icon="fa-chart-line" label="Dashboard"/>
        <x-sidebar-link route="events.index" icon="fa-calendar-days" label="Events"/>
        <x-sidebar-link route="guests.index" icon="fa-users" label="Guests"/>
        <x-sidebar-link route="scanner" icon="fa-qrcode" label="QR Scanner"/>
        <x-sidebar-link route="generate.cards" icon="fa-image" label="Generate Cards"/>

    </nav>
</aside>
