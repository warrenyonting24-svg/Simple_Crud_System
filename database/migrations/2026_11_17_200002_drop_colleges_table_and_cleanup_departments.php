<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop foreign key and added columns from departments table
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                if (Schema::hasColumn('departments', 'college_id')) {
                    $table->dropForeign(['college_id']);
                    $table->dropColumn('college_id');
                }
                if (Schema::hasColumn('departments', 'name')) {
                    $table->dropColumn('name');
                }
            });
        }

        // 2. Drop colleges table safely
        Schema::dropIfExists('colleges');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('colleges')) {
            Schema::create('colleges', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                if (!Schema::hasColumn('departments', 'name')) {
                    $table->string('name')->nullable()->after('department_id');
                }
                if (!Schema::hasColumn('departments', 'college_id')) {
                    $table->foreignId('college_id')
                        ->nullable()
                        ->after('name')
                        ->constrained('colleges')
                        ->restrictOnDelete();
                }
            });
        }
    }
};
