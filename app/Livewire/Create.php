<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Create extends Component
{
    public $title = '';
    public $body = '';
    public $due_date = '';

    public function createPost()
    {
        // Validate the form
        $validated = $this->validate([
            'title' => 'required|min:3',
            'body' => 'required|min:10',
            'due_date' => 'required|date',
        ]);

        Post::create([
            'title' => $this->title,
            'body' => $this->body,
            'user_id' => Auth::id(),
        ]);

        $this->reset(['title', 'body', 'due_date']);
        session()->flash('success','Post created successfully.');
        
        // Dispatch event to refresh table and close modal
        $this->dispatch('post-created');
    }

    public function render()
    {
        return view('livewire.create');
    }
}