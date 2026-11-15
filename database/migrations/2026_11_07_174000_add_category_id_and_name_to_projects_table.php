<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'title') && !Schema::hasColumn('projects', 'name')) {
                $table->renameColumn('title', 'name');
            }
            if (!Schema::hasColumn('projects', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
            }
            if (Schema::hasColumn('projects', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'category_id')) {
                $table->dropConstrainedForeignId('category_id');
            }
            if (Schema::hasColumn('projects', 'name')) {
                $table->renameColumn('name', 'title');
            }
        });
    }
};
