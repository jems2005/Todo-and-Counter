<div class="max-w-xs mx-auto bg-gray-100 rounded-xl shadow-lg p-6 text-center text-gray-800">
    <h2 class="text-2xl font-bold mb-6">Counter</h2>
    <div class="flex justify-center items-center space-x-6">
        <button
            wire:click="decrement"
            class="bg-red-500 hover:bg-red-600 text-white rounded-full w-12 h-12 flex items-center justify-center text-3xl font-bold transition"
            aria-label="Decrement"
        >
            −
        </button>
        <span class="text-4xl font-extrabold select-none">{{ $count }}</span>
        <button
            wire:click="increment"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-full w-12 h-12 flex items-center justify-center text-3xl font-bold transition"
            aria-label="Increment"
        >
            +
        </button>
    </div>
</div>
