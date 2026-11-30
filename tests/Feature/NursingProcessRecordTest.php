<?php

use App\Models\Hospital;
use App\Models\Nurses;
use App\Models\NursingProcessDraft;
use App\Models\NursingProcessDraftEvent;
use App\Models\NursingProcessRecord;
use App\Models\Patient;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Support\Facades\Hash;

function validNursingProcessTestData(): array
{
    return [
        'assessment' => [
            'patient_information' => [
                'assessment_type' => ['Admission'],
                'information_source' => ['Patient'],
                'information_reliability' => 'Reliable',
                'assessment_date' => '2026-11-27',
            ],
            'presenting_complaints' => [
                'complaints' => ['Pain', 'Other'],
                'complaints_other' => 'Poor sleep',
                'complaint_details' => 'Pain began this morning; patient describes it as moderate.',
            ],
            'history_presenting_illness' => [
                'onset' => 'Other',
                'onset_other' => 'Slow onset over several days.',
            ],
            'general_physical_assessment' => [
                'appearance' => ['Ill-looking'],
                'consciousness' => ['Alert'],
            ],
        ],
        'diagnosis' => [
            'diagnosis_details' => [
                'diagnosis_type' => 'Actual nursing diagnosis',
                'diagnoses' => ['Acute pain'],
                'related_factors' => 'Recent injury reported by patient.',
                'supporting_findings' => 'Patient reports moderate pain.',
                'priority' => 'High',
            ],
        ],
        'intervention' => [
            'planned_interventions' => [
                'interventions' => ['Monitoring and observation'],
                'intervention_details' => 'Assess pain and provide prescribed comfort measures.',
                'implementation_status' => 'Completed',
            ],
        ],
        'outcome' => [
            'expected_outcomes' => [
                'goals' => ['Pain reduction'],
                'timeframe' => 'Within 1 hour',
                'specific_outcome' => 'Patient reports reduced pain.',
                'measurable_indicator' => 'Pain score at or below patient-agreed target.',
            ],
        ],
        'evaluation' => [
            'evaluation_review' => [
                'goal_achievement' => 'Goal partially achieved',
                'clinical_response' => 'Improved',
                'progress_summary' => 'Patient reports some improvement after reassessment.',
            ],
        ],
    ];
}

function createNursingProcessTestNurse(Hospital $hospital, Ward $ward, string $email, string $name): Nurses
{
    return Nurses::create([
        'full_name' => $name,
        'email' => $email,
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'nursing_hierarchy_role' => 'ward_nurse',
    ]);
}

