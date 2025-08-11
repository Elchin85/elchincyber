<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class BlogShow extends Component
{
    public $blog;
    public $commentText = '';
    public $liked = false;
    public $index;


    public function mount($slug)
    {
        $this->blog = Blog::where('slug', $slug)->firstOrFail();

        $this->liked = session()->get('liked_blog_' . $this->blog->id, false);
    }

    public function like()
    {
        if ($this->liked) {
            // Əgər artıq bəyənibsə, like-u azald
            $this->blog->decrement('likes');
            session()->forget('liked_blog_' . $this->blog->id);
            $this->liked = false;
        } else {
            // Əgər bəyənməyibsə, like-u artır
            $this->blog->increment('likes');
            session()->put('liked_blog_' . $this->blog->id, true);
            $this->liked = true;
        }

        // Blogu yenilə (istəyə bağlı)
        $this->blog->refresh();
    }

    public function addComment()
    {
        $this->validate([
            'commentText' => 'required|min:3'
        ]);

        Comment::create([
            'blog_id' => $this->blog->id,
            'user_id' => Auth::id(), // istifadəçi login olmasa null olacaq
            'content' => $this->commentText
        ]);

        $this->commentText = '';
        session()->flash('success', 'Rəyiniz əlavə olundu.');
    }

   public function render()
{
    $comments = Comment::where('blog_id', $this->blog->id)
        ->latest()
        ->get()
        ->values(); // indeksi sıfırdan başlamaq üçün

    return view('livewire.blog-show', [
        'comments' => $comments
    ]);
}

}
