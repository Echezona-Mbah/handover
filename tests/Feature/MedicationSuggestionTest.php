<?php

use App\Models\Hospital;
use App\Models\Medication;
use App\Models\Nurses;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;

test('nurse medication form uses a same-origin suggestion URL', function () {
    config(['app.url' => 'http://localhost']);
    $hospital = Hospital::create(['name' => 'Medication suggestion test hospital']);
    $nurse = Nurses::create([
        'full_name' => 'Medication suggestion nurse',
        'email' => 'medication.suggestion.nurse@example.test',
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
    ]);
    $patient = Patient::create([
        'hospital_id' => $hospital->id,
        'patient_number' => 'MED-SUGGESTION-001',
        'full_name' => 'Medication suggestion patient',
        'email' => 'medication.suggestion.patient@example.test',
    ]);

    $this->actingAs($nurse, 'nurse')
        ->get(route('nurse.patients.plan', $patient))
        ->assertOk()
        ->assertSee('data-suggestions-url="/nurse/medication-suggestions"', false)
        ->assertDontSee('data-suggestions-url="http://localhost/nurse/medication-suggestions"', false);
});

test('nurse medication suggestions return matching names from the same hospital', function () {
    $hospital = Hospital::create(['name' => 'Medication suggestion test hospital']);
    $otherHospital = Hospital::create(['name' => 'Other medication hospital']);
    $nurse = Nurses::create([
        'full_name' => 'Medication suggestion nurse',
        'email' => 'medication.suggestion.nurse@example.test',
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
    ]);
    $patient = Patient::create([
        'hospital_id' => $hospital->id,
        'patient_number' => 'MED-SUGGESTION-002',
        'full_name' => 'Medication suggestion patient',
        'email' => 'medication.suggestion.patient@example.test',
    ]);
    $otherPatient = Patient::create([
        'hospital_id' => $otherHospital->id,
        'patient_number' => 'MED-SUGGESTION-003',
        'full_name' => 'Other medication suggestion patient',
        'email' => 'other.medication.suggestion.patient@example.test',
    ]);
    Medication::create([
        'hospital_id' => $hospital->id,
        'patient_id' => $patient->id,
        'medication' => 'Paracetamol',
        'dosage' => '500 mg',
    ]);
    Medication::create([
        'hospital_id' => $otherHospital->id,
        'patient_id' => $otherPatient->id,
        'medication' => 'Paracetamol other hospital',
        'dosage' => '500 mg',
    ]);

    $this->actingAs($nurse, 'nurse')
        ->getJson(route('nurse.medication-suggestions', ['q' => 'para']))
        ->assertOk()
        ->assertExactJson(['Paracetamol']);
});