test('nurses can continue a shared structured nursing care-plan draft and complete it', function () {
    $hospital = Hospital::create(['name' => 'Nursing process test hospital']);
    $ward = Ward::create([
        'name' => 'Nursing process test ward',
        'hospital_id' => $hospital->id,
    ]);
    $firstNurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.first@example.test',
        'First test nurse',
    );
    $secondNurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.second@example.test',
        'Second test nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Nursing process test patient',
        'patient_number' => 'NPTEST0001',
        'email' => 'nursing.process.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $firstNurse->id,
        'ward_id' => $ward->id,
    ]);

    $legacyRecord = NursingProcessRecord::create([
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'patient_id' => $patient->id,
        'nurse_id' => $firstNurse->id,
        'assessment' => 'Older assessment record',
        'diagnosis' => 'Older diagnosis',
        'implementation' => 'Older intervention',
        'planning' => 'Older outcome',
        'evaluation' => 'Older evaluation',
    ]);

    $this->actingAs($firstNurse, 'nurse')
        ->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('Assessment')
        ->assertSee('Nursing diagnosis')
        ->assertSee('Intervention')
        ->assertSee('Outcome')
        ->assertSee('Evaluation')
        ->assertSee('Respiratory diagnoses')
        ->assertSee('Fluid and electrolyte diagnoses')
        ->assertSee('Medication-related nursing care')
        ->assertSee('Escalation, discharge, and continuity')
        ->assertSee('Short-term goal timeframe')
        ->assertSee('Long-term goal timeframe')
        ->assertSee('Presenting complaints')
        ->assertSee('General physical assessment')
        ->assertSee('Save and continue')
        ->assertDontSee('nursing-medical-terms.json')
        ->assertDontSee('aria-autocomplete="list"', false);

    $data = validNursingProcessTestData();

    $this->postJson(route('nurse.nursing-process.draft', $patient), [
        'revision' => null,
        'current_stage' => 'intervention',
        'data' => $data,
    ])->assertOk()
        ->assertJsonPath('revision', 1);

    $draft = NursingProcessDraft::where('patient_id', $patient->id)->where('status', 'draft')->firstOrFail();
    expect($draft->data['assessment']['patient_information']['assessment_type'])->toBe(['Admission']);
    expect($draft->current_stage)->toBe('intervention');

    $this->actingAs($secondNurse, 'nurse')
        ->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('shared draft')
        ->assertSee('Poor sleep')
        ->assertSee('Second test nurse')
        ->assertSee('Admission')
        ->assertSee('name="data[assessment][patient_information][assessment_type][]" value="Admission" checked', false)
        ->assertSee('name="data[assessment][presenting_complaints][complaints_other]" value="Poor sleep"', false)
        ->assertSee('name="data[assessment][history_presenting_illness][onset]"', false)
        ->assertSee('<option value="Other" selected', false)
        ->assertSee('name="data[assessment][history_presenting_illness][onset_other]" value="Slow onset over several days."', false)
        ->assertSee('Pain began this morning; patient describes it as moderate.');

    $data['assessment']['patient_information']['condition_change_details'] = 'Symptoms improved after the initial intervention.';
    $this->postJson(route('nurse.nursing-process.draft', $patient), [
        'revision' => 1,
        'current_stage' => 'evaluation',
        'data' => $data,
    ])->assertOk()
        ->assertJsonPath('revision', 2);

    $this->actingAs($secondNurse, 'nurse')
        ->post(route('nurse.nursing-process.store', $patient), [
            'revision' => 2,
            'save_as_draft' => '',
            'data_json' => json_encode($data, JSON_THROW_ON_ERROR),
        ])
        ->assertRedirect(route('nurse.show_patient', $patient))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nursing_process_records', [
        'id' => $legacyRecord->id,
        'assessment' => 'Older assessment record',
        'planning' => 'Older outcome',
    ]);
    $this->assertDatabaseHas('nursing_process_records', [
        'patient_id' => $patient->id,
        'nurse_id' => $secondNurse->id,
        'implementation' => 'Select planned nursing interventions: Monitoring and observation'."\n".'Specific planned and performed nursing actions: Assess pain and provide prescribed comfort measures.'."\n".'Intervention status: Completed',
        'planning' => 'Select expected outcomes: Pain reduction'."\n".'Target timeframe: Within 1 hour'."\n".'Specific outcome (what should improve?): Patient reports reduced pain.'."\n".'Measurable indicator / target: Pain score at or below patient-agreed target.',
    ]);

    $completedRecord = NursingProcessRecord::where('patient_id', $patient->id)->whereNotNull('structured_data')->firstOrFail();
    expect($completedRecord->structured_data['assessment']['presenting_complaints']['complaints_other'])->toBe('Poor sleep');
    expect($completedRecord->structured_data['intervention']['planned_interventions']['intervention_details'])
        ->toBe('Assess pain and provide prescribed comfort measures.');
    expect($completedRecord->structured_data['outcome']['expected_outcomes']['specific_outcome'])
        ->toBe('Patient reports reduced pain.');

    $draft->refresh();
    expect($draft->status)->toBe('completed')
        ->and($draft->completed_record_id)->toBe($completedRecord->id);

    $events = NursingProcessDraftEvent::where('draft_id', $draft->id)->orderBy('id')->get();
    expect($events)->toHaveCount(3)
        ->and($events[0]->event_type)->toBe('created')
        ->and($events[1]->nurse_id)->toBe($secondNurse->id)
        ->and($events[2]->event_type)->toBe('completed')
        ->and($events[1]->previous_hash)->toBe($events[0]->event_hash)
        ->and($events[2]->previous_hash)->toBe($events[1]->event_hash);

    $this->get(route('nurse.show_patient', $patient))
        ->assertOk()
        ->assertSee('Nursing care plan')
        ->assertSee('Older assessment record')
        ->assertSee('Assess pain and provide prescribed comfort measures.')
        ->assertSee('Review selected options and saved details')
        ->assertSee('<details class="border rounded-3 mb-2">', false)
        ->assertDontSee('<details class="border rounded-3 mb-2" open>', false)
        ->assertSee('Poor sleep')
        ->assertSee('Pain reduction');

    $this->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('Review previously saved care plan')
        ->assertSee('Admission')
        ->assertSee('Poor sleep')
        ->assertSee('Pain reduction');
});

