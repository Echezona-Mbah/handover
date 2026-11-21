@include('parklane.nurses.head')
<div class="page-wrapper">
  @include('parklane.nurses.header')
  <div class="main-container">
    @include('parklane.nurses.sidebar')
    <div class="app-container">
      <div class="app-hero-header d-flex align-items-center">
        <ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('nurse.show_patient', $patient) }}">{{ $patient->full_name }}</a></li><li class="breadcrumb-item text-primary">Nursing process</li></ol>
        <a href="{{ route('nurse.show_patient', $patient) }}" class="btn btn-light ms-auto">Back to patient</a>
      </div>
      <div class="app-body">
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <div class="card">
          <div class="card-header"><h5 class="card-title mb-1">Nursing process · {{ $patient->full_name }}</h5><small class="text-muted">Complete each of the five steps and save this dated patient-care record.</small></div>
          <form method="POST" action="{{ route('nurse.nursing-process.store', $patient) }}">
            @csrf
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label" for="assessment">1. Assessment</label>
                <details class="mb-2"><summary class="text-primary">Assessment checklist</summary><p class="mt-2 mb-0">Capture the patient's concerns and relevant history, observed findings and measurements, and immediate safety needs. Record the source and time of important information.</p></details>
                <textarea id="assessment" name="assessment" class="form-control" rows="4" required maxlength="10000" placeholder="Record relevant subjective and objective patient information.">{{ old('assessment') }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label" for="diagnosis">2. Nursing diagnosis</label>
                <details class="mb-2"><summary class="text-primary">Diagnosis checklist</summary><p class="mt-2 mb-0">State the patient's nursing need or response and support it with assessment findings. When used, consult the current NANDA-I terminology and follow your facility's documentation guidance.</p></details>
                <textarea id="diagnosis" name="diagnosis" class="form-control" rows="4" required maxlength="10000" placeholder="Document the nursing clinical judgment about the patient's needs or response.">{{ old('diagnosis') }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label" for="intervention">3. Intervention</label>
                <details class="mb-2"><summary class="text-primary">Intervention checklist</summary><p class="mt-2 mb-0">Describe the nursing actions, how and when they will be carried out, and any monitoring or coordination required. If selecting a standardized intervention, check the current NIC reference and local policy.</p></details>
                <textarea id="intervention" name="intervention" class="form-control" rows="4" required maxlength="10000" placeholder="Record the care and interventions carried out.">{{ old('intervention') }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label" for="outcome">4. Outcome</label>
                <details class="mb-2"><summary class="text-primary">Outcome checklist</summary><p class="mt-2 mb-0">Write a patient-centered, measurable result with a timeframe. Note the baseline, the indicator to reassess, and the target. When using standardized outcomes, consult the current NOC reference and local policy.</p></details>
                <textarea id="outcome" name="outcome" class="form-control" rows="4" required maxlength="10000" placeholder="Describe the measurable patient outcome and target timeframe.">{{ old('outcome') }}</textarea>
              </div>
              <div class="mb-3">
                <label class="form-label" for="evaluation">5. Evaluation</label>
                <details class="mb-2"><summary class="text-primary">Evaluation checklist</summary><p class="mt-2 mb-0">Compare the patient's current findings with the expected outcome. Record whether it was met, partly met, or not met, supporting evidence, and any reassessment or follow-up needed.</p></details>
                <textarea id="evaluation" name="evaluation" class="form-control" rows="4" required maxlength="10000" placeholder="Record the patient's response, progress toward outcomes, and any follow-up needed.">{{ old('evaluation') }}</textarea>
              </div>
              <p class="small text-muted mb-0">Quick prompts are reminders only. Use clinical judgment, current approved references, and your facility's policies.</p>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2"><a href="{{ route('nurse.show_patient', $patient) }}" class="btn btn-light">Cancel</a><button class="btn btn-primary">Save nursing process</button></div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@include('parklane.nurses.script')
