<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ActiveSession;
use App\Models\Visitor;

class VisitorCounter extends Component
{
    public $activeVisitors = 0;
    public $todayVisitors = 0;
    public $totalVisitors = 0;

    public function mount()
    {
        $this->updateCounters();
    }

    public function updateCounters()
    {
        $this->activeVisitors = ActiveSession::getActiveVisitors();
        $this->todayVisitors = ActiveSession::getTodayVisitors();
        $this->totalVisitors = ActiveSession::count(); // ümumi ziyarətçi sayı
    }



    public function render()
    {
        // Real-time update üçün hər 10 saniyədə bir yenilə
        $this->updateCounters();

        return view('livewire.visitor-counter');
    }
}
