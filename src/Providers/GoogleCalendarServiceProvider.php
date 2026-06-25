<?php

namespace Foutraz\GoogleCalendar\Providers;

use Foutraz\GoogleCalendar\GoogleCalendarManager;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class GoogleCalendarServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__, 2).'/config/google-calendar.php',
            'google-calendar'
        );

        $this->app->singleton(GoogleCalendarManager::class, function ($app) {

            $config = $app['config']['google-calendar'];

            if (blank($config['endpoint'])) {
                throw new RuntimeException(
                    'No Google Calendar API endpoint was provided.'
                );
            }

            return new GoogleCalendarManager(
                $config['endpoint'],
                $config['token'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect_uri'],
            );
        });

        $this->app->alias(GoogleCalendarManager::class, 'google-calendar');
    }

    public function boot(): void
    {
        $this->publishes([
            dirname(__DIR__, 2).'/config/google-calendar.php' =>
                $this->app->configPath('google-calendar.php'),
        ], 'google-calendar-config');
    }
}
