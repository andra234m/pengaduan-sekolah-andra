@include('admin.components.modal')
<div x-data="{ openModal: false }">
    <button @click="openModal = true" class="px-4 py-2 bg-blue-500 text-white rounded">
        Open Modal
    </button>

    <!-- Overlay Modal -->
    <div 
        x-show="openModal"
        @click.self="openModal = false"
        x-transition.opacity
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >

        <div 
            x-show="openModal"
            x-transition.scale
            class="bg-white dark:bg-gray-800 rounded-lg p-6 w-96 shadow-lg"
        >
            <h2 class="text-xl font-bold mb-4 dark:text-white">Judul Modal</h2>

            <p class="text-gray-700 dark:text-gray-300 mb-4">
                Isi modal di sini.
            </p>

            <div class="flex justify-end">
                <button @click="openModal = false" class="px-4 py-2 bg-gray-300 rounded">
                    Close
                </button>
            </div>
        </div>
    </div>