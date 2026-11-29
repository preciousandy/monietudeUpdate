<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Artisan;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class FixStorageLink extends Component
{
    use LivewireAlert;

    public $buttonText = 'Fix Storage Link';
    public $buttonClass = '';

    public function mount($buttonText = 'Fix Storage Link', $buttonClass = '')
    {
        $this->buttonText = $buttonText;
        $this->buttonClass = $buttonClass;
    }

    public function fixLink()
    {
        try {
            $linkPath = public_path('storage');
            $targetPath = storage_path('app/public');

            // Ensure target storage directory exists
            if (!file_exists($targetPath)) {
                mkdir($targetPath, 0755, true);
            }

            // Remove existing link or file if it exists or is broken
            if (file_exists($linkPath) || is_link($linkPath)) {
                @unlink($linkPath);
            }

            // Run Artisan storage:link
            Artisan::call('storage:link');

            // Fallback manual symlink if artisan skipped or didn't create
            if (!file_exists($linkPath) && function_exists('symlink')) {
                @symlink($targetPath, $linkPath);
            }

            $this->alert('success', 'Public storage link created successfully! Broken image and document links have been repaired.');
        } catch (\Throwable $e) {
            $this->alert('error', 'Failed to link storage: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.fix-storage-link');
    }
}
