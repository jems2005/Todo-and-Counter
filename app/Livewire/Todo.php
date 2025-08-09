<?php

namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public $todos = [];
    public $newTodo = '';

    public function addTodo()
    {
        $this->validate(['newTodo' => 'required|string|max:255', ]);
        $this->todos[] = [ 'title' => $this->newTodo, 'completed' => false, ];
        $this->reset('newTodo');

    }

    public function toggleComplete($index)
    {
        $this->todos[$index]['completed'] = !$this->todos[$index]['completed'];
    }

    public function deleteTodo($index)
    {
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos); // reindex
    }

    public function render()
    {
        return view('livewire.todo');
    }
}

