<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\NursingProcessDraft;
use App\Models\NursingProcessDraftEvent;
use App\Models\NursingProcessRecord;
use App\Models\Patient;
use App\Services\NursingHierarchy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NursingProcessController extends Controller
{
    private const STAGES = ['assessment', 'diagnosis', 'intervention', 'outcome', 'evaluation'];

    public function create(Patient $patient): View
    {
        $nurse = Auth::guard('nurse')->user();
        $this->authorizeWardPatient($patient, $nurse);

        $draft = NursingProcessDraft::query()
            ->where('patient_id', $patient->id)
            ->where('status', 'draft')
            ->with('updatedByNurse')
            ->latest('id')
            ->first();
        $latestCompletedCarePlan = NursingProcessRecord::query()
            ->where('patient_id', $patient->id)
            ->with('nurse')
            ->latest('created_at')
            ->first();

        return view('parklane.nurses.nursing_process_create', [
            'patient' => $patient->loadMissing('ward'),
            'draft' => $draft,
            'latestCompletedCarePlan' => $latestCompletedCarePlan,
            'carePlanRecord' => null,
            'isEditing' => false,
            'stages' => config('nursing_process.stages'),
        ]);
    }

    public function edit(Patient $patient, NursingProcessRecord $record): View
    {
        $nurse = Auth::guard('nurse')->user();
        $this->authorizeWardPatient($patient, $nurse);
        abort_unless((int) $record->patient_id === (int) $patient->id, 404);
        abort_unless(is_array($record->structured_data) && $record->structured_data !== [], 404);

        return view('parklane.nurses.nursing_process_create', [
            'patient' => $patient->loadMissing('ward'),
            'draft' => null,
            'latestCompletedCarePlan' => null,
            'carePlanRecord' => $record,
            'isEditing' => true,
            'stages' => config('nursing_process.stages'),
        ]);
    }

    public function saveDraft(Request $request, Patient $patient): JsonResponse
    {
        $nurse = Auth::guard('nurse')->user();
        $this->authorizeWardPatient($patient, $nurse);

        $validated = $request->validate([
            'revision' => ['nullable', 'integer', 'min:0'],
            'current_stage' => ['required', 'string', 'in:'.implode(',', self::STAGES)],
            'data' => ['present', 'array'],
        ]);
        $data = $this->validateStructuredData($validated['data']);

        $result = DB::transaction(function () use ($patient, $nurse, $validated, $data) {
            Patient::query()->whereKey($patient->id)->lockForUpdate()->firstOrFail();

            $draft = NursingProcessDraft::query()
                ->where('patient_id', $patient->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $submittedRevision = $validated['revision'] ?? null;

            if ($draft && ($submittedRevision === null || (int) $submittedRevision !== (int) $draft->revision)) {
                return ['conflict' => true, 'revision' => $draft->revision];
            }

            if (!$draft && !in_array($submittedRevision, [null, 0], true)) {
                return ['conflict' => true, 'revision' => null];
            }

            $previousData = $draft?->data ?? [];
            $changedSections = $this->changedSections($previousData, $data);
            $isNew = !$draft;

            if ($isNew) {
                $draft = new NursingProcessDraft([
                    'patient_id' => $patient->id,
                    'created_by_nurse_id' => $nurse->id,
                    'status' => 'draft',
                    'revision' => 0,
                ]);
            }

            $draft->fill([
                'hospital_id' => $nurse->hospital_id,
                'ward_id' => $nurse->ward_id,
                'updated_by_nurse_id' => $nurse->id,
                'current_stage' => $validated['current_stage'],
                'revision' => $draft->revision + 1,
                'data' => $data,
            ]);
            $draft->save();

            $this->recordDraftEvent(
                $draft,
                $nurse->id,
                $isNew ? 'created' : 'updated',
                $draft->revision,
                $changedSections,
            );

            return ['conflict' => false, 'revision' => $draft->revision, 'saved_at' => $draft->updated_at];
        });

        if ($result['conflict']) {
            return response()->json([
                'message' => 'Another nurse has updated this shared draft. Reload the latest version before continuing.',
                'revision' => $result['revision'],
            ], 409);
        }

        return response()->json([
            'message' => 'Draft saved.',
            'revision' => $result['revision'],
            'saved_at' => $result['saved_at']->toIso8601String(),
        ]);
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $nurse = Auth::guard('nurse')->user();
        $this->authorizeWardPatient($patient, $nurse);

        $validated = $request->validate([
            'revision' => ['nullable', 'integer', 'min:0'],
            'current_stage' => ['nullable', 'string', 'in:'.implode(',', self::STAGES)],
            'save_as_draft' => ['nullable', 'boolean'],
            'data' => ['sometimes', 'array'],
            'data_json' => ['nullable', 'string', 'max:1000000'],
        ]);

        $formData = $validated['data'] ?? null;
        $jsonData = null;
        if (isset($validated['data_json']) && $validated['data_json'] !== '') {
            $jsonData = json_decode($validated['data_json'], true);
        }

        if (is_array($formData) && $this->hasContent($formData)) {
            $data = $formData;
        } elseif (is_array($jsonData)) {
            $data = $jsonData;
        } elseif (is_array($formData)) {
            $data = $formData;
        } else {
            throw ValidationException::withMessages([
                'data_json' => 'The care-plan data could not be read. Please review and save the draft again.',
            ]);
        }

        $data = $this->validateStructuredData($data);
        $isComplete = empty($validated['save_as_draft'])
            && collect(self::STAGES)->every(fn (string $stage) => $this->hasContent($data[$stage]));

        $result = DB::transaction(function () use ($patient, $nurse, $validated, $data, $isComplete) {
            Patient::query()->whereKey($patient->id)->lockForUpdate()->firstOrFail();

            $draft = NursingProcessDraft::query()
                ->where('patient_id', $patient->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            $submittedRevision = $validated['revision'] ?? null;
            if ($draft && ($submittedRevision === null || (int) $draft->revision !== (int) $submittedRevision)) {
                return null;
            }

            if (!$draft && !in_array($submittedRevision, [null, 0], true)) {
                return null;
            }

            $isNew = !$draft;
            if ($isNew) {
                $draft = new NursingProcessDraft([
                    'patient_id' => $patient->id,
                    'created_by_nurse_id' => $nurse->id,
                    'status' => 'draft',
                    'revision' => 0,
                ]);
            }

            $changedSections = $this->changedSections($draft->data ?? [], $data);
            $draft->fill([
                'hospital_id' => $nurse->hospital_id,
                'ward_id' => $nurse->ward_id,
                'updated_by_nurse_id' => $nurse->id,
                'current_stage' => ($validated['current_stage'] ?? null) ?: ($draft->current_stage ?: 'assessment'),
                'revision' => $draft->revision + 1,
                'data' => $data,
            ])->save();

            if ($isNew) {
                $this->recordDraftEvent($draft, $nurse->id, 'created', $draft->revision, self::STAGES);
            }

            if (!$isComplete) {
                if (!$isNew) {
                    $this->recordDraftEvent(
                        $draft,
                        $nurse->id,
                        'saved_incomplete',
                        $draft->revision,
                        $changedSections,
                    );
                }

                return ['status' => 'draft_saved'];
            }

            $record = NursingProcessRecord::create([
                'hospital_id' => $nurse->hospital_id,
                'ward_id' => $nurse->ward_id,
                'patient_id' => $patient->id,
                'nurse_id' => $nurse->id,
                'assessment' => $this->formatStage($data['assessment']),
                'diagnosis' => $this->formatStage($data['diagnosis']),
                'implementation' => $this->formatStage($data['intervention']),
                'planning' => $this->formatStage($data['outcome']),
                'evaluation' => $this->formatStage($data['evaluation']),
                'structured_data' => $data,
            ]);

            $draft->fill([
                'status' => 'completed',
                'completed_record_id' => $record->id,
                'updated_by_nurse_id' => $nurse->id,
                'revision' => $draft->revision + 1,
            ])->save();

            $this->recordDraftEvent($draft, $nurse->id, 'completed', $draft->revision, self::STAGES);

            return ['status' => 'completed', 'record' => $record];
        });

        if (!$result) {
            return redirect()
                ->route('nurse.nursing-process.create', $patient)
                ->with('error', 'This shared draft changed before it could be saved. Review the latest draft and try again.');
        }

        if ($result['status'] === 'draft_saved') {
            return redirect()
                ->route('nurse.nursing-process.create', $patient)
                ->with('success', 'Your unfinished nursing care plan was saved. Your answers are shown below and will be available when you return.');
        }

        return redirect()
            ->route('nurse.show_patient', $patient)
            ->with('success', 'Nursing care plan saved successfully.');
    }

    public function update(Request $request, Patient $patient, NursingProcessRecord $record): RedirectResponse
    {
        $nurse = Auth::guard('nurse')->user();
        $this->authorizeWardPatient($patient, $nurse);
        abort_unless((int) $record->patient_id === (int) $patient->id, 404);
        abort_unless(is_array($record->structured_data) && $record->structured_data !== [], 404);

        $validated = $request->validate([
            'data' => ['sometimes', 'array'],
            'data_json' => ['nullable', 'string', 'max:1000000'],
        ]);
        $formData = $validated['data'] ?? null;
        $jsonData = isset($validated['data_json']) && $validated['data_json'] !== ''
            ? json_decode($validated['data_json'], true)
            : null;

        if (is_array($formData) && $this->hasContent($formData)) {
            $data = $formData;
        } elseif (is_array($jsonData)) {
            $data = $jsonData;
        } elseif (is_array($formData)) {
            $data = $formData;
        } else {
            throw ValidationException::withMessages([
                'data_json' => 'The care-plan data could not be read. Please review and save again.',
            ]);
        }

        $data = $this->validateStructuredData($data);

        DB::transaction(function () use ($patient, $record, $nurse, $data) {
            Patient::query()->whereKey($patient->id)->lockForUpdate()->firstOrFail();
            $record = NursingProcessRecord::query()
                ->whereKey($record->id)
                ->where('patient_id', $patient->id)
                ->lockForUpdate()
                ->firstOrFail();
            $record->fill([
                'nurse_id' => $nurse->id,
                'assessment' => $this->formatStage($data['assessment']),
                'diagnosis' => $this->formatStage($data['diagnosis']),
                'implementation' => $this->formatStage($data['intervention']),
                'planning' => $this->formatStage($data['outcome']),
                'evaluation' => $this->formatStage($data['evaluation']),
                'structured_data' => $data,
            ])->save();
        });

        return redirect()
            ->route('nurse.show_patient', $patient)
            ->with('success', 'Nursing care plan updated successfully.');
    }

    private function validateStructuredData(array $data): array
    {
        $allowedGroups = config('nursing_process.stages');
        $validated = [];

        foreach (self::STAGES as $stage) {
            $stageData = $data[$stage] ?? [];
            if (!is_array($stageData)) {
                throw ValidationException::withMessages([
                    'data' => 'The nursing care-plan data is invalid. Please reload and try again.',
                ]);
            }

            $validated[$stage] = array_intersect_key($stageData, array_flip(array_column($allowedGroups[$stage]['groups'], 'key')));

            foreach ($validated[$stage] as $groupKey => $groupData) {
                if (!is_array($groupData)) {
                    throw ValidationException::withMessages([
                        'data' => 'The nursing care-plan data is invalid. Please reload and try again.',
                    ]);
                }

                $groupConfig = collect($allowedGroups[$stage]['groups'])->firstWhere('key', $groupKey);
                $fieldKeys = collect($groupConfig['fields'])->flatMap(function (array $field) {
                    return !empty($field['other'])
                        ? [$field['key'], $field['key'].'_other']
                        : [$field['key']];
                })->all();
                $validated[$stage][$groupKey] = array_intersect_key($groupData, array_flip($fieldKeys));
            }

            if (strlen(json_encode($validated[$stage], JSON_THROW_ON_ERROR)) > 250000) {
                throw ValidationException::withMessages([
                    'data' => 'This section is too large to save. Please shorten the notes and try again.',
                ]);
            }
        }

        return $validated;
    }

    private function changedSections(array $before, array $after): array
    {
        return array_values(array_filter(self::STAGES, function (string $stage) use ($before, $after) {
            return json_encode($before[$stage] ?? []) !== json_encode($after[$stage] ?? []);
        }));
    }

    private function recordDraftEvent(
        NursingProcessDraft $draft,
        int $nurseId,
        string $eventType,
        int $revision,
        array $changedSections,
    ): void {
        $previousHash = NursingProcessDraftEvent::query()
            ->where('draft_id', $draft->id)
            ->latest('id')
            ->value('event_hash');
        $createdAt = now();
        $eventData = [
            'draft_id' => $draft->id,
            'nurse_id' => $nurseId,
            'event_type' => $eventType,
            'revision' => $revision,
            'changed_sections' => array_values($changedSections),
            'previous_hash' => $previousHash,
            'created_at' => $createdAt->toIso8601String(),
        ];

        NursingProcessDraftEvent::create([
            ...$eventData,
            'event_hash' => hash('sha256', json_encode($eventData, JSON_THROW_ON_ERROR)),
            'created_at' => $createdAt,
        ]);
    }

    private function formatStage(array $stageData): string
    {
        $lines = [];
        $labels = [];

        foreach (config('nursing_process.stages') as $stageConfig) {
            foreach ($stageConfig['groups'] as $group) {
                foreach ($group['fields'] as $field) {
                    $labels[$field['key']] = $field['label'];
                }
            }
        }

        $append = function (array $values, array $path = []) use (&$append, &$lines, $labels): void {
            foreach ($values as $key => $value) {
                $currentPath = [...$path, (string) $key];
                if (is_array($value)) {
                    if (array_is_list($value) && collect($value)->every(fn ($item) => is_scalar($item))) {
                        $items = array_values(array_filter($value, fn ($item) => trim((string) $item) !== ''));
                        if ($items !== []) {
                            $fieldKey = end($currentPath);
                            $label = $labels[$fieldKey] ?? ucfirst(str_replace('_', ' ', $fieldKey));
                            $lines[] = $label.': '.implode(', ', $items);
                        }
                        continue;
                    }
                    $append($value, $currentPath);
                    continue;
                }
                if (!is_scalar($value) || trim((string) $value) === '') {
                    continue;
                }

                $fieldKey = end($currentPath);
                $label = $labels[$fieldKey] ?? ucfirst(str_replace('_', ' ', $fieldKey));
                $lines[] = $label.': '.trim((string) $value);
            }
        };
        $append($stageData);

        return implode("\n", $lines);
    }

    private function hasContent(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if ($this->hasContent($item)) {
                    return true;
                }
            }

            return false;
        }

        return is_scalar($value) && trim((string) $value) !== '';
    }

    private function authorizeWardPatient(Patient $patient, object $nurse): void
    {
        abort_unless(
            (int) $patient->hospital_id === (int) $nurse->hospital_id
                && (int) $patient->ward_id === (int) $nurse->ward_id
                && is_null($patient->discharged_at)
                && in_array(NursingHierarchy::role($nurse), ['ward_nurse', 'ward_supervision'], true),
            403
        );
    }
}
