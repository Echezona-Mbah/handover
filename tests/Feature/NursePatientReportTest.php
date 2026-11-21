<?php

use App\Models\Hospital;
use App\Models\Nurses;
use App\Models\Patient;
use App\Models\Ward;
use Illuminate\Support\Facades\Hash;

test('nurses can save patient reports as ward drafts', function () {
    $hospital = Hospital::create(['name' => 'Patient report test hospital']);
    $ward = Ward::create([
        'name' => 'Patient report test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = Nurses::create([
        'full_name' => 'Patient report test nurse',
        'email' => 'patient.report.nurse@example.test',
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
    ]);
    $patient = Patient::create([
        'full_name' => 'Patient report test patient',
        'patient_number' => 'PRTEST0001',
        'email' => 'patient.report.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);

    $this->actingAs($nurse, 'nurse')
        ->from(route('nurse.show_patient', $patient->id))
        ->post(route('nurse.patient-reports.store', $patient), [
            'report_type' => 'daily_shift',
            'summary' => 'Patient is stable.',
        ])
        ->assertRedirect(route('nurse.show_patient', $patient->id))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nursing_reports', [
        'patient_id' => $patient->id,
        'ward_id' => $ward->id,
        'nurse_id' => $nurse->id,
        'summary' => 'Patient is stable.',
        'status' => 'draft',
    ]);
});
