<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<nav class="bg-white shadow-sm p-4 flex justify-between items-center">
    <h1 class="text-xl font-bold text-indigo-600">{{ config('app.name') }}</h1>
    <div class="flex items-center gap-4">
        <span class="text-gray-600">Hi, {{ Auth::user()->name }}</span>

        <a href="{{ route('sso.logout.trigger') }}"
           class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm transition">
            Logout
        </a>
    </div>
</nav>

<main class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md text-center">
    <h2 class="text-3xl font-extrabold text-gray-800 mb-4">
        Welcome to {{ config('app.name') }}!
    </h2>
    <p class="text-gray-600 mb-6">You have successfully authenticated via SSO.</p>

    <div class="bg-indigo-50 p-4 rounded-md border border-indigo-100">
        <p class="text-sm text-indigo-700"><strong>User Email:</strong> {{ Auth::user()->email }}</p>
    </div>
</main>
</body>
</html>
