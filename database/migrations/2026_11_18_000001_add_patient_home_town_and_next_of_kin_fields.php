<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            if (! Schema::hasColumn('patients', 'home_town')) {
                $table->string('home_town')->nullable();
            }
            if (! Schema::hasColumn('patients', 'next_of_kin_name')) {
                $table->string('next_of_kin_name')->nullable();
            }
            if (! Schema::hasColumn('patients', 'next_of_kin_phone')) {
                $table->string('next_of_kin_phone', 30)->nullable();
            }
            if (! Schema::hasColumn('patients', 'next_of_kin_address')) {
                $table->string('next_of_kin_address')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['home_town', 'next_of_kin_name', 'next_of_kin_phone', 'next_of_kin_address'],
                fn (string $column) => Schema::hasColumn('patients', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
