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
        if (Schema::hasTable('departments')) {
            Schema::table('departments', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('departments', 'created_at')) {
                    $columnsToDrop[] = 'created_at';
                }
                if (Schema::hasColumn('departments', 'updated_at')) {
                    $columnsToDrop[] = 'updated_at';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }

        if (Schema::hasTable('students')) {
            Schema::table('students', function (Blueprint $table) {
                $columnsToDrop = [];
                if (Schema::hasColumn('students', 'created_at')) {
                    $columnsToDrop[] = 'created_at';
                }
                if (Schema::hasColumn('students', 'updated_at')) {
                    $columnsToDrop[] = 'updated_at';
                }
                if (!empty($columnsToDrop)) {
                    $table->dropColumn($columnsToDrop);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('departments')) {
            if (!Schema::hasColumn('departments', 'created_at') && !Schema::hasColumn('departments', 'updated_at')) {
                Schema::table('departments', function (Blueprint $table) {
                    $table->timestamps();
                });
            }
        }

        if (Schema::hasTable('students')) {
            if (!Schema::hasColumn('students', 'created_at') && !Schema::hasColumn('students', 'updated_at')) {
                Schema::table('students', function (Blueprint $table) {
                    $table->timestamps();
                });
            }
        }
    }
};

