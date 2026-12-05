{{-- The server's error message under one form field.
     Usage: <x-site.field-error name="email" />  (the input uses aria-describedby="email-error") --}}
@props(['name'])

@error($name)
    <div class="invalid-feedback" id="{{ $name }}-error">{{ $message }}</div>
@enderror
