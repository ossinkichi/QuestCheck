<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeDTO extends Command
{
    protected $signature = 'make:dto {name}';
    protected $description = 'Create a new DTO class';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = \str_replace('\\', '/', $this->argument('name'));
        $parts = \explode('/', $name);

        if ($name === '' || \in_array('..', $parts, true)) {
            $this->error("Nome ou caminho inválido.");
            return Command::FAILURE;
        }

        $className = Str::studly(\array_pop($parts));

        $folders = \array_map(
            fn($parts) => Str::studly($parts),
            $parts
        );

        $nameSpace = 'App\\DTOs';

        if (!empty($folders)) {
            $nameSpace .= '\\' . \implode('\\', $folders);
        }

        $directory = app_path('DTOs/');

        if (!empty($folders)) {
            $directory .= \DIRECTORY_SEPARATOR . \implode(\DIRECTORY_SEPARATOR, $folders);
        }

        File::ensureDirectoryExists($directory);
        $path = "{$directory}/{$className}.php";

        if (File::exists($path)) {
            $this->error('DTO já existe!');
            return command::FAILURE;
        }

        // Processa os campos: name:string → public string $name
        $content = <<<PHP
                        <?php

                            namespace {$nameSpace};

                            class {$className}
                            {
                                public function __construct(
                                ) {}
                            }
                        PHP;

        File::put($path, $content);
        $this->info("DTO {$name} criado com sucesso");
        return Command::SUCCESS;
    }
}
