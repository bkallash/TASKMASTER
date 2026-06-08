<?php

namespace App\Providers;

use App\Support\ProjectColorMap;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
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
        Auth::loginUsingId(1);

        $dashboardComposer = function ($view) {
            $user = Auth::user();

            $projects = $user ? $user->projects()->where('is_archived', false)->get() : collect();
            $tags = $user
                ? $user->tasks()->pluck('tags')->filter()->flatten()->unique()->values()
                : collect();

            $view->with([
                'projects' => $projects,
                'tags' => $tags,
                'projectColorMap' => ProjectColorMap::all(),
            ]);
        };

        View::composer(
            ['layouts.dashboard-layout', 'dashboard.*', 'components.sidebar'],
            $dashboardComposer
        );

        Blade::directive('dashboardStyles', function () {
            return "<?php echo view('partials.dashboard.base-styles')->render(); ?>";
        });

        Blade::directive('projectAccent', function (string $expression) {
            return "<?php echo e(\\App\\Support\\ProjectColorMap::hex($expression)); ?>";
        });
    }
}
