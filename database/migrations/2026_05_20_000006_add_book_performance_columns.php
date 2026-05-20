<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'format')) {
                $table->string('format', 32)->default('Paperback')->after('author');
            }

            if (!Schema::hasColumn('books', 'publisher')) {
                $table->string('publisher')->nullable()->after('format');
            }

            if (!Schema::hasColumn('books', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('price');
            }

            if (!Schema::hasColumn('books', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('published_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('books', 'published_at')) {
                $table->dropColumn('published_at');
            }
            if (Schema::hasColumn('books', 'publisher')) {
                $table->dropColumn('publisher');
            }
            if (Schema::hasColumn('books', 'format')) {
                $table->dropColumn('format');
            }
        });
    }
};
