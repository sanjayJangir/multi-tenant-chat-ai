<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CallTemplateResource extends JsonResource {
  public function toArray($request) {
    return [
      'id' => $this->id,
      'company_id' => $this->company_id,
      'name' => $this->name,
      'prompt' => $this->prompt,
      'is_active' => $this->is_active,
      'created_at' => $this->created_at,
      'updated_at' => $this->updated_at,
    ];
  }
}
