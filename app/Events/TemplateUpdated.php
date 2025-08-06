<?php

namespace App\Events;

use App\Models\CallTemplate;
use Illuminate\Foundation\Events\Dispatchable;

class TemplateUpdated {
  use Dispatchable;

  public function __construct(public CallTemplate $template, public string $action) {
  }
}
