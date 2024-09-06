<?php

namespace Concept24\Modules\Providers;

use Illuminate\Support\ServiceProvider;

class GeneratorServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the provided services.
     */
    public function boot()
    {
        //
    }

    /**
     * Register the provided services.
     */
    public function register()
    {
        $generators = [
            'command.make.module'            => \modules\src\Console\Generators\MakeModuleCommand::class,
            'command.make.module.controller' => \Concept24\Modules\Console\Generators\MakeControllerCommand::class,
            'command.make.module.middleware' => \modules\src\Console\Generators\MakeMiddlewareCommand::class,
            'command.make.module.migration'  => \Concept24\Modules\Console\Generators\MakeMigrationCommand::class,
            'command.make.module.model'      => \Concept24\Modules\Console\Generators\MakeModelCommand::class,
            'command.make.module.policy'     => \Concept24\Modules\Console\Generators\MakePolicyCommand::class,
            'command.make.module.provider'   => \Concept24\Modules\Console\Generators\MakeProviderCommand::class,
            'command.make.module.request'    => \modules\src\Console\Generators\MakeRequestCommand::class,
            'command.make.module.seeder'     => \Concept24\Modules\Console\Generators\MakeSeederCommand::class,
            'command.make.module.test'       => \modules\src\Console\Generators\MakeTestCommand::class,
            'command.make.module.job'        => \Concept24\Modules\Console\Generators\MakeJobCommand::class,
        ];

        foreach ($generators as $slug => $class) {
            $this->app->singleton($slug, function ($app) use ($slug, $class) {
                return $app[$class];
            });

            $this->commands($slug);
        }
    }
}
