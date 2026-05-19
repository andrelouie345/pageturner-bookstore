<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_monitoring', function (Blueprint $table) {
            $table->id();
            $table->string('status');
            $table->string('storage_disk');
            $table->unsignedBigInteger('backup_size')->nullable();
            $table->string('backup_path')->nullable();
            $table->json('details')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
            $table->index('status');
            $table->index('executed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_monitoring');
    }
};
