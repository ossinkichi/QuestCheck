<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {

        $name = Str::studly($this->argument('name'));

        $directory = app_path('Services');
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $path = $directory . '/' . $name . '.php';

        if (File::exists($path)) {
            $this->error("O service {$name} já existe.");
            return 1;
        }

        $content = <<<PHP
            <?php

                namespace App\Services;

                class {$name}
                {
                    //
                }
            PHP;

        File::put($path, $content);
        $this->info("Service {$name} criado com sucesso!");
        return 0;
    }
}
