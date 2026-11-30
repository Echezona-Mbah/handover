<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nursing_process_records', function (Blueprint $table) {
            $table->json('structured_data')->nullable();
        });

        Schema::create('nursing_process_drafts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospital_id')->nullable()->index();
            $table->unsignedBigInteger('ward_id')->nullable()->index();
            $table->unsignedBigInteger('patient_id')->index();
            $table->unsignedBigInteger('created_by_nurse_id')->nullable()->index();
            $table->unsignedBigInteger('updated_by_nurse_id')->nullable()->index();
            $table->unsignedBigInteger('completed_record_id')->nullable()->index();
            $table->string('status', 20)->default('draft')->index();
            $table->string('current_stage', 40)->default('assessment');
            $table->unsignedInteger('revision')->default(0);
            $table->json('data');
            $table->timestamps();
            $table->index(['patient_id', 'status', 'updated_at'], 'nursing_process_draft_lookup_index');
        });

        Schema::create('nursing_process_draft_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('draft_id');
            $table->unsignedBigInteger('nurse_id')->nullable()->index();
            $table->string('event_type', 30);
            $table->unsignedInteger('revision');
            $table->json('changed_sections')->nullable();
            $table->char('previous_hash', 64)->nullable();
            $table->char('event_hash', 64);
            $table->timestamp('created_at')->useCurrent();
            $table->foreign('draft_id')
                ->references('id')
                ->on('nursing_process_drafts')
                ->restrictOnDelete();
            $table->index(['draft_id', 'id'], 'nursing_process_draft_event_history_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nursing_process_draft_events');
        Schema::dropIfExists('nursing_process_drafts');
        Schema::table('nursing_process_records', function (Blueprint $table) {
            $table->dropColumn('structured_data');
        });
    }
};
