<?php

namespace App\Console\Commands\Basic;

use Illuminate\Console\Command;

/** Lệnh cài đặt cơ bản: liên kết storage công khai và chạy migration. */
class InstallCommand extends Command
{
    protected $signature = 'app:install';

    protected $description = 'Install app';

    public function handle()
    {
        $this->call('storage:link');
        $this->call('migrate');

        return self::SUCCESS;
    }
}
