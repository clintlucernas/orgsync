<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        // Ensure PHP default timezone follows the app config (Asia/Manila)
        date_default_timezone_set(config('app.timezone'));

        // Set Carbon locale
        Carbon::setLocale(config('app.locale', 'en'));

        // Add a simple Carbon macro to format times in Philippine time using 12-hour clock
        Carbon::macro('toPhFormat', function ($format = 'h:i A, F j, Y') {
            /** @var Carbon $this */
            return $this->copy()->setTimezone(config('app.timezone'))->format($format);
        });

        // Optional Blade directive for quick formatting in views: @phptime($model->created_at)
        Blade::directive('phptime', function ($expression) {
            return "<?php echo (\Illuminate\Support\Facades\Date::parse($expression))->setTimezone(config('app.timezone'))->format('h:i A, F j, Y'); ?>";
        });

        // Share maintenance mode status with all views
        View::composer('*', function ($view) {
            try {
                $maintenanceMode = \App\Models\SystemSetting::isMaintenanceMode();
                $maintenanceMessage = \App\Models\SystemSetting::getMaintenanceMessage();
            } catch (\Exception $e) {
                $maintenanceMode = false;
                $maintenanceMessage = '';
            }
            
            $view->with('globalMaintenanceMode', $maintenanceMode);
            $view->with('globalMaintenanceMessage', $maintenanceMessage);
        });
    }
}
