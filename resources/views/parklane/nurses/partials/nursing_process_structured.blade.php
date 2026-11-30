@php
  $formatNursingProcessValue = function ($value) use (&$formatNursingProcessValue) {
    if (is_array($value)) {
      if (array_is_list($value)) {
        return implode(', ', array_filter(array_map($formatNursingProcessValue, $value), fn ($part) => $part !== ''));
      }

      $parts = [];
      foreach ($value as $key => $item) {
        $formatted = $formatNursingProcessValue($item);
        if ($formatted !== '') {
          $parts[] = \Illuminate\Support\Str::headline((string) $key).': '.$formatted;
        }
      }

      return implode(' · ', $parts);
    }

    return is_scalar($value) ? trim((string) $value) : '';
  };
@endphp

@foreach(config('nursing_process.stages') as $stageKey => $stage)
  @php($stageData = data_get($structuredData, $stageKey, []))
  @php($stageHasContent = collect($stage['groups'])->contains(function ($group) use ($stageData, $formatNursingProcessValue) {
    return collect($group['fields'])->contains(function ($field) use ($group, $stageData, $formatNursingProcessValue) {
      return $formatNursingProcessValue(data_get($stageData, [$group['key'], $field['key']])) !== ''
        || (!empty($field['other']) && $formatNursingProcessValue(data_get($stageData, [$group['key'], $field['key'].'_other'])) !== '');
    });
  }))
  @if($stageHasContent)
    <details class="border rounded-3 mb-2">
      <summary class="p-3 fw-semibold">{{ $stage['label'] }}</summary>
      <div class="px-3 pb-3">
        @foreach($stage['groups'] as $group)
          @php($groupHasContent = collect($group['fields'])->contains(function ($field) use ($group, $stageData, $formatNursingProcessValue) {
            return $formatNursingProcessValue(data_get($stageData, [$group['key'], $field['key']])) !== ''
              || (!empty($field['other']) && $formatNursingProcessValue(data_get($stageData, [$group['key'], $field['key'].'_other'])) !== '');
          }))
          @if($groupHasContent)
            <section class="mb-3">
              <h6 class="text-primary">{{ $group['title'] }}</h6>
              @foreach($group['fields'] as $field)
                @php($rawFieldValue = data_get($stageData, [$group['key'], $field['key']]))
                @php($fieldValue = $formatNursingProcessValue($rawFieldValue))
                @if(in_array($field['type'], ['checks', 'multi_select'], true) && is_array($rawFieldValue) && $rawFieldValue !== [])
                  <div class="mb-2">
                    <strong>{{ $field['label'] }}:</strong>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                      @foreach($rawFieldValue as $selectedOption)
                        <label class="form-check form-check-inline mb-0">
                          <input class="form-check-input" type="checkbox" checked disabled>
                          <span class="form-check-label">{{ $selectedOption }}</span>
                        </label>
                      @endforeach
                    </div>
                  </div>
                @elseif($fieldValue !== '')
                  <p class="mb-1"><strong>{{ $field['label'] }}:</strong> <span class="text-break" style="white-space:pre-line">{{ $fieldValue }}</span></p>
                @endif
                @if(!empty($field['other']))
                  @php($otherValue = $formatNursingProcessValue(data_get($stageData, [$group['key'], $field['key'].'_other'])))
                  @if($otherValue !== '')
                    <p class="mb-1"><strong>{{ $field['label'] }} — other:</strong> <span class="text-break">{{ $otherValue }}</span></p>
                  @endif
                @endif
              @endforeach
            </section>
          @endif
        @endforeach
      </div>
    </details>
  @endif
@endforeach
