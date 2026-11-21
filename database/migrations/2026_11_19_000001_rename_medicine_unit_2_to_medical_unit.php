<?php

use App\Models\NurseDepartment;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $department = NurseDepartment::where('name', 'Medicine Unit 2')->first();

        if ($department && ! NurseDepartment::where('name', 'Medical Unit')->exists()) {
            $department->update(['name' => 'Medical Unit']);
        }
    }

    public function down(): void
    {
        $department = NurseDepartment::where('name', 'Medical Unit')->first();

        if ($department && ! NurseDepartment::where('name', 'Medicine Unit 2')->exists()) {
            $department->update(['name' => 'Medicine Unit 2']);
        }
    }
};
