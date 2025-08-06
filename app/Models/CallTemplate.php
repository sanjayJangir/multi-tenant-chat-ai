<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class CallTemplate extends Model {
  use Notifiable, SoftDeletes;

  protected $fillable = [
    'company_id',
    'name',
    'prompt',
    'is_active',
  ];

  protected $casts = [
    'is_active' => 'boolean',
  ];

  protected static function booted() {
    static::addGlobalScope('company', function (Builder $builder) {
      if ($user = auth()->user()) {
        $builder->where('company_id', $user->company_id);
      }
    });
  }
}
