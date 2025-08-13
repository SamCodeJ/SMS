<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register custom Blade directives for tooltips
        $this->registerTooltipDirectives();
    }

    /**
     * Register custom Blade directives for tooltip functionality.
     */
    private function registerTooltipDirectives(): void
    {
        // @tooltip directive for simple tooltips
        \Blade::directive('tooltip', function ($expression) {
            return "<?php echo 'data-tooltip=\"' . htmlspecialchars({$expression}) . '\"'; ?>";
        });

        // @tooltipAction directive for action-based tooltips
        \Blade::directive('tooltipAction', function ($expression) {
            $params = explode(',', str_replace(['(', ')', "'", '"'], '', $expression));
            $action = trim($params[0]);
            $context = isset($params[1]) ? trim($params[1]) : 'null';
            
            return "<?php echo 'data-tooltip=\"' . htmlspecialchars(\App\Helpers\TooltipHelper::action('{$action}', {$context})) . '\"'; ?>";
        });

        // @tooltipCrud directive for CRUD operations
        \Blade::directive('tooltipCrud', function ($expression) {
            $params = explode(',', str_replace(['(', ')', "'", '"'], '', $expression));
            $action = trim($params[0]);
            $resource = trim($params[1]);
            
            return "<?php echo 'data-tooltip=\"' . htmlspecialchars(\App\Helpers\TooltipHelper::crud('{$action}', '{$resource}')) . '\"'; ?>";
        });

        // @tooltipNav directive for navigation items
        \Blade::directive('tooltipNav', function ($expression) {
            return "<?php echo 'data-tooltip=\"' . htmlspecialchars(\App\Helpers\TooltipHelper::navigation({$expression})) . '\"'; ?>";
        });

        // @tooltipStatus directive for status indicators
        \Blade::directive('tooltipStatus', function ($expression) {
            return "<?php echo 'data-tooltip=\"' . htmlspecialchars(\App\Helpers\TooltipHelper::status({$expression})) . '\"'; ?>";
        });
    }
}
