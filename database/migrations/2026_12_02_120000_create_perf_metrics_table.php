<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perf_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('metric');
            $table->string('owner');
            $table->decimal('number', 12, 2)->default(0);
            $table->string('period');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perf_metrics');
    }
};
