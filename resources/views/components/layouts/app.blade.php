
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">

    <div class="min-h-screen flex flex-col">

        <!-- Navigation Bar -->
        <x-navbar />

        <!-- Main Content -->
        <main class="min-w-0 w-full max-w-7xl mx-auto px-4 py-6">

            {{ $slot }}

        </main>

        <!-- Footer -->
        <x-footer />

    </div>

</body>
</html>