test('nursing admins can review patient details, selected care-plan options, and an active draft', function () {
    $hospital = Hospital::create(['name' => 'Nursing admin detail test hospital']);
    $unitHead = User::factory()->create([
        'hospital_id' => $hospital->id,
        'nursing_hierarchy_role' => 'unit_head',
    ]);
    $ward = Ward::create([
        'name' => 'Nursing admin detail test ward',
        'hospital_id' => $hospital->id,
        'unit_head_id' => $unitHead->id,
    ]);
    $nurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.admin@example.test',
        'Admin detail test nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Nursing admin detail patient',
        'patient_number' => 'NPTEST0005',
        'email' => 'nursing.process.admin.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
        'blood_group' => 'O+',
        'sugar_level' => '5.2',
    ]);
    NursingProcessRecord::create([
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'patient_id' => $patient->id,
        'nurse_id' => $nurse->id,
        'assessment' => 'Assessment text',
        'diagnosis' => 'Diagnosis text',
        'implementation' => 'Intervention text',
        'planning' => 'Outcome text',
        'evaluation' => 'Evaluation text',
        'structured_data' => validNursingProcessTestData(),
    ]);
    NursingProcessDraft::create([
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'patient_id' => $patient->id,
        'created_by_nurse_id' => $nurse->id,
        'updated_by_nurse_id' => $nurse->id,
        'status' => 'draft',
        'current_stage' => 'assessment',
        'revision' => 1,
        'data' => [
            'assessment' => [
                'patient_information' => [
                    'assessment_type' => ['Routine'],
                ],
            ],
        ],
    ]);

    $this->actingAs($unitHead)
        ->get(route('admin.nursing.patients.show', $patient))
        ->assertOk()
        ->assertSee('Nursing admin detail patient')
        ->assertSee('Sugar level:')
        ->assertSee('5.2')
        ->assertSee('Shared draft in progress')
        ->assertSee('Routine')
        ->assertSee('Pain')
        ->assertSee('Other')
        ->assertSee('checked disabled', false)
        ->assertSee('Poor sleep')
        ->assertSee('Pain reduction')
        ->assertSee('Patient reports some improvement after reassessment.');
});

test('a stale nurse draft cannot overwrite newer shared progress', function () {
    $hospital = Hospital::create(['name' => 'Draft concurrency test hospital']);
    $ward = Ward::create([
        'name' => 'Draft concurrency test ward',
        'hospital_id' => $hospital->id,
    ]);
    $firstNurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.lock.first@example.test',
        'First lock nurse',
    );
    $secondNurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.lock.second@example.test',
        'Second lock nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Draft concurrency test patient',
        'patient_number' => 'NPTEST0002',
        'email' => 'nursing.process.lock.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $firstNurse->id,
        'ward_id' => $ward->id,
    ]);
    $data = validNursingProcessTestData();

    $this->actingAs($firstNurse, 'nurse')
        ->postJson(route('nurse.nursing-process.draft', $patient), [
            'revision' => null,
            'current_stage' => 'assessment',
            'data' => $data,
        ])->assertOk();

    $this->actingAs($secondNurse, 'nurse')
        ->postJson(route('nurse.nursing-process.draft', $patient), [
            'revision' => 0,
            'current_stage' => 'diagnosis',
            'data' => $data,
        ])->assertStatus(409);

    expect(NursingProcessDraft::where('patient_id', $patient->id)->where('status', 'draft')->value('revision'))->toBe(1);
});

