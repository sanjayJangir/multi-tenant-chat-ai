<?php

namespace App\Listeners;

use App\Events\TemplateUpdated;
use Illuminate\Support\Facades\Cache;

class InvalidateTemplateCache {
  public function handle(TemplateUpdated $event) {
    $key = "tenant:{$event->template->company_id}:templates";
    Cache::forget($key);
  }
}
