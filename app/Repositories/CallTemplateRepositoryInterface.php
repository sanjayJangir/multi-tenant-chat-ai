<?php

namespace App\Repositories;

use App\DTOs\CallTemplateData;
use App\Models\CallTemplate;

interface CallTemplateRepositoryInterface {
  public function all();
  public function find(int $id): ?CallTemplate;
  public function create(CallTemplateData $data): CallTemplate;
  public function update(CallTemplate $template, CallTemplateData $data): CallTemplate;
  public function delete(CallTemplate $template): bool;
}
