<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class MakeService extends Command
{
    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tạo một Service mới trong thư mục app/Services';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $name = $this->argument('name');
        $path = app_path("Services/{$name}.php");

        if (file_exists($path)) {
            $this->error('Service đã tồn tại!');
            return;
        }

        $stub = <<<EOT
        <?php

        namespace App\Services;

        class {$name}
        {
            public function __construct()
            {
                // Khởi tạo Service
            }
        }
        EOT;

        (new Filesystem)->ensureDirectoryExists(app_path('Services'));
        file_put_contents($path, $stub);
        
        $this->info("Service {$name} đã được tạo thành công!");
    }
}
