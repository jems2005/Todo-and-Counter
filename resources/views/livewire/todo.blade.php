<center>
<div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Todo List</h2>

    {{-- Add Task Form --}}
    <form wire:submit.prevent="addTodo" class="flex items-center gap-2 mb-6">
        <input type="text" wire:model.defer="newTodo" placeholder="Enter a task..."
            class="flex-grow px-4 py-2 border text-black border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        <button type="submit"
            class="px-4 py-2 bg-blue-600 text-black font-semibold rounded-lg hover:bg-blue-700 active:scale-95 transition">
            Add
        </button>
    </form>

    {{-- Task List --}}
    <ul class="space-y-2">
        @if($todos)
        @foreach($todos as $index => $todo)
        <li
            class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 hover:shadow-sm transition">
            <div class="flex items-center space-x-3">
                <button wire:click="toggleComplete({{ $index }})"
                    class="px-4 py-1 text-sm font-semibold rounded-md transition
                        {{ $todo['completed'] ? 'bg-gray-200 text-black hover:bg-gray-300' : 'bg-green-400 text-white hover:bg-green-500' }}">
                    {{ $todo['completed'] ? 'Completed' : 'Complete' }}
                </button>
                <span class="text-sm text-gray-800 {{ $todo['completed'] ? 'line-through text-gray-400' : '' }}">
                    {{ $todo['title'] }}
                </span>
            </div>
            <button wire:click="deleteTodo({{ $index }})"
                class="px-4 py-1 text-sm font-semibold rounded-md bg-red-500 text-white hover:bg-red-600 transition">
                Delete
            </button>
        </li>
        @endforeach
        @else
        <li class="text-sm text-center text-black">No tasks available.</li>
        @endif
    </ul>
</div>
</center>
