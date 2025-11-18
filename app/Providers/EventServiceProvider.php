<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Document;
use App\Observers\DocumentObserver;

class EventServiceProvider extends ServiceProvider
{
    public function register() {}

    public function boot()
    {
        Document::observe(DocumentObserver::class);
    }
}
