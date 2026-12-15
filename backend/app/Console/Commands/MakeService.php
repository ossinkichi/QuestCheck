<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeService extends Command
{
    protected $signature = 'make:service {name}';
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {

        $name = Str::studly($this->argument('name'));
        $directory = app_path('Services/');

        if ($name === '') {
            $this->error("Nome ou caminho inválido.");
            return Command::FAILURE;
        }

        File::ensureDirectoryExists($directory);

        $path = "{$directory}/{$name}.php";

        if (File::exists($path)) {
            $this->error("O service {$name} já existe.");
            return Command::FAILURE;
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
        return Command::SUCCESS;
    }
}
