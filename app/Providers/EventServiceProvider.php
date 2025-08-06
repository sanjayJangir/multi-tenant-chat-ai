<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider {

  protected $listen = [
    \App\Events\TemplateUpdated::class => [
      \App\Listeners\LogTemplateAudit::class,
      \App\Listeners\InvalidateTemplateCache::class,
    ],
  ];

  /**
   * Register services.
   */
  public function register(): void {
    //
  }

  /**
   * Bootstrap services.
   */
  public function boot(): void {
    //
  }
}
