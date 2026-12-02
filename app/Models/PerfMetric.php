<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfMetric extends Model
{
    protected $table = 'perf_metrics';

    protected $fillable = ['metric', 'owner', 'number', 'period'];

    protected $casts = ['number' => 'decimal:2'];
}
