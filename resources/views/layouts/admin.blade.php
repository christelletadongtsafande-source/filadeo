<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow h-screen p-5">
            <h2 class="text-xl font-bold mb-6">Admin</h2>

            <ul class="space-y-2">
                <li><a href="/admin" class="block p-2 rounded hover:bg-gray-200">Dashboard</a></li>
                <li><a href="/admin/users" class="block p-2 rounded hover:bg-gray-200">Utilisateurs</a></li>
                <li><a href="/admin/articles" class="block p-2 rounded hover:bg-gray-200">Articles</a></li>
                <li><a href="/admin/settings" class="block p-2 rounded hover:bg-gray-200">Paramètres</a></li>
            </ul>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>
