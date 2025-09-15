<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Facebook Timeline Clone</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex items-center justify-center min-h-screen">
    <div class="text-center px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
            Welcome to Facebook Timeline Clone
        </h2>
        <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
            Laravel is a web application framework with expressive, elegant syntax.
            Start building your next project today!
        </p>
        <div class="mt-8 flex justify-center space-x-4">
            <a href="{{ route('login') }}"
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-md text-lg font-medium hover:bg-indigo-700 transition duration-300">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="inline-block bg-green-600 text-white px-6 py-3 rounded-md text-lg font-medium hover:bg-green-700 transition duration-300">
                Register
            </a>
        </div>
    </div>
</body>
</html>
