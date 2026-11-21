<?php

use App\Models\Hospital;
use App\Models\Nurses;
use App\Models\NursingProcessRecord;
use App\Models\Patient;
use App\Models\Ward;
use Illuminate\Support\Facades\Hash;

test('nurses can save and review all five nursing process steps for a patient', function () {
    $hospital = Hospital::create(['name' => 'Nursing process test hospital']);
    $ward = Ward::create([
        'name' => 'Nursing process test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = Nurses::create([
        'full_name' => 'Nursing process test nurse',
        'email' => 'nursing.process.test@example.test',
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'nursing_hierarchy_role' => 'ward_nurse',
    ]);
    $patient = Patient::create([
        'full_name' => 'Nursing process test patient',
        'patient_number' => 'NPTEST0001',
        'email' => 'nursing.process.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);

    $this->actingAs($nurse, 'nurse')
        ->post(route('nurse.nursing-process.store', $patient), [
            'assessment' => 'Patient reports pain.',
            'diagnosis' => 'NANDA reference: acute pain.',
            'intervention' => 'NIC reference: assess pain and provide prescribed comfort measures.',
            'outcome' => 'Patient reports pain at or below target within one hour.',
            'evaluation' => 'Reassessed after intervention; target met.',
        ])
        ->assertRedirect(route('nurse.show_patient', $patient))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nursing_process_records', [
        'patient_id' => $patient->id,
        'assessment' => 'Patient reports pain.',
        'diagnosis' => 'NANDA reference: acute pain.',
        'implementation' => 'NIC reference: assess pain and provide prescribed comfort measures.',
        'planning' => 'Patient reports pain at or below target within one hour.',
        'evaluation' => 'Reassessed after intervention; target met.',
    ]);

    $this->get(route('nurse.show_patient', $patient))
        ->assertOk()
        ->assertSee('Five-step nursing process quick guide')
        ->assertSee('NIC reference: assess pain and provide prescribed comfort measures.')
        ->assertSee('Patient reports pain at or below target within one hour.')
        ->assertSee('Evaluation');
});
