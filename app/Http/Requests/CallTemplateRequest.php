<?php

namespace App\Http\Requests;

use App\DTOs\CallTemplateData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use HTMLPurifier;

class CallTemplateRequest extends FormRequest {
  public function authorize(): bool {
    return $this->user() !== null;
  }

  public function rules(): array {
    // Tenant context
    $companyId  = $this->user()->company_id;
    $templateId = $this->route('template'); // use the route parameter name

    // Base unique rule for name scoped to this tenant
    $uniqueRule = Rule::unique('call_templates')
      ->where(fn($query) => $query->where('company_id', $companyId));

    // If updating, ignore the current record
    if ($templateId) {
      $uniqueRule = $uniqueRule->ignore($templateId);
    }

    return [
      'name'      => ['required', 'string', $uniqueRule],
      'prompt'    => ['required', 'string'],
      'is_active' => ['sometimes', 'boolean'],
    ];
  }

  protected function passedValidation(): void {
    // Sanitize prompt server-side
    $purifier = new HTMLPurifier();
    $this->merge([
      'prompt' => $purifier->purify($this->input('prompt')),
    ]);
  }

  public function getDto(): CallTemplateData {
    // At this point, 'name' and 'prompt' are guaranteed non-null
    return new CallTemplateData(
      $this->input('name'),
      $this->input('prompt'),
      (bool) $this->input('is_active', true)
    );
  }
}
