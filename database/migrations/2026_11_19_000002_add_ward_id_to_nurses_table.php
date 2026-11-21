<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('nurses', 'ward_id')) {
            Schema::table('nurses', function (Blueprint $table) {
                $table->foreignId('ward_id')->nullable()->after('hospital_id')->constrained('wards')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('nurses', 'ward_id')) {
            Schema::table('nurses', function (Blueprint $table) {
                $table->dropConstrainedForeignId('ward_id');
            });
        }
    }
};
