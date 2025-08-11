<?php
namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminUser;
use App\Models\SystemLog;

class AdminLogin extends Component
{
    public $email;
    public $password;
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login()
    {
        $this->validate();

        // Uğursuz cəhd loqu
        if (!Auth::guard('admin')->attempt([
            'email' => $this->email,
            'password' => $this->password,
            'is_active' => true
        ], $this->remember)) {
            
            SystemLog::logLogin(
                "Uğursuz giriş cəhdi: {$this->email}",
                null,
                SystemLog::LEVEL_WARNING,
                ['email' => $this->email, 'ip' => request()->ip()]
            );
            
            $this->addError('email', 'Giriş məlumatları səhvdir.');
            return;
        }

        // Uğurlu giriş loqu
        $admin = Auth::guard('admin')->user();
        SystemLog::logLogin(
            "Admin uğurla daxil oldu: {$admin->name}",
            $admin->name,
            SystemLog::LEVEL_INFO,
            ['admin_id' => $admin->id, 'email' => $admin->email]
        );

        return redirect()->route('admin.dashboard');
    }

    public function render()
    {
        return view('livewire.admin-login');
    }
}