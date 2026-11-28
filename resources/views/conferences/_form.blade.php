@foreach ([
    'title' => ['text', 'conference_title'],
    'description' => ['textarea', 'conference_description'],
    'conference_date' => ['date', 'conference_date'],
    'address' => ['text', 'conference_address'],
] as $field => [$type, $label])
    <div class="mb-3">
        <label for="{{ $field }}" class="form-label">{{ __('site.' . $label) }}</label>

        @if ($type === 'textarea')
            <textarea id="{{ $field }}" name="{{ $field }}" rows="4"
                      class="form-control @error($field) is-invalid @enderror"
                      required>{{ old($field) }}</textarea>
        @else
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}"
                   value="{{ old($field) }}"
                   class="form-control @error($field) is-invalid @enderror"
                   @if ($type === 'text') maxlength="255" @endif required>
        @endif

        @error($field)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach