<?php
namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\SystemLog;

class AdminDashboard extends Component
{
    public $slot;
    
    public function logout()
    {
        $admin = Auth::guard('admin')->user();
        
        // Çıxış loqu
        SystemLog::logLogin(
            "Admin çıxış etdi: {$admin->name}",
            $admin->name,
            SystemLog::LEVEL_INFO,
            ['admin_id' => $admin->id, 'session_duration' => 'calculated']
        );

        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }


    public function render()
    {
        return view('livewire.admin-dashboard');
    }
}