<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
body{
font-family:'Poppins',sans-serif;
}
</style>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-600 via-pink-500 to-indigo-700">

<!-- BACK BUTTON -->
<a href="/" class="absolute top-6 left-6 text-white text-lg hover:underline">
<i class="fa fa-arrow-left"></i> Back
</a>

<!-- REGISTER CARD -->
<div class="bg-white/90 backdrop-blur-xl shadow-2xl rounded-3xl p-10 w-full max-w-md">

<h2 class="text-3xl font-bold text-center text-purple-600 mb-2">
Create Admin Account
</h2>

<p class="text-center text-gray-500 mb-6">
Register to manage invitations
</p>

<form method="POST" action="/register" class="space-y-4">

@csrf

<!-- NAME -->
<div>

<label class="text-sm text-gray-600">Full Name</label>

<div class="flex items-center border rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-purple-400">

<i class="fa fa-user text-gray-400 mr-2"></i>

<input
type="text"
name="name"
placeholder="Enter full name"
class="w-full p-2 outline-none"
/>

</div>

</div>


<!-- EMAIL -->
<div>

<label class="text-sm text-gray-600">Email</label>

<div class="flex items-center border rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-purple-400">

<i class="fa fa-envelope text-gray-400 mr-2"></i>

<input
type="email"
name="email"
placeholder="Enter email"
class="w-full p-2 outline-none"
/>

</div>

</div>


<!-- PASSWORD -->
<div>

<label class="text-sm text-gray-600">Password</label>

<div class="flex items-center border rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-purple-400">

<i class="fa fa-lock text-gray-400 mr-2"></i>

<input
type="password"
name="password"
id="password"
placeholder="Enter password"
class="w-full p-2 outline-none"
/>

<button type="button" onclick="togglePassword()" class="text-gray-400 ml-2">
<i id="eyeIcon" class="fa fa-eye"></i>
</button>

</div>

</div>


<!-- CONFIRM PASSWORD -->
<div>

<label class="text-sm text-gray-600">Confirm Password</label>

<div class="flex items-center border rounded-lg px-3 mt-1 focus-within:ring-2 focus-within:ring-purple-400">

<i class="fa fa-lock text-gray-400 mr-2"></i>

<input
type="password"
name="password_confirmation"
placeholder="Confirm password"
class="w-full p-2 outline-none"
/>

</div>

</div>


<!-- REGISTER BUTTON -->
<button
class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white py-3 rounded-full font-semibold hover:scale-105 transition shadow-lg">

<i class="fa fa-user-plus mr-2"></i> Register

</button>


<!-- LOGIN -->
<p class="text-sm text-center mt-4 text-gray-500">

Already registered?

<a href="/login" class="text-purple-600 font-semibold hover:underline">
Login
</a>

</p>

</form>

</div>

<script>

function togglePassword(){

let input = document.getElementById("password");
let icon = document.getElementById("eyeIcon");

if(input.type === "password"){
input.type = "text";
icon.classList.remove("fa-eye");
icon.classList.add("fa-eye-slash");
}else{
input.type = "password";
icon.classList.remove("fa-eye-slash");
icon.classList.add("fa-eye");
}

}

</script>

</body>
</html>
