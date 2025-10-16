<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skol Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-[Poppins]">

<div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-sm">
    <h1 class="text-2xl font-bold text-center mb-6">Skol Portal</h1>

    <!-- Login Form -->
    <form method="POST" action="login.php" class="flex flex-col gap-4">
        <input type="email" name="email" placeholder="Email" required class="p-2 border rounded-md">
        <input type="password" name="password" placeholder="Password" required class="p-2 border rounded-md">
        <button type="submit" class="bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Login</button>
    </form>

    <p class="text-center text-gray-500 mt-4">or</p>

    <!-- Signup Form -->
    <form method="POST" action="signup.php" class="flex flex-col gap-4 mt-4">
        <input type="text" name="name" placeholder="Full Name" required class="p-2 border rounded-md">
        <input type="email" name="email" placeholder="Email" required class="p-2 border rounded-md">
        <input type="password" name="password" placeholder="Password" required class="p-2 border rounded-md">
        <select name="role" class="p-2 border rounded-md">
            <option value="Student">Student</option>
            <option value="Faculty">Faculty</option>
        </select>
        <button type="submit" class="bg-green-600 text-white py-2 rounded-md hover:bg-green-700">Sign Up</button>
    </form>
</div>

</body>
</html>