test('nurses can edit and update an existing saved care plan', function () {
    $hospital = Hospital::create(['name' => 'Edit nursing plan test hospital']);
    $ward = Ward::create([
        'name' => 'Edit nursing plan test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.edit@example.test',
        'Edit test nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Edit nursing plan patient',
        'patient_number' => 'NPTEST0007',
        'email' => 'nursing.process.edit.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);
    $data = validNursingProcessTestData();
    $data['assessment']['patient_information']['assessment_type'] = 'Admission';
    $record = NursingProcessRecord::create([
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
        'patient_id' => $patient->id,
        'nurse_id' => $nurse->id,
        'assessment' => 'Initial assessment',
        'diagnosis' => 'Initial diagnosis',
        'implementation' => 'Initial intervention',
        'planning' => 'Initial outcome',
        'evaluation' => 'Initial evaluation',
        'structured_data' => $data,
    ]);

    $this->actingAs($nurse, 'nurse')
        ->get(route('nurse.show_patient', $patient))
        ->assertOk()
        ->assertSee('Edit care plan')
        ->assertSee('Review selected options and saved details')
        ->assertDontSee('<details class="border rounded-3 mb-2" open>', false)
        ->assertSee(route('nurse.nursing-process.edit', [$patient, $record]), false);

    $this->get(route('nurse.nursing-process.edit', [$patient, $record]))
        ->assertOk()
        ->assertSee('Edit saved nursing care plan')
        ->assertSee('value="Admission" checked', false)
        ->assertSee('Pain began this morning; patient describes it as moderate.')
        ->assertSee('Save changes')
        ->assertDontSee('data-save-as-draft="1"', false);

    $data['assessment']['patient_information']['assessment_type'] = ['Routine'];
    $data['outcome']['expected_outcomes']['specific_outcome'] = 'Pain is controlled after treatment.';

    $this->put(route('nurse.nursing-process.update', [$patient, $record]), [
        'data' => $data,
        'data_json' => '{}',
    ])->assertRedirect(route('nurse.show_patient', $patient))
        ->assertSessionHas('success', 'Nursing care plan updated successfully.');

    $record->refresh();
    expect($record->structured_data['assessment']['patient_information']['assessment_type'])->toBe(['Routine'])
        ->and($record->structured_data['outcome']['expected_outcomes']['specific_outcome'])->toBe('Pain is controlled after treatment.')
        ->and(NursingProcessRecord::where('patient_id', $patient->id)->count())->toBe(1);

    $this->get(route('nurse.nursing-process.edit', [$patient, $record]))
        ->assertOk()
        ->assertSee('value="Routine" checked', false)
        ->assertSee('Pain is controlled after treatment.');
});

test('unfinished care plan saves as a resumable draft when the nurse selects save care plan', function () {
    $hospital = Hospital::create(['name' => 'Checkbox care-plan test hospital']);
    $ward = Ward::create([
        'name' => 'Checkbox care-plan test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.checkbox@example.test',
        'Checkbox test nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Checkbox care-plan patient',
        'patient_number' => 'NPTEST0003',
        'email' => 'nursing.process.checkbox.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);
    $data = validNursingProcessTestData();
    $data['assessment']['patient_information']['assessment_type'] = ['Routine'];
    unset($data['evaluation']);

    $this->actingAs($nurse, 'nurse')
        ->postJson(route('nurse.nursing-process.draft', $patient), [
            'revision' => null,
            'current_stage' => 'assessment',
            'data' => $data,
        ])->assertOk()
        ->assertJsonPath('revision', 1);

    $this->post(route('nurse.nursing-process.store', $patient), [
        'revision' => 1,
        'data' => $data,
        'data_json' => '{}',
    ])->assertRedirect(route('nurse.nursing-process.create', $patient))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Your unfinished nursing care plan was saved. Your answers are shown below and will be available when you return.');

    $draft = NursingProcessDraft::where('patient_id', $patient->id)->firstOrFail();
    expect($draft->status)->toBe('draft')
        ->and($draft->revision)->toBe(2)
        ->and($draft->data['assessment']['patient_information']['assessment_type'])->toBe(['Routine'])
        ->and($draft->data['assessment']['presenting_complaints']['complaints'])->toBe(['Pain', 'Other'])
        ->and($draft->data['diagnosis']['diagnosis_details']['diagnoses'])->toBe(['Acute pain'])
        ->and($draft->data['intervention']['planned_interventions']['interventions'])->toBe(['Monitoring and observation'])
        ->and($draft->data['outcome']['expected_outcomes']['goals'])->toBe(['Pain reduction'])
        ->and(NursingProcessRecord::where('patient_id', $patient->id)->exists())->toBeFalse();

    $this->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('Your unfinished nursing care plan was saved.', false)
        ->assertSee('Your saved answers', false)
        ->assertSee('<summary class="p-3 fw-semibold">Assessment</summary>', false)
        ->assertSee('value="Routine" checked', false)
        ->assertSee('value="Pain" selected', false)
        ->assertSee('value="Acute pain" checked', false)
        ->assertSee('Monitoring and observation')
        ->assertSee('Pain reduction')
        ->assertSee('Patient reports reduced pain.');

    $this->get(route('nurse.show_patient', $patient))
        ->assertOk()
        ->assertSee('Review answers saved in this draft')
        ->assertSee('Pain reduction');

    $this->actingAs($nurse, 'nurse')
        ->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('value="Routine" checked', false)
        ->assertSee('value="Pain" selected', false)
        ->assertSee('value="Acute pain" checked', false)
        ->assertSee('data-save-as-draft="1"', false);
});

test('save draft form submits selected fields directly without relying on autosave', function () {
    $hospital = Hospital::create(['name' => 'Native draft submit test hospital']);
    $ward = Ward::create([
        'name' => 'Native draft submit test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.native-submit@example.test',
        'Native submit test nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Native draft submit patient',
        'patient_number' => 'NPTEST0006',
        'email' => 'nursing.process.native-submit.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);
    $formData = validNursingProcessTestData();
    $formData['assessment']['patient_information']['assessment_type'] = ['Admission', 'Routine'];
    $formData['assessment']['presenting_complaints']['complaints_other'] = 'Headache';

    $this->actingAs($nurse, 'nurse')
        ->post(route('nurse.nursing-process.store', $patient), [
            'revision' => '',
            'current_stage' => 'assessment',
            'save_as_draft' => '1',
            'data' => $formData,
            'data_json' => '{}',
        ])
        ->assertRedirect(route('nurse.nursing-process.create', $patient))
        ->assertSessionHasNoErrors();

    $draft = NursingProcessDraft::where('patient_id', $patient->id)->where('status', 'draft')->firstOrFail();
    expect($draft->data['assessment']['patient_information']['assessment_type'])->toBe(['Admission', 'Routine'])
        ->and($draft->data['assessment']['presenting_complaints']['complaints'])->toBe(['Pain', 'Other'])
        ->and($draft->data['assessment']['presenting_complaints']['complaints_other'])->toBe('Headache')
        ->and($draft->data['diagnosis']['diagnosis_details']['diagnoses'])->toBe(['Acute pain'])
        ->and($draft->data['intervention']['planned_interventions']['interventions'])->toBe(['Monitoring and observation'])
        ->and($draft->data['outcome']['expected_outcomes']['goals'])->toBe(['Pain reduction'])
        ->and($draft->data['evaluation']['evaluation_review']['goal_achievement'])->toBe('Goal partially achieved')
        ->and($draft->current_stage)->toBe('assessment')
        ->and(NursingProcessRecord::where('patient_id', $patient->id)->exists())->toBeFalse();

    $this->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('name="save_as_draft" id="np-save-as-draft"', false)
        ->assertSee('value="Admission" checked', false)
        ->assertSee('value="Routine" checked', false)
        ->assertSee('value="Pain" selected', false)
        ->assertSee('name="data[assessment][presenting_complaints][complaints_other]" value="Headache"', false)
        ->assertSee('value="Acute pain" checked', false)
        ->assertSee('data-save-as-draft="1"', false);
});

test('an entirely blank care plan can also be saved to resume later', function () {
    $hospital = Hospital::create(['name' => 'Blank draft test hospital']);
    $ward = Ward::create([
        'name' => 'Blank draft test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = createNursingProcessTestNurse(
        $hospital,
        $ward,
        'nursing.process.blank@example.test',
        'Blank draft nurse',
    );
    $patient = Patient::create([
        'full_name' => 'Blank draft test patient',
        'patient_number' => 'NPTEST0004',
        'email' => 'nursing.process.blank.patient@example.test',
        'hospital_id' => $hospital->id,
        'nurse_id' => $nurse->id,
        'ward_id' => $ward->id,
    ]);

    $this->actingAs($nurse, 'nurse')
        ->postJson(route('nurse.nursing-process.draft', $patient), [
            'revision' => null,
            'current_stage' => 'assessment',
            'data' => [],
        ])->assertOk()
        ->assertJsonPath('revision', 1);

    $this->post(route('nurse.nursing-process.store', $patient), [
        'revision' => 1,
        'data_json' => '{}',
    ])->assertRedirect(route('nurse.nursing-process.create', $patient))
        ->assertSessionHasNoErrors();

    expect(NursingProcessDraft::where('patient_id', $patient->id)->where('status', 'draft')->exists())->toBeTrue()
        ->and(NursingProcessRecord::where('patient_id', $patient->id)->exists())->toBeFalse();

    $this->get(route('nurse.nursing-process.create', $patient))
        ->assertOk()
        ->assertSee('Your unfinished nursing care plan was saved.', false);
});
