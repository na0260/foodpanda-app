<div class="flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome to {{ $appName }}</h1>

        @auth
            <a href="/dashboard" class="text-blue-500 underline">Go to Dashboard</a>
        @else
            <a href="{{ route('sso.login') }}"
               class="px-6 py-3 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700">
                Login via Central Auth
            </a>
        @endauth
    </div>
</div>
