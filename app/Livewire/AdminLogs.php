<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\SystemLog;
use Carbon\Carbon;

class AdminLogs extends Component
{
    use WithPagination;

    public $filterType = '';
    public $filterLevel = '';
    public $filterDate = '';
    public $search = '';
    public $perPage = 15;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        // Sistem başlatma loqu
        SystemLog::logSystem(
            'Log səhifəsi açıldı',
            SystemLog::LEVEL_INFO,
            ['admin' => auth('admin')->user()->name ?? 'Unknown']
        );
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterLevel()
    {
        $this->resetPage();
    }

    public function updatingFilterDate()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['filterType', 'filterLevel', 'filterDate', 'search']);
        $this->resetPage();
    }

    public function clearLogs()
    {
        SystemLog::logSystem(
            'Bütün loglar təmizləndi',
            SystemLog::LEVEL_WARNING,
            ['admin' => auth('admin')->user()->name, 'count' => SystemLog::count()]
        );

        SystemLog::truncate();

        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Loglar təmizləndi!'
        ]);
    }

    public function deleteLog($logId)
    {
        $log = SystemLog::find($logId);
        if ($log) {
            $log->delete();

            SystemLog::logSystem(
                "Log silindi: #{$logId}",
                SystemLog::LEVEL_INFO,
                ['admin' => auth('admin')->user()->name, 'deleted_log_id' => $logId]
            );
        }
    }

    public function generateTestLogs()
    {
        // Test logları yaradır
        SystemLog::logLogin('Test login uğurlu', auth('admin')->user()->name);
        SystemLog::logLogin('Test login uğursuz', null, SystemLog::LEVEL_WARNING);
        SystemLog::logSystem('Test sistem mesajı', SystemLog::LEVEL_INFO);
        SystemLog::logError('Test xəta mesajı', SystemLog::LEVEL_ERROR);
        SystemLog::logError('Test kritik xəta', SystemLog::LEVEL_CRITICAL);

        $this->dispatch('alert', [
            'type' => 'info',
            'message' => 'Test logları yaradıldı!'
        ]);
    }

    public function render()
    {
        $query = SystemLog::query()->orderBy('created_at', 'desc');

        // Filter tətbiqi
        if ($this->filterType) {
            $query->byType($this->filterType);
        }

        if ($this->filterLevel) {
            $query->byLevel($this->filterLevel);
        }

        if ($this->filterDate) {
            $date = Carbon::parse($this->filterDate);
            $query->whereDate('created_at', $date);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('message', 'like', '%' . $this->search . '%')
                    ->orWhere('admin_user', 'like', '%' . $this->search . '%')
                    ->orWhere('ip_address', 'like', '%' . $this->search . '%');
            });
        }

        $logs = $query->paginate($this->perPage);

        // Statistikalar
        $stats = [
            'total' => SystemLog::count(),
            'login' => SystemLog::byType('login')->count(),
            'system' => SystemLog::byType('system')->count(),
            'error' => SystemLog::byType('error')->count(),
            'today' => SystemLog::whereDate('created_at', today())->count(),
        ];

        return view('livewire.admin-logs', [
            'logs'  => $logs,
            'stats' => $stats,
            'title' => 'Sistem Logları'
        ]);
    }
}
