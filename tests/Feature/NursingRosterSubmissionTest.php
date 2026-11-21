<?php

use App\Models\Hospital;
use App\Models\Nurses;
use App\Models\Ward;
use Illuminate\Support\Facades\Hash;

test('nurses can submit one assignment per date including IYC roster entries', function () {
    $hospital = Hospital::create(['name' => 'Roster submission test hospital']);
    $ward = Ward::create([
        'name' => 'Roster submission test ward',
        'hospital_id' => $hospital->id,
    ]);
    $nurse = Nurses::create([
        'full_name' => 'Roster submission test nurse',
        'email' => 'roster.submission.test@example.test',
        'password' => Hash::make('temporary-password'),
        'hospital_id' => $hospital->id,
        'ward_id' => $ward->id,
    ]);

    $response = $this->actingAs($nurse, 'nurse')
        ->post(route('nurse.rosters.store'), [
            'start_date' => '2026-03-21',
            'end_date' => '2026-03-21',
            'schedule_json' => json_encode([
                $nurse->id => ['2026-03-21' => 'IYC'],
            ]),
        ]);
    $response->assertSessionHasNoErrors();
    $roster = \App\Models\NursingRoster::firstOrFail();
    $response->assertRedirect(route('nurse.rosters.show', $roster))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nursing_roster_assignments', [
        'nurse_id' => $nurse->id,
        'duty_date' => '2026-03-21',
        'shift_type' => 'IYC',
    ]);

    $this->get(route('nurse.rosters.edit', $roster))->assertOk();

    $this->put(route('nurse.rosters.update', $roster), [
        'start_date' => '2026-03-21',
        'end_date' => '2026-03-21',
        'schedule_json' => json_encode([
            $nurse->id => ['2026-03-21' => 'DD'],
        ]),
    ])->assertRedirect(route('nurse.rosters.show', $roster))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('nursing_roster_assignments', [
        'nursing_roster_id' => $roster->id,
        'nurse_id' => $nurse->id,
        'duty_date' => '2026-03-21',
        'shift_type' => 'DD',
    ]);

    $roster->update(['status' => 'approved']);

    $this->get(route('nurse.rosters.edit', $roster))
        ->assertRedirect(route('nurse.rosters.show', $roster))
        ->assertSessionHas('error', 'Only draft rosters can be edited.');

    $this->put(route('nurse.rosters.update', $roster), [
        'start_date' => '2026-03-21',
        'end_date' => '2026-03-21',
        'schedule_json' => json_encode([
            $nurse->id => ['2026-03-21' => 'IYC'],
        ]),
    ])->assertRedirect(route('nurse.rosters.show', $roster));

    $this->post(route('nurse.rosters.submit', $roster))
        ->assertRedirect()
        ->assertSessionHas('error', 'Only draft rosters can be submitted for approval.');

    $this->assertDatabaseHas('nursing_rosters', [
        'id' => $roster->id,
        'status' => 'approved',
    ]);
    $this->assertDatabaseHas('nursing_roster_assignments', [
        'nursing_roster_id' => $roster->id,
        'shift_type' => 'DD',
    ]);
});
