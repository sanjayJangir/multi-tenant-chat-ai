<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalSpeechmaticsTest extends TestCase {
  /**
   * A basic test example.
   */

  public function test_speechmatics_call_mock() {
    Http::fake([
      'api.speechmatics.com/*' => Http::response(['status' => 'ok'], 200),
    ]);
  }
}
