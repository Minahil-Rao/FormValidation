<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;      // add this
use App\Events\FormSubmitted;              // add this
use App\Listeners\HandleFormSubmit;        // add this

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register event here
        Event::listen(
            FormSubmitted::class,
            HandleFormSubmit::class
        );
    }
}