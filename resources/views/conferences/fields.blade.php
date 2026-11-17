<p class="text-secondary">{{ __('app.required_hint') }}</p>
<div class="mb-3">
    <label class="form-label" for="name">{{ __('app.name') }}</label>
    <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" type="text" maxlength="255" value="{{ old('name', $conference['name'] ?? '') }}" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="description">{{ __('app.description') }}</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" maxlength="5000" required>{{ old('description', $conference['description'] ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="lecturers">{{ __('app.lecturers') }}</label>
    <input class="form-control @error('lecturers') is-invalid @enderror" id="lecturers" name="lecturers" type="text" maxlength="255" value="{{ old('lecturers', $conference['lecturers'] ?? '') }}" required>
    @error('lecturers') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="row">
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="date">{{ __('app.date') }}</label>
        <input class="form-control flatpickr @error('date') is-invalid @enderror" id="date" name="date" type="text" placeholder="{{ __('app.date_placeholder') }}" value="{{ old('date', $conference['date'] ?? '') }}" required>
        @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="time">{{ __('app.time') }}</label>
        <input class="form-control @error('time') is-invalid @enderror" id="time" name="time" type="time" value="{{ old('time', $conference['time'] ?? '') }}" required>
        @error('time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="address">{{ __('app.address') }}</label>
    <input class="form-control @error('address') is-invalid @enderror" id="address" name="address" type="text" maxlength="255" value="{{ old('address', $conference['address'] ?? '') }}" required>
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
