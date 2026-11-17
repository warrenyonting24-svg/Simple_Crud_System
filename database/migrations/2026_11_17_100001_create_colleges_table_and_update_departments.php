<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create colleges table if not exists
        if (!Schema::hasTable('colleges')) {
            Schema::create('colleges', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('name')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Backfill colleges from existing distinct departments.college values
        if (Schema::hasTable('departments')) {
            $existingColleges = DB::table('departments')
                ->whereNotNull('college')
                ->pluck('college')
                ->unique();

            foreach ($existingColleges as $collegeName) {
                $trimmedName = trim($collegeName);
                if ($trimmedName !== '' && !DB::table('colleges')->where('name', $trimmedName)->exists()) {
                    // Derive an initial short code from the college name
                    $words = explode(' ', $trimmedName);
                    $code = '';
                    foreach ($words as $w) {
                        $cleanWord = preg_replace('/[^A-Za-z0-9]/', '', $w);
                        if (strlen($cleanWord) > 2 && !in_array(strtolower($cleanWord), ['and', 'the', 'for', 'of', 'in'])) {
                            $code .= strtoupper($cleanWord[0]);
                        }
                    }
                    if (empty($code)) {
                        $code = strtoupper(substr($trimmedName, 0, 4));
                    }

                    $baseCode = $code;
                    $counter = 1;
                    while (DB::table('colleges')->where('code', $code)->exists()) {
                        $code = $baseCode . $counter++;
                    }

                    DB::table('colleges')->insert([
                        'code' => $code,
                        'name' => $trimmedName,
                        'description' => $trimmedName,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // 3. Add name and college_id to departments table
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

            // 4. Backfill name and college_id in departments table
            DB::table('departments')->whereNull('name')->update([
                'name' => DB::raw('description')
            ]);

            $colleges = DB::table('colleges')->get();
            foreach ($colleges as $college) {
                DB::table('departments')
                    ->where('college', $college->name)
                    ->whereNull('college_id')
                    ->update(['college_id' => $college->id]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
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

        Schema::dropIfExists('colleges');
    }
};
