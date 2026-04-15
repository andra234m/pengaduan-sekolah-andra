@extends('layouts.admin')

@section('content')

<!-- Statistik Card -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">Total Users</h3>
        <p class="text-3xl font-bold mt-2">124</p>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">Orders</h3>
        <p class="text-3xl font-bold mt-2">312</p>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">Revenue</h3>
        <p class="text-3xl font-bold mt-2">$8,930</p>
    </div>

</div>

<!-- GRAFIK CHARTJS -->
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-6">
    <h3 class="text-xl font-semibold mb-4">User Growth</h3>
    <canvas id="chartUsers"></canvas>
</div>

<script>
    new Chart(document.getElementById('chartUsers'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun'],
            datasets: [{
                label: 'Users',
                data: [10, 20, 35, 50, 80, 120],
                borderWidth: 2
            }]
        }
    });
</script>

<!-- TABEL DATA -->
<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h3 class="text-xl font-semibold mb-4">Latest Users</h3>

    <table class="w-full table-auto">
        <thead class="border-b border-gray-300 dark:border-gray-700">
            <tr class="text-left">
                <th class="py-3">Name</th>
                <th class="py-3">Email</th>
                <th class="py-3">Role</th>
            </tr>
        </thead>

        <tbody>
            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="py-3">John Doe</td>
                <td class="py-3">john@example.com</td>
                <td class="py-3">Admin</td>
            </tr>

            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="py-3">Sarah</td>
                <td class="py-3">sarah@example.com</td>
                <td class="py-3">User</td>
            </tr>

            <tr class="border-b border-gray-200 dark:border-gray-700">
                <td class="py-3">Michael</td>
                <td class="py-3">michael@example.com</td>
                <td class="py-3">Editor</td>
            </tr>
        </tbody>
    </table>
</div>

@endsection

<div x-data="{ openModal: false }">

    <!-- BUTTON PEMBUKA MODAL -->
    <button 
        @click="openModal = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
        Buka Modal
    </button>

    <!-- OVERLAY -->
    <div 
        x-show="openModal"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-40">

        <!-- ISI MODAL -->
        <div 
            x-show="openModal"
            x-transition.scale
            class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg w-96">

            <h2 class="text-xl font-semibold mb-4">Judul Modal</h2>

            <p class="text-gray-700 dark:text-gray-300">
                Ini adalah isi modal lengkap menggunakan Tailwind dan Alpine.
            </p>

            <div class="mt-5 flex justify-end">
                <button 
                    @click="openModal = false"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Tutup
                </button>
            </div>

        </div>
    </div>

</div>
