<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-900 text-white flex flex-col">
        <div class="p-6 text-2xl font-bold border-b border-slate-700">
            🚀 LeadAI
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="#"
               class="block px-4 py-2 rounded hover:bg-slate-800 transition">
                📊 Dashboard
            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-slate-800 transition">
                👥 Leads
            </a>

            <a href="#"
               class="block px-4 py-2 rounded hover:bg-slate-800 transition">
                ⚙️ Configurações
            </a>
        </nav>

        <div class="p-4 border-t border-slate-700 text-sm text-slate-400">
            v1.0 SaaS
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col">

        {{-- Header --}}
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold">
                @yield('page-title', 'Dashboard')
            </h1>

            <div class="text-sm text-gray-600">
                Olá, <strong>Admin</strong>
            </div>
        </header>

        {{-- Page Content --}}
        <section class="flex-1 p-6">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
