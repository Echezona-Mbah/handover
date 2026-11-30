@include('parklane.nurses.head')
<style>
  .np-shell { max-width: 1240px; margin-inline: auto; }
  .np-patient-card, .np-section-card, .np-stage-card { border: 1px solid #e1e9f0; border-radius: 14px; background: #fff; box-shadow: 0 3px 14px rgba(24, 48, 68, .045); }
  .np-patient-card { border-left: 5px solid #087f8c; }
  .np-stage-nav { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: .65rem; }
  .np-stage-button { min-height: 58px; border: 1px solid #dce5eb; border-radius: 10px; background: #fff; color: #536b7d; font-weight: 700; text-align: left; }
  .np-stage-button:hover, .np-stage-button.active { border-color: #087f8c; background: #eaf6f6; color: #087f8c; }
  .np-stage-pane[hidden] { display: none !important; }
  .np-section-card { overflow: hidden; margin-bottom: 1rem; }
  .np-section-card > summary { cursor: pointer; list-style: none; padding: 1rem 1.15rem; background: #eaf4fb; color: #183044; font-weight: 700; }
  .np-section-card > summary::-webkit-details-marker { display: none; }
  .np-section-card > summary::before { content: "⌄"; display: inline-block; width: 1.5rem; color: #087f8c; font-size: 1.2rem; }
  .np-section-card:not([open]) > summary::before { content: "›"; }
  .np-section-body { padding: 1.15rem; }
  .np-choice-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: .2rem .75rem; }
  .np-field { margin-bottom: 1rem; }
  .np-field:last-child { margin-bottom: 0; }
  .np-other-container[hidden] { display: none !important; }
  .np-choice-grid .form-check-input { accent-color: #087f8c; }
  .np-choice-grid .form-check-input:checked { background-color: #087f8c; border-color: #087f8c; }
  .np-save-status { min-height: 1.4rem; }
  .np-step-count { font-size: .75rem; font-weight: 600; color: #637789; }
  .np-select-search { margin-bottom: .45rem; }
  @media (max-width: 760px) {
    .np-stage-nav { grid-template-columns: 1fr 1fr; }
    .np-stage-button:last-child { grid-column: span 2; }
    .np-patient-facts { row-gap: .85rem; }
  }
</style>

<div class="page-wrapper">
  @include('parklane.nurses.header')
  <div class="main-container">
    @include('parklane.nurses.sidebar')
    <div class="app-container">
      <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('nurse.show_patient', $patient) }}">{{ $patient->full_name }}</a></li>
          <li class="breadcrumb-item text-primary">{{ $isEditing ? 'Edit nursing care plan' : 'Nursing care plan' }}</li>
        </ol>
        <a href="{{ route('nurse.show_patient', $patient) }}" class="btn btn-light ms-auto">Back to patient</a>
      </div>
      <div class="app-body np-shell">
        @php
          $carePlanData = old('data', $carePlanRecord?->structured_data ?? $draft?->data ?? []);
          $activeStage = old('current_stage', $draft?->current_stage ?? 'assessment');
        @endphp
        @if($errors->any())
          <div class="alert alert-danger" role="alert">
            <strong>Please review the care plan.</strong>
            <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
          </div>
        @endif
        @if(session('success'))
          <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-warning" role="alert">{{ session('error') }}</div>
        @endif
        <div id="np-conflict" class="alert alert-warning" role="alert" hidden>
          Another nurse saved a newer version of this shared plan. Your unsaved changes are still on this screen; copy any important text before reloading the latest plan.
          <button type="button" class="btn btn-sm btn-outline-dark ms-2" onclick="window.location.reload()">Reload latest plan</button>
        </div>

        <header class="mb-3">
          <h2 class="h3 mb-1">{{ $isEditing ? 'Edit saved nursing care plan' : 'Nursing care plan' }}</h2>
          <p class="text-muted mb-0">{{ $isEditing ? 'Update the saved answers below. Your changes will replace this care plan when you select Save changes.' : 'A shared, patient-linked plan. Your progress saves automatically so an authorised ward nurse can continue it.' }}</p>
        </header>

        <section class="np-patient-card p-3 p-lg-4 mb-3" aria-label="Patient information">
          <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:48px;height:48px;background:#e8f5f5;color:#087f8c">
              {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($patient->full_name ?: 'P', 0, 1)) }}
            </div>
            <div>
              <h3 class="h5 mb-1">{{ $patient->full_name ?: 'Patient' }}</h3>
              <span class="badge text-bg-light">Patient record</span>
            </div>
            @if($draft)
              <span class="badge rounded-pill text-bg-warning ms-lg-auto">Shared draft · {{ ucfirst($draft->current_stage) }}</span>
            @else
              <span class="badge rounded-pill text-bg-light ms-lg-auto">New care plan</span>
            @endif
          </div>
          <div class="row np-patient-facts g-3">
            <div class="col-6 col-lg-3"><span class="small text-muted d-block">Patient number</span><strong>{{ $patient->patient_number ?: 'Not recorded' }}</strong></div>
            <div class="col-6 col-lg-3"><span class="small text-muted d-block">Date of birth</span><strong>{{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('d M Y') : 'Not recorded' }}</strong></div>
            <div class="col-6 col-lg-3"><span class="small text-muted d-block">Ward</span><strong>{{ $patient->ward?->name ?: 'Not assigned' }}</strong></div>
            <div class="col-6 col-lg-3"><span class="small text-muted d-block">Allergies on patient record</span><strong>{{ $patient->allergies ?: 'Not recorded' }}</strong></div>
          </div>
        </section>

        @if($draft && is_array($draft->data) && $draft->data !== [])
          <section class="np-stage-card p-3 p-lg-4 mb-3" aria-label="Previously saved draft answers">
            <h3 class="h6 mb-1">Your saved answers</h3>
            <p class="small text-muted mb-3">These answers are saved in your shared draft. Select a stage below to continue editing them.</p>
            @include('parklane.nurses.partials.nursing_process_structured', ['structuredData' => $draft->data])
          </section>
        @endif

        <section class="np-stage-card p-3 p-lg-4 mb-3">
          <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
            <div>
              <h3 class="h6 mb-1">Care-plan progress</h3>
              <p class="small text-muted mb-0">Open any stage; you can return to it later.</p>
            </div>
            <div id="np-save-status" class="np-save-status small text-muted text-end" role="status" aria-live="polite">
              @if($draft)
                Last saved {{ $draft->updated_at->format('d M Y, g:i A') }}@if($draft->updatedByNurse) by {{ $draft->updatedByNurse->full_name }}@endif
              @else
                Not saved yet
              @endif
            </div>
          </div>
          <nav class="np-stage-nav" aria-label="Nursing care-plan stages">
            @foreach($stages as $stageKey => $stage)
              <button type="button" class="np-stage-button {{ $activeStage === $stageKey ? 'active' : '' }}" data-stage-button="{{ $stageKey }}">
                <span class="d-block">{{ $loop->iteration }}. {{ $stage['label'] }}</span>
                <span class="np-step-count" data-stage-count="{{ $stageKey }}">Not started</span>
              </button>
            @endforeach
          </nav>
        </section>

        @if($latestCompletedCarePlan)
          <section class="np-stage-card p-3 p-lg-4 mb-3">
            <details open>
              <summary class="fw-semibold">Review previously saved care plan · {{ $latestCompletedCarePlan->created_at->format('d M Y, g:i A') }}</summary>
              <p class="small text-muted mt-2">These are the selections from the last completed plan. The new draft below remains separate.</p>
              @if(is_array($latestCompletedCarePlan->structured_data) && $latestCompletedCarePlan->structured_data !== [])
                @include('parklane.nurses.partials.nursing_process_structured', ['structuredData' => $latestCompletedCarePlan->structured_data])
              @else
                @foreach(['assessment' => 'Assessment', 'diagnosis' => 'Nursing diagnosis', 'implementation' => 'Intervention', 'planning' => 'Outcome', 'evaluation' => 'Evaluation'] as $field => $label)
                  @if($latestCompletedCarePlan->$field)
                    <p class="mb-2"><strong>{{ $label }}:</strong> <span class="text-break" style="white-space:pre-line">{{ $latestCompletedCarePlan->$field }}</span></p>
                  @endif
                @endforeach
              @endif
            </details>
          </section>
        @endif

        <form id="nursing-process-form" method="POST" action="{{ $isEditing ? route('nurse.nursing-process.update', [$patient, $carePlanRecord]) : route('nurse.nursing-process.store', $patient) }}">
          @csrf
          @if($isEditing)
            @method('PUT')
          @endif
          <input type="hidden" name="revision" id="np-revision" value="{{ $draft?->revision ?? '' }}">
          <input type="hidden" name="current_stage" id="np-current-stage" value="{{ $activeStage }}">
          <input type="hidden" name="save_as_draft" id="np-save-as-draft" value="0">
          <input type="hidden" name="data_json" id="np-data-json" value="">

          @foreach($stages as $stageKey => $stage)
            <section class="np-stage-pane" data-stage-pane="{{ $stageKey }}" @if($activeStage !== $stageKey) hidden @endif>
              <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-3">
                <div>
                  <span class="small text-uppercase text-primary fw-bold">Stage {{ $loop->iteration }} of 5</span>
                  <h3 class="h4 mb-0">{{ $stage['label'] }}</h3>
                </div>
                <span class="small text-muted">Fields are optional unless required by your local policy.</span>
              </div>

              @foreach($stage['groups'] as $group)
                <details class="np-section-card" @if($loop->first) open @endif>
                  <summary>{{ $group['title'] }}</summary>
                  <div class="np-section-body">
                    @if(!empty($group['description']))
                      <p class="small text-muted">{{ $group['description'] }}</p>
                    @endif
                    <div class="row g-3">
                      @foreach($group['fields'] as $field)
                        @php
                          $fieldId = 'np-'.$stageKey.'-'.$group['key'].'-'.$field['key'];
                          $fieldName = 'data['.$stageKey.']['.$group['key'].']['.$field['key'].']';
                          $otherFieldName = 'data['.$stageKey.']['.$group['key'].']['.$field['key'].'_other]';
                          $fieldValue = data_get($carePlanData, [$stageKey, $group['key'], $field['key']]);
                          $otherValue = data_get($carePlanData, [$stageKey, $group['key'], $field['key'].'_other']);
                          $selectedValues = is_array($fieldValue)
                            ? array_map('strval', $fieldValue)
                            : (is_scalar($fieldValue) && (string) $fieldValue !== '' ? [(string) $fieldValue] : []);
                          $fieldType = $field['type'];
                          $fieldCol = in_array($fieldType, ['textarea', 'checks', 'multi_select', 'system'], true) ? 'col-12' : 'col-12 col-md-6';
                        @endphp
                        <div class="{{ $fieldCol }} np-field">
                          <label class="form-label fw-semibold" for="{{ $fieldId }}">{{ $field['label'] }}</label>
                          @if($fieldType === 'checks')
                            <div class="np-choice-grid" role="group" aria-label="{{ $field['label'] }}">
                              @foreach($field['options'] as $option)
                                <label class="form-check">
                                  <input class="form-check-input" type="checkbox" name="{{ $fieldName }}[]" value="{{ $option }}" @checked(in_array($option, $selectedValues, true)) @if($option === 'Other') data-other-toggle @endif>
                                  <span class="form-check-label">{{ $option }}</span>
                                </label>
                              @endforeach
                            </div>
                            @if(!empty($field['other']))
                              <div class="np-other-container mt-2" data-other-container hidden>
                                <label class="form-label small" for="{{ $fieldId }}-other">Other (specify)</label>
                                <input id="{{ $fieldId }}-other" class="form-control" type="text" name="{{ $otherFieldName }}" value="{{ is_scalar($otherValue) ? $otherValue : '' }}" maxlength="500">
                              </div>
                            @endif
                          @elseif($fieldType === 'multi_select')
                            <div class="dropdown np-multi-select">
                              <button type="button" class="form-select text-start" data-multi-toggle aria-expanded="false" aria-controls="{{ $fieldId }}-menu">{{ $selectedValues ? implode(', ', $selectedValues) : 'Choose one or more complaints' }}</button>
                              <div id="{{ $fieldId }}-menu" class="dropdown-menu w-100 p-2 border shadow-sm" data-multi-menu>
                                <input class="form-control mb-2" type="search" placeholder="Search {{ strtolower($field['label']) }}" aria-label="Search {{ strtolower($field['label']) }}" data-search-for="{{ $fieldId }}-menu">
                                <div class="d-flex flex-wrap gap-1" role="listbox" aria-multiselectable="true" aria-label="{{ $field['label'] }}">
                                  @foreach($field['options'] as $option)
                                    <button type="button" class="btn btn-sm {{ in_array($option, $selectedValues, true) ? 'btn-primary' : 'btn-outline-secondary' }}" role="option" aria-selected="{{ in_array($option, $selectedValues, true) ? 'true' : 'false' }}" data-multi-option value="{{ $option }}" @if($option === 'Other') data-other-toggle @endif>{{ $option }}</button>
                                  @endforeach
                                </div>
                              </div>
                              <select id="{{ $fieldId }}" name="{{ $fieldName }}[]" multiple hidden aria-hidden="true" tabindex="-1">
                                @foreach($field['options'] as $option)
                                  <option value="{{ $option }}" @selected(in_array($option, $selectedValues, true)) @if($option === 'Other') data-other-toggle @endif>{{ $option }}</option>
                                @endforeach
                              </select>
                            </div>
                            <small class="form-text text-muted">Choose one or more options from the dropdown.</small>
                            @if(!empty($field['other']))
                              <div class="np-other-container mt-2" data-other-container hidden>
                                <label class="form-label small" for="{{ $fieldId }}-other">Other complaint (specify)</label>
                                <input id="{{ $fieldId }}-other" class="form-control" type="text" name="{{ $otherFieldName }}" value="{{ is_scalar($otherValue) ? $otherValue : '' }}" maxlength="500">
                              </div>
                            @endif
                          @elseif($fieldType === 'select')
                            <select id="{{ $fieldId }}" class="form-select" name="{{ $fieldName }}">
                              <option value="">Select an option</option>
                              @foreach($field['options'] as $option)
                                <option value="{{ $option }}" @selected($fieldValue === $option) @if($option === 'Other') data-other-toggle @endif>{{ $option }}</option>
                              @endforeach
                            </select>
                            @if(!empty($field['other']))
                              <div class="np-other-container mt-2" data-other-container hidden>
                                <label class="form-label small" for="{{ $fieldId }}-other">Other (specify)</label>
                                <input id="{{ $fieldId }}-other" class="form-control" type="text" name="{{ $otherFieldName }}" value="{{ is_scalar($otherValue) ? $otherValue : '' }}" maxlength="500">
                              </div>
                            @endif
                          @elseif($fieldType === 'system')
                            <div class="row g-2">
                              <div class="col-md-4">
                                <select id="{{ $fieldId }}" class="form-select" name="{{ $fieldName }}[status]" aria-label="{{ $field['label'] }} status">
                                  <option value="">Choose status</option>
                                  @foreach(['Normal findings', 'Abnormal findings', 'Not assessed', 'Other'] as $systemStatus)
                                    <option value="{{ $systemStatus }}" @selected(data_get($fieldValue, 'status') === $systemStatus) @if($systemStatus === 'Other') data-other-toggle @endif>{{ $systemStatus }}</option>
                                  @endforeach
                                </select>
                                <div class="np-other-container mt-2" data-other-container hidden>
                                  <input class="form-control" type="text" name="{{ $fieldName }}[other]" value="{{ data_get($fieldValue, 'other') }}" placeholder="Other status (specify)" maxlength="500">
                                </div>
                              </div>
                              <div class="col-md-8">
                                <textarea class="form-control" name="{{ $fieldName }}[findings]" rows="2" maxlength="3000" placeholder="Record relevant findings">{{ data_get($fieldValue, 'findings') }}</textarea>
                              </div>
                            </div>
                          @elseif($fieldType === 'textarea')
                            <textarea id="{{ $fieldId }}" class="form-control" name="{{ $fieldName }}" rows="3" maxlength="5000" placeholder="Enter relevant details">{{ is_scalar($fieldValue) ? $fieldValue : '' }}</textarea>
                          @else
                            <input id="{{ $fieldId }}" class="form-control" type="{{ $fieldType }}" name="{{ $fieldName }}" value="{{ is_scalar($fieldValue) ? $fieldValue : '' }}" maxlength="{{ $fieldType === 'text' ? 500 : '' }}" @foreach(['step', 'min', 'max'] as $attribute) @if(isset($field[$attribute])) {{ $attribute }}="{{ $field[$attribute] }}" @endif @endforeach>
                          @endif
                        </div>
                      @endforeach
                    </div>
                  </div>
                </details>
              @endforeach

              <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                <button type="button" class="btn btn-outline-secondary" data-stage-previous @if($loop->first) disabled @endif>Previous</button>
                <div class="d-flex flex-wrap gap-2 ms-auto">
                  @if($isEditing)
                    <button type="submit" class="btn btn-success">Save changes</button>
                  @else
                    <button type="submit" class="btn btn-outline-primary" data-save-as-draft="1">Save draft</button>
                    @if(!$loop->last)
                      <button type="button" class="btn btn-primary" data-stage-next>Save and continue <i class="ri-arrow-right-line ms-1"></i></button>
                    @else
                      <button type="submit" class="btn btn-success">Save care plan</button>
                    @endif
                  @endif
                </div>
              </div>
            </section>
          @endforeach
        </form>

        @unless($isEditing)
          <div class="alert alert-info mt-3" role="note">
            <strong>Clinical note:</strong> Use professional judgement and local policy. Starter options require review by your clinical leadership before routine use. Do not copy observations here if they are already recorded elsewhere.
          </div>
        @endunless
      </div>
    </div>
  </div>
</div>
@include('parklane.nurses.script')
<script>
  (() => {
    const form = document.getElementById('nursing-process-form');
    const stages = @json(array_keys($stages));
    const initialData = @json($carePlanData);
    const saveUrl = @json(route('nurse.nursing-process.draft', $patient));
    const isEditing = @json($isEditing);
    const csrfToken = form.querySelector('input[name="_token"]').value;
    const revisionInput = document.getElementById('np-revision');
    const currentStageInput = document.getElementById('np-current-stage');
    const saveAsDraftInput = document.getElementById('np-save-as-draft');
    const dataInput = document.getElementById('np-data-json');
    const saveStatus = document.getElementById('np-save-status');
    const conflictAlert = document.getElementById('np-conflict');
    let revision = revisionInput.value === '' ? null : Number(revisionInput.value);
    let currentStage = @json($activeStage);
    let dirty = false;
    let conflicted = false;
    let isSubmitting = false;
    let saveTimer = null;
    let savePromise = null;

    const fieldPath = (name) => {
      const parts = [...name.matchAll(/\[([^\]]*)\]/g)].map((match) => match[1]).filter(Boolean);
      return parts[0] === 'data' ? parts.slice(1) : [];
    };

    const readPath = (object, path) => path.reduce((value, key) => value && value[key] !== undefined ? value[key] : undefined, object);

    const writePath = (object, path, value) => {
      let target = object;
      path.slice(0, -1).forEach((key) => {
        if (!target[key] || typeof target[key] !== 'object' || Array.isArray(target[key])) target[key] = {};
        target = target[key];
      });
      target[path[path.length - 1]] = value;
    };

    const serializeForm = () => {
      const data = Object.fromEntries(stages.map((stage) => [stage, {}]));
      form.querySelectorAll('input[name^="data["], textarea[name^="data["], select[name^="data["]').forEach((control) => {
        if (control.disabled || !control.name) return;
        const path = fieldPath(control.name);
        if (!path.length) return;

        if (control.type === 'checkbox') {
          if (!control.checked) return;
          const current = readPath(data, path);
          writePath(data, path, [...(Array.isArray(current) ? current : []), control.value]);
          return;
        }
        if (control.type === 'radio' && !control.checked) return;
        if (control instanceof HTMLSelectElement && control.multiple) {
          writePath(data, path, [...control.selectedOptions].map((option) => option.value));
          return;
        }
        writePath(data, path, control.value);
      });
      return data;
    };

    const hydrateForm = (data) => {
      form.querySelectorAll('input[name^="data["], textarea[name^="data["], select[name^="data["]').forEach((control) => {
        const path = fieldPath(control.name);
        const value = readPath(data, path);
        if (control.type === 'checkbox') {
          const selected = Array.isArray(value) ? value : (value === undefined || value === null || value === '' ? [] : [String(value)]);
          control.checked = selected.includes(control.value);
        } else if (control.type === 'radio') {
          control.checked = value === control.value;
        } else if (control instanceof HTMLSelectElement && control.multiple) {
          const selected = Array.isArray(value) ? value : (value === undefined || value === null || value === '' ? [] : [String(value)]);
          [...control.options].forEach((option) => { option.selected = selected.includes(option.value); });
        } else if (value !== undefined && value !== null && typeof value !== 'object') {
          control.value = value;
        }
      });
      form.querySelectorAll('[data-other-container]').forEach(updateOtherVisibility);
      form.querySelectorAll('.np-multi-select').forEach(updateMultiSelectLabel);
    };

    const updateOtherVisibility = (container) => {
      const field = container.closest('.np-field');
      const selected = field.querySelectorAll('[data-other-toggle]');
      container.hidden = ![...selected].some((option) => option.type === 'checkbox' ? option.checked : option.selected);
    };

    const updateMultiSelectLabel = (widget) => {
      const select = widget.querySelector('select[multiple]');
      const button = widget.querySelector('[data-multi-toggle]');
      const options = widget.querySelectorAll('[data-multi-option]');
      const selected = [...select.selectedOptions].map((option) => option.value);
      options.forEach((option) => {
        const isSelected = selected.includes(option.value);
        option.classList.toggle('btn-primary', isSelected);
        option.classList.toggle('btn-outline-secondary', !isSelected);
        option.setAttribute('aria-selected', String(isSelected));
      });
      button.textContent = selected.length ? selected.join(', ') : 'Choose one or more complaints';
    };

    const updateStageCounts = () => {
      const data = serializeForm();
      stages.forEach((stage) => {
        const count = document.querySelector(`[data-stage-count="${stage}"]`);
        const hasValues = Object.values(data[stage]).some((group) => Object.values(group).some((value) => (
          Array.isArray(value) ? value.length > 0 : (typeof value === 'object' && value !== null ? Object.values(value).some(Boolean) : Boolean(value))
        )));
        count.textContent = hasValues ? 'In progress' : 'Not started';
        count.classList.toggle('text-success', hasValues);
      });
    };

    const setSaveStatus = (message, className = 'text-muted') => {
      saveStatus.textContent = message;
      saveStatus.className = `np-save-status small text-end ${className}`;
    };

    const navigateToStage = async (stage) => {
      if (!stages.includes(stage) || conflicted) return;
      currentStage = stage;
      currentStageInput.value = stage;
      const saved = await saveDraft(true);
      if (!saved) return;
      form.querySelectorAll('[data-stage-pane]').forEach((pane) => { pane.hidden = pane.dataset.stagePane !== stage; });
      form.querySelectorAll('[data-stage-button]').forEach((button) => {
        const active = button.dataset.stageButton === stage;
        button.classList.toggle('active', active);
        button.setAttribute('aria-current', active ? 'step' : 'false');
      });
      document.querySelector(`[data-stage-pane="${stage}"]`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    const saveDraft = async (force = false) => {
      clearTimeout(saveTimer);
      if (isEditing) return true;
      if (conflicted) return false;
      if (savePromise) {
        await savePromise;
        return dirty ? saveDraft(force) : true;
      }
      if (!dirty && !force && revision !== null) return true;

      const data = serializeForm();
      dirty = false;
      setSaveStatus('Saving draft…');
      savePromise = (async () => {
        const response = await fetch(saveUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ revision, current_stage: currentStage, data }),
        });
        const result = await response.json();
        if (response.status === 409) {
          conflicted = true;
          conflictAlert.hidden = false;
          setSaveStatus('A newer shared draft exists. Reload before saving.', 'text-danger');
          return false;
        }
        if (!response.ok) {
          throw new Error(result.message || 'The draft could not be saved.');
        }
        revision = result.revision;
        revisionInput.value = String(revision);
        setSaveStatus(`Saved just now · ${new Date(result.saved_at).toLocaleTimeString()}`, 'text-success');
        return true;
      })();

      let saved = false;
      try {
        saved = await savePromise;
      } catch (error) {
        console.error('Unable to save the nursing care-plan draft.', error);
        dirty = true;
        setSaveStatus('Could not save. Check your connection and select Save draft to retry.', 'text-danger');
      } finally {
        savePromise = null;
      }
      if (saved && dirty && !conflicted) return saveDraft();
      updateStageCounts();
      return saved;
    };

    hydrateForm(initialData);
    updateStageCounts();

    form.addEventListener('input', (event) => {
      if (event.target.matches('[name^="data["]')) {
        dirty = true;
        dataInput.value = JSON.stringify(serializeForm());
        setSaveStatus('Unsaved changes · saving automatically…');
        updateStageCounts();
        clearTimeout(saveTimer);
        saveTimer = window.setTimeout(() => { saveDraft(); }, 600);
      }
      const search = event.target.closest('[data-search-for]');
      if (search) {
        const menu = document.getElementById(search.dataset.searchFor);
        const query = search.value.trim().toLocaleLowerCase();
        menu.querySelectorAll('[data-multi-option]').forEach((option) => {
          option.hidden = query !== '' && !option.textContent.toLocaleLowerCase().includes(query);
        });
      }
    });

    form.addEventListener('change', (event) => {
      if (event.target.matches('[name^="data["]')) {
        dirty = true;
        dataInput.value = JSON.stringify(serializeForm());
        updateStageCounts();
        const field = event.target.closest('.np-field');
        field?.querySelectorAll('[data-other-container]').forEach(updateOtherVisibility);
        field?.querySelectorAll('.np-multi-select').forEach(updateMultiSelectLabel);
        clearTimeout(saveTimer);
        saveTimer = window.setTimeout(() => { saveDraft(); }, 500);
      }
    });

    document.querySelectorAll('[data-stage-button]').forEach((button) => {
      button.addEventListener('click', () => { navigateToStage(button.dataset.stageButton); });
    });
    document.querySelectorAll('[data-stage-next]').forEach((button, index) => {
      button.addEventListener('click', () => { navigateToStage(stages[index + 1]); });
    });
    document.querySelectorAll('[data-stage-previous]').forEach((button, index) => {
      button.addEventListener('click', () => { if (index > 0) navigateToStage(stages[index - 1]); });
    });
    form.querySelectorAll('button[type="submit"]').forEach((button) => {
      button.addEventListener('click', () => {
        saveAsDraftInput.value = button.dataset.saveAsDraft === '1' ? '1' : '0';
      });
    });
    document.addEventListener('click', async (event) => {
      const link = event.target.closest('a[href]');
      if (!link || (!dirty && !savePromise) || conflicted || link.target === '_blank' || event.ctrlKey || event.metaKey || event.shiftKey) return;
      event.preventDefault();
      if (await saveDraft()) window.location.assign(link.href);
    });

    window.addEventListener('beforeunload', (event) => {
      if (isSubmitting) return;
      if (!dirty && !savePromise) return;
      event.preventDefault();
      event.returnValue = '';
    });

    document.querySelectorAll('[data-multi-toggle]').forEach((button) => {
      button.addEventListener('click', () => {
        const widget = button.closest('.np-multi-select');
        const menu = widget.querySelector('[data-multi-menu]');
        menu.classList.toggle('show');
        button.setAttribute('aria-expanded', String(menu.classList.contains('show')));
      });
    });
    document.querySelectorAll('[data-multi-option]').forEach((optionButton) => {
      optionButton.addEventListener('click', () => {
        const widget = optionButton.closest('.np-multi-select');
        const option = [...widget.querySelector('select[multiple]').options].find((item) => item.value === optionButton.value);
        option.selected = !option.selected;
        updateMultiSelectLabel(widget);
        const select = widget.querySelector('select[multiple]');
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });
    document.addEventListener('click', (event) => {
      if (event.target.closest('.np-multi-select')) return;
      document.querySelectorAll('[data-multi-menu].show').forEach((menu) => {
        menu.classList.remove('show');
        menu.closest('.np-multi-select').querySelector('[data-multi-toggle]').setAttribute('aria-expanded', 'false');
      });
    });
    document.querySelectorAll('[data-search-for]').forEach((search) => {
      search.addEventListener('input', () => {
        const menu = document.getElementById(search.dataset.searchFor);
        const query = search.value.trim().toLocaleLowerCase();
        menu.querySelectorAll('[data-multi-option]').forEach((option) => {
          option.hidden = query !== '' && !option.textContent.toLocaleLowerCase().includes(query);
        });
      });
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      clearTimeout(saveTimer);
      if (savePromise) await savePromise;
      if (conflicted) return;
      dataInput.value = JSON.stringify(serializeForm());
      currentStageInput.value = currentStage;
      const saveAsDraft = event.submitter?.dataset.saveAsDraft === '1'
        || saveAsDraftInput.value === '1';
      saveAsDraftInput.value = saveAsDraft ? '1' : '0';
      revisionInput.value = revision === null ? '' : String(revision);
      isSubmitting = true;
      HTMLFormElement.prototype.submit.call(form);
    });
  })();
</script>
