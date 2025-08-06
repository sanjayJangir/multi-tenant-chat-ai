<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase {
  // Feature tests for CRUD, tenancy, validation, cache, XSS
  public function test_xss_neutralization() {
    $xssPrompt = '<script>alert(1)</script>Safe';
    $data = ['name' => 'Test', 'prompt' => $xssPrompt, 'is_active' => true];
    $response = $this->actingAs($user)->postJson('/api/v1/templates', $data);
    $response->assertJsonMissing(['prompt' => $xssPrompt])
      ->assertJsonFragment(['prompt' => 'Safe']);
  }
}
