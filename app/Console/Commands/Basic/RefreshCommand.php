<?php

namespace App\Console\Commands\Basic;

use Illuminate\Console\Command;

/** Làm mới toàn bộ database bằng migrate:fresh và seed; chỉ cho môi trường không production. */
class RefreshCommand extends Command
{
    protected $signature = 'app:refresh';

    protected $description = 'Refresh app';

    public function handle()
    {
        if (app()->isProduction()) {
            return self::FAILURE;
        }

//        \Storage::deleteDirectory('images/comments');

        $this->call('migrate:fresh', [
            '--seed' => true,
        ]);
    }
}
