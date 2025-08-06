<?php


namespace App\DTOs;

class CallTemplateData {
  public function __construct(
    public readonly string $name,
    public readonly string $prompt,
    public readonly bool $isActive
  ) {
  }
}
