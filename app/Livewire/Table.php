<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{
    use WithPagination;

    protected $listeners = ['post-created' => '$refresh'];

    public $search = '';

    public function render()
    {
        $posts = Post::with('user')->where('title', 'like', '%' . $this->search . '%')->orWhere('body', 'like', '%' . $this->search . '%')->orWhere('user_id', 'like', '%' . $this->search . '%')->paginate(10);
        return view('livewire.table', compact('posts'));
    }
    public function delete($id)
    {
        $post = Post::find($id);
        $post->delete();
    }
}
