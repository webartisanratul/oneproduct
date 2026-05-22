<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | One Product App</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-black text-white min-h-screen flex flex-col items-center justify-center">

    <div class="text-center">
        <div class="mb-6">
            <img src="{{ asset('assets/images/logo.png') }}" alt="App Logo" class="h-20 mx-auto mb-3">
            <h1 class="text-4xl font-bold tracking-tight mb-2">Welcome to <span class="text-blue-400">One Product App</span></h1>
            <p class="text-gray-400 text-lg">Your next-gen eCommerce experience starts here.</p>
        </div>

        <div class="mt-8">
            <a href="{{ route('admin.login') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-full shadow-lg transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a2 2 0 002 2h3m-5-7V7a2 2 0 012-2h3" />
                </svg>
                Login as Admin
            </a>
        </div>
    </div>

    <footer class="absolute bottom-6 text-gray-500 text-sm">
        © {{ date('Y') }} One Product App. All rights reserved.
    </footer>

</body>
</html>
