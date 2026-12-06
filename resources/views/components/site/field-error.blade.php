{{-- The server's error message under one form field.
     Usage: <x-site.field-error name="email" />  (the input uses aria-describedby="email-error").
     Add class="d-block" when there is no .is-invalid input just before it (e.g. a group of radios). --}}
@props(['name'])

@error($name)
    <div {{ $attributes->merge(['class' => 'invalid-feedback', 'id' => $name.'-error']) }}>{{ $message }}</div>
@enderror
