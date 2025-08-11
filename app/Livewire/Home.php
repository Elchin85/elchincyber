<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog; // Blog modelini əlavə edin

class Home extends Component
{
    public $blogs;

    public function mount()
    {
        // Bütün blogları yüklə, lazım olsa paginate və ya limit qoymaq olar
        $this->blogs = Blog::orderBy('published_at', 'desc')->get();
    }

    public function render()
    {
        return view('livewire.home');
    }
    
}
