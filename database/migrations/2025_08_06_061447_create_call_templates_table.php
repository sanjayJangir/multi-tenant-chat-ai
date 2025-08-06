<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void {
    Schema::create('call_templates', function (Blueprint $table) {
      $table->id();
      $table->foreignId('company_id')->constrained()->onDelete('cascade');
      $table->string('name');
      $table->text('prompt');
      $table->boolean('is_active')->default(true);
      $table->timestamps();
      $table->softDeletes();
      $table->unique(['company_id', 'name']); // Prevent duplicate names per company
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void {
    Schema::dropIfExists('call_templates');
  }
};
