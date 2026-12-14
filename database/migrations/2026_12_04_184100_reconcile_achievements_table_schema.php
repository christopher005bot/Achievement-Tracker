<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = ['user_id', 'title', 'description', 'category', 'achieved_at'];
        $missingColumns = array_values(array_filter(
            $columns,
            fn (string $column): bool => ! Schema::hasColumn('achievements', $column)
        ));

        if ($missingColumns === []) {
            return;
        }

        Schema::table('achievements', function (Blueprint $table) use ($missingColumns): void {
            if (in_array('user_id', $missingColumns, true)) {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            }

            if (in_array('title', $missingColumns, true)) {
                $table->string('title', 150)->nullable();
            }

            if (in_array('description', $missingColumns, true)) {
                $table->text('description')->nullable();
            }

            if (in_array('category', $missingColumns, true)) {
                $table->string('category', 100)->nullable();
            }

            if (in_array('achieved_at', $missingColumns, true)) {
                $table->date('achieved_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Keep the columns because they may already be part of the original table schema.
    }
};
