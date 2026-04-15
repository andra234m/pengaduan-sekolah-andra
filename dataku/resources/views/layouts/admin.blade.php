<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100"
      x-data="{ sidebarOpen: true, darkMode: localStorage.getItem('darkMode') === 'true' }"
      :class="darkMode ? 'dark' : ''">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside
        class="bg-white dark:bg-gray-800 shadow-lg transition-all duration-300"
        :class="sidebarOpen ? 'w-64' : 'w-16'">

        <div class="p-4 flex items-center justify-between">
            <span class="text-xl font-bold" x-show="sidebarOpen">Admin Panel</span>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2">☰</button>
        </div>

        <nav>

            <!-- MENU 1: Dashboard -->
            <a href="/admin-dashboard"
               class="block py-3 px-4 hover:bg-gray-200 dark:hover:bg-gray-700">
                Dashboard
            </a>

            <!-- MENU ROLE-BASED -->
            @if(auth()->user()->role === 'superadmin')
            <h4 class="px-4 mt-4 text-xs uppercase text-gray-400">Superadmin Only</h4>

            <a href="/users"
               class="block py-3 px-4 hover:bg-gray-200 dark:hover:bg-gray-700">
                Manage Users
            </a>
            @endif

            <!-- DROPDOWN MENU -->
            <div x-data="{ open:false }">
                <button @click="open = !open"
                    class="w-full py-3 px-4 flex justify-between hover:bg-gray-200 dark:hover:bg-gray-700">
                    <span>Data</span>
                    <span x-text="open ? '▲' : '▼'"></span>
                </button>

                <div x-show="open" class="pl-6">
                    <a href="/siswa" class="block py-2 hover:bg-gray-200 dark:hover:bg-gray-700">
                        Data Siswa
                    </a>
                    <a href="/guru" class="block py-2 hover:bg-gray-200 dark:hover:bg-gray-700">
                        Data Guru
                    </a>
                </div>
            </div>

        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="flex items-center justify-between px-6 py-4 bg-white dark:bg-gray-800 shadow">

            <!-- SEARCH BAR -->
            <div class="flex items-center w-1/3">
                <input type="text"
                       placeholder="Search..."
                       class="w-full p-2 rounded-lg bg-gray-200 dark:bg-gray-700">
            </div>

            <!-- USER DROPDOWN -->
            <div x-data="{ userMenu:false }" class="relative">

                <button @click="userMenu = !userMenu"
                    class="flex items-center gap-2 p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">

                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}"
                         class="w-8 h-8 rounded-full">

                    <span>{{ auth()->user()->name }}</span>
                </button>

                <div x-show="userMenu"
                     class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded shadow-lg p-2">

                    <a href="/profile" class="block px-4 py-2 hover:bg-gray-200 dark:hover:bg-gray-700">
                        Profile
                    </a>

                    <form action="/logout" method="POST">
                        @csrf
                        <button class="w-full text-left px-4 py-2 hover:bg-gray-200 dark:hover:bg-gray-700">
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- DARK MODE BUTTON -->
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode);"
                    class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg">
                🌙
            </button>

        </header>

        <!-- MAIN CONTENT -->
        <main class="p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>
</div>

<!-- TOAST NOTIFICATION -->
<div x-data="{ show:false, message:'' }"
     x-show="show"
     x-transition
     class="fixed bottom-5 right-5 px-6 py-3 bg-green-600 text-white rounded shadow-lg">

    <span x-text="message"></span>
</div>

<script>
    // GLOBAL toast function
    window.toast = function(message) {
        const t = document.querySelector('[x-data]');
    }
</script>

</body>
</html>

<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
