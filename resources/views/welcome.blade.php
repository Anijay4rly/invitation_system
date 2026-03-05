<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Event Invitation System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-white text-gray-800">

<!-- NAVBAR -->
<header class="w-full shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-2xl font-bold text-purple-600">
            Smart Event Invitation 🎉
        </h1>

        <a href="{{ route('login') }}"
           class="bg-purple-600 text-white px-6 py-2 rounded-full hover:bg-purple-700 transition">
           Login
        </a>
    </div>
</header>

<!-- SUCCESS / ERROR MESSAGES -->
@if(session('success'))
<div class="max-w-4xl mx-auto mt-6 px-6">
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="max-w-4xl mx-auto mt-6 px-6">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        {{ session('error') }}
    </div>
</div>
@endif


<!-- HERO -->
<section class="min-h-screen flex items-center">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <div>
            <h2 class="text-4xl md:text-5xl font-bold leading-tight">
                Create Digital Invitations For
                <span class="text-purple-600">Any Occasion</span>
            </h2>

            <p class="mt-6 text-lg text-gray-600">
                Manage events like Weddings, Holy Communion, Birthdays,
                Graduation Parties, Corporate Events and more.
                Generate QR codes and track attendance easily.
            </p>

            <div class="mt-8">
                <a href="{{ route('login') }}"
                   class="bg-purple-600 text-white px-8 py-3 rounded-full shadow-lg hover:bg-purple-700 transition">
                    Get Started
                </a>
            </div>
        </div>

        <div class="hidden md:block">
            <img src="https://images.unsplash.com/photo-1529634897001-7e47a85c45f5"
                 class="rounded-2xl shadow-xl"
                 alt="Event">
        </div>

    </div>
</section>


<!-- OCCASIONS SECTION -->
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <h3 class="text-3xl font-bold mb-12">
            Supported Occasions
        </h3>

        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-white p-6 rounded-xl shadow">
                💍 Wedding
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                ✝ Holy Communion
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                🎂 Birthday
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                🎓 Graduation
            </div>

        </div>
    </div>
</section>


<!-- FOOTER -->
<footer class="bg-white border-t py-8">
    <div class="max-w-7xl mx-auto px-6 text-center text-gray-500">

        <p>
            © {{ date('Y') }} Smart Event Invitation System. All rights reserved.
        </p>

        <div class="mt-4">
            <a href="{{ route('login') }}"
               class="text-purple-600 font-semibold hover:underline">
               Admin Login
            </a>
        </div>

    </div>
</footer>

</body>
</html>
