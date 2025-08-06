<?php

namespace App\Listeners;

use App\Events\TemplateUpdated;
use Illuminate\Support\Facades\Log;

class LogTemplateAudit {
  public function handle(TemplateUpdated $event) {
    Log::channel('template_audit')->info(json_encode([
      'template_id' => $event->template->id,
      'company_id' => $event->template->company_id,
      'action' => $event->action,
      'timestamp' => now(),
    ]));
  }
}
