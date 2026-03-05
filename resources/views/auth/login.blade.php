<!DOCTYPE html>
<html>
<head>
    <title>Wedding Invitation Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-pink-500 to-purple-600 h-screen flex items-center justify-center">

<div class="bg-white shadow-2xl rounded-2xl p-10 w-96">

    <h2 class="text-2xl font-bold text-center text-pink-600 mb-6">
        Wedding Admin Login 💍
    </h2>

    @if(session('error'))
        <div class="bg-red-100 text-red-600 p-2 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email"
            placeholder="Email"
            class="w-full border p-2 rounded mb-4">

        <input type="password" name="password"
            placeholder="Password"
            class="w-full border p-2 rounded mb-4">

        <button class="w-full bg-pink-600 text-white py-2 rounded hover:bg-pink-700">
            Login
        </button>

        <p class="text-sm text-center mt-4">
            No account?
            <a href="/register" class="text-pink-600">Register</a>
        </p>
    </form>
</div>

</body>
</html>
