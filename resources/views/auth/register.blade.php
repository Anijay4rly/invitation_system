<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-purple-500 to-pink-500 h-screen flex items-center justify-center">

<div class="bg-white shadow-2xl rounded-2xl p-10 w-96">

    <h2 class="text-2xl font-bold text-center text-purple-600 mb-6">
        Create Admin Account
    </h2>

    <form method="POST" action="/register">
        @csrf

        <input type="text" name="name"
            placeholder="Full Name"
            class="w-full border p-2 rounded mb-3">

        <input type="email" name="email"
            placeholder="Email"
            class="w-full border p-2 rounded mb-3">

        <input type="password" name="password"
            placeholder="Password"
            class="w-full border p-2 rounded mb-3">

        <input type="password" name="password_confirmation"
            placeholder="Confirm Password"
            class="w-full border p-2 rounded mb-4">

        <button class="w-full bg-purple-600 text-white py-2 rounded hover:bg-purple-700">
            Register
        </button>

        <p class="text-sm text-center mt-4">
            Already registered?
            <a href="/login" class="text-purple-600">Login</a>
        </p>
    </form>

</div>

</body>
</html>
