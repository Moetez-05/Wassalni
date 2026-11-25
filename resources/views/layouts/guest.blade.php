
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Wassalni') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F8F7] font-sans antialiased">

    <main class="flex min-h-screen flex-col items-center justify-center px-5 py-10">

        <a href="/" class="mb-8 flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#168B78] text-2xl font-extrabold text-white shadow-lg shadow-emerald-900/10">
                W
            </span>
            <span class="text-3xl font-extrabold tracking-tight text-[#123D3A]">
                Wassalni
            </span>
        </a>

        <div class="w-full max-w-md rounded-3xl border border-gray-100 bg-white p-6 shadow-xl shadow-[#123D3A]/5 sm:p-9">

            {{ $slot }}

        </div>

        <p class="mt-8 text-center text-xs text-gray-400">
            © {{ date('Y') }} Wassalni. Tous droits réservés.
        </p>

    </main>

</body>
</html>
