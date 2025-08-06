<?php

namespace App\Repositories;

use App\DTOs\CallTemplateData;
use App\Models\CallTemplate;

use Auth;

class EloquentCallTemplateRepository implements CallTemplateRepositoryInterface {
  public function all() {
    return CallTemplate::all();
  }

  public function find(int $id): ?CallTemplate {
    return CallTemplate::find($id);
  }

  public function create(CallTemplateData $data): CallTemplate {
    return CallTemplate::create([
      'company_id' => auth()->user()->company_id,
      'name' => $data->name,
      'prompt' => $data->prompt,
      'is_active' => $data->isActive,
    ]);
  }

  public function update(CallTemplate $template, CallTemplateData $data): CallTemplate {
    $template->update([
      'name' => $data->name,
      'prompt' => $data->prompt,
      'is_active' => $data->isActive,
    ]);
    return $template;
  }

  public function delete(CallTemplate $template): bool {
    return $template->delete();
  }
}
