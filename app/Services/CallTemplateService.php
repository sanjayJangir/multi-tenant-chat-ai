<?php

namespace App\Services;

use App\DTOs\CallTemplateData;
use App\Models\CallTemplate;
use App\Repositories\CallTemplateRepositoryInterface;

class CallTemplateService {
  public function __construct(private CallTemplateRepositoryInterface $repo) {
  }

  public function getAllTemplates() {
    return $this->repo->all();
  }

  public function getTemplate(int $id) {
    return $this->repo->find($id);
  }

  public function createTemplate(CallTemplateData $data) {
    return $this->repo->create($data);
  }

  public function updateTemplate(CallTemplate $template, CallTemplateData $data) {
    return $this->repo->update($template, $data);
  }

  public function deleteTemplate(CallTemplate $template) {
    return $this->repo->delete($template);
  }
}
