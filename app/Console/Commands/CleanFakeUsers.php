<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CleanFakeUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clean-fake-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all fake/example users from database, keeping only real registered users and admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Cleaning fake users from database...');

        // Get count before deletion
        $totalUsers = User::count();
        $this->info("Total users before cleanup: {$totalUsers}");

        // Delete fake users (those with example.com, example.org, example.net emails)
        // Keep admin@gmail.com and any real registered users
        $deletedCount = User::where('email', 'like', '%@example.%')
            ->orWhere('email', 'admin2@example.com')
            ->orWhere('email', 'petugas@example.com')
            ->orWhere('email', 'petugas2@example.com')
            ->orWhere('email', 'john@example.com')
            ->orWhere('email', 'jane@example.com')
            ->orWhere('email', 'bob@example.com')
            ->orWhere('email', 'alice@example.com')
            ->orWhere('email', 'charlie@example.com')
            ->orWhere('email', 'jopan@gmail.com') // This seems to be a fake user too
            ->delete();

        $remainingUsers = User::count();
        $this->info("Deleted {$deletedCount} fake users");
        $this->info("Remaining users: {$remainingUsers}");

        $this->info('Fake users cleanup completed successfully!');
    }
}
