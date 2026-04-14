<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Event Invitation</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
darkMode: 'class'
}
</script>

<style>
body{
font-family:'Poppins',sans-serif;
}
</style>

</head>

<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-white">

<!-- NAVBAR -->
<header class="bg-white/70 dark:bg-gray-900/70 backdrop-blur-md shadow-sm sticky top-0 z-50">

<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

<h1 class="text-xl md:text-2xl font-bold text-purple-600">
Smart Invitation 🎉
</h1>

<!-- Desktop Menu -->
<div class="hidden md:flex items-center gap-6">

<a href="#features" class="hover:text-purple-600">Features</a>

<a href="#events" class="hover:text-purple-600">Occasions</a>

<a href="{{ route('login') }}"
class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2 rounded-full shadow hover:scale-105 transition">
Login
</a>

<!-- Dark Mode Button -->
<button onclick="toggleDark()" class="text-xl">
🌙
</button>

</div>

<!-- Mobile Button -->
<button onclick="toggleMenu()" class="md:hidden text-2xl">
☰
</button>

</div>

<!-- Mobile Menu -->
<div id="mobileMenu" class="hidden md:hidden px-6 pb-6">

<a href="#features" class="block py-2">Features</a>
<a href="#events" class="block py-2">Occasions</a>

<a href="{{ route('login') }}"
class="block mt-3 bg-purple-600 text-white px-6 py-2 rounded-full text-center">
Login
</a>

</div>

</header>


<!-- HERO -->
<section class="relative overflow-hidden">

<div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-indigo-700 opacity-90"></div>

<div class="relative max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center text-white">

<div>

<h2 class="text-4xl md:text-5xl font-bold leading-tight">
Create Beautiful Digital Invitations
For Any Event
</h2>

<p class="mt-6 text-lg text-purple-100">
Create stunning invitations, generate QR codes, and track guest attendance for weddings, birthdays, graduations, and more.
</p>

<div class="mt-8 flex gap-4 flex-wrap">

<a href="{{ route('login') }}"
class="bg-white text-purple-700 px-8 py-3 rounded-full font-semibold hover:scale-105 transition">
Get Started
</a>

<a href="#features"
class="border border-white px-8 py-3 rounded-full hover:bg-white hover:text-purple-700 transition">
Learn More
</a>

</div>

</div>

<div class="hidden md:block">

<img src="{{ asset('storage/welcome.jpg') }}"
class="rounded-3xl shadow-2xl border-4 border-white/20">

</div>

</div>

</section>


<!-- FEATURES -->
<section id="features" class="py-24">

<div class="max-w-7xl mx-auto px-6 text-center">

<h3 class="text-3xl font-bold mb-16">
Powerful Features
</h3>

<div class="grid md:grid-cols-3 gap-10">

<div class="bg-white/60 dark:bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow hover:scale-105 transition">

<div class="text-5xl mb-4">📨</div>

<h4 class="font-semibold text-lg">Digital Invitations</h4>

<p class="text-gray-600 dark:text-gray-300 mt-2">
Send invitations instantly with beautiful digital designs.
</p>

</div>

<div class="bg-white/60 dark:bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow hover:scale-105 transition">

<div class="text-5xl mb-4">🔳</div>

<h4 class="font-semibold text-lg">QR Code Entry</h4>

<p class="text-gray-600 dark:text-gray-300 mt-2">
Each guest receives a QR code for easy check-in at events.
</p>

</div>

<div class="bg-white/60 dark:bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow hover:scale-105 transition">

<div class="text-5xl mb-4">📊</div>

<h4 class="font-semibold text-lg">Attendance Tracking</h4>

<p class="text-gray-600 dark:text-gray-300 mt-2">
Track guest attendance in real-time during your event.
</p>

</div>

</div>

</div>

</section>


<!-- OCCASIONS -->
<section id="events" class="bg-gray-100 dark:bg-gray-800 py-24">

<div class="max-w-7xl mx-auto px-6 text-center">

<h3 class="text-3xl font-bold mb-16">
Supported Occasions
</h3>

<div class="grid sm:grid-cols-2 md:grid-cols-4 gap-8">

<div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow hover:-translate-y-2 transition">
<div class="text-5xl mb-3">💍</div>
Wedding
</div>

<div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow hover:-translate-y-2 transition">
<div class="text-5xl mb-3">✝</div>
Holy Communion
</div>

<div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow hover:-translate-y-2 transition">
<div class="text-5xl mb-3">🎂</div>
Birthday
</div>

<div class="bg-white dark:bg-gray-900 p-8 rounded-2xl shadow hover:-translate-y-2 transition">
<div class="text-5xl mb-3">🎓</div>
Graduation
</div>

</div>

</div>

</section>


<!-- CTA -->
<section class="py-24 bg-gradient-to-r from-purple-600 to-indigo-700 text-white text-center">

<div class="max-w-3xl mx-auto px-6">

<h3 class="text-3xl font-bold">
Start Creating Smart Invitations Today
</h3>

<p class="mt-4 text-purple-100">
Manage events, invite guests, and track attendance easily.
</p>

<a href="{{ route('login') }}"
class="inline-block mt-8 bg-white text-purple-700 px-10 py-4 rounded-full font-semibold hover:scale-105 transition">
Get Started Now
</a>

</div>

</section>


<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-400 py-10 text-center">

<p>
© {{ date('Y') }} Smart Event Invitation System
</p>

<p class="mt-2 text-sm">
All rights reserved
</p>

</footer>


<script>

function toggleMenu(){
document.getElementById('mobileMenu').classList.toggle('hidden')
}

function toggleDark(){
document.documentElement.classList.toggle('dark')
}

</script>

</body>
</html>
