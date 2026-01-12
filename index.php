<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
    <h1 class="text-xl font-semibold mb-6 text-center">Login</h1>

    <form method="POST" action="./public/loginAction.php" class="space-y-4">

        <div>
            <label class="text-sm font-medium">Email</label>
            <input type="email" name="email" required
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-300">
        </div>

        <div>
            <label class="text-sm font-medium">Password</label>
            <input type="password" name="password" required
                   class="w-full p-2 border rounded-lg focus:ring-2 focus:ring-gray-300">
        </div>

        <button type="submit"
                class="w-full bg-gray-800 text-white p-2 rounded-lg hover:bg-gray-900">
            Login
        </button>
    </form>

    <p class="text-center mt-4 text-gray-600 text-sm">
        Pas encore de compte ?
        <a href="./public/signup.php" class="text-gray-800 font-medium hover:underline">
            S'inscrire
        </a>
    </p>
</div>

</body>
</html>
