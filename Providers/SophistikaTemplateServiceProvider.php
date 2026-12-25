<?php

namespace Templates\Sophistika\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class SophistikaTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Sophistika';

    protected string $moduleNameLower = 'sophistika';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
