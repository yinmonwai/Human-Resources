<?php

namespace App\Livewire; // Change from App\Http\Livewire

use Livewire\Component;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class BackupButton extends Component
{
    public $message = '';
    public $isLoading = false;

    public function backup()
    {
        $this->isLoading = true;
        $this->message = '';

        try {
            Artisan::call('backup:run', ['--only-db' => true]);
            $output = Artisan::output();
            $this->message = 'Database backup completed successfully! ' . $output;
        } catch (\Exception $e) {
            Log::error('Backup failed: ' . $e->getMessage());
            $this->message = 'Backup failed: ' . $e->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }

    public function render()
    {
        return view('livewire.backup-button');
    }
}