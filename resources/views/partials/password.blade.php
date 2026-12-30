<div class="pw">
    <input type="password" name="{{ $name ?? 'password' }}"
           autocomplete="{{ $autocomplete ?? 'current-password' }}"
           placeholder="{{ $placeholder ?? '' }}"
           @if(!empty($required)) required @endif
           @if(!empty($minlength)) minlength="{{ $minlength }}" @endif>
    <button type="button" data-toggle-pw aria-label="Tampilkan password">
        <svg class="eye" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="eye-off" hidden width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.5 10.5 0 0 1 12 19C5.5 19 2 12 2 12a18.5 18.5 0 0 1 4.06-5.06M9.9 4.24A9.8 9.8 0 0 1 12 4c6.5 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
    </button>
</div>