@if (config('alpine.csp'))
<script defer src="https://cdn.jsdelivr.net/npm/@@alpinejs/csp@3.16.2/dist/cdn.min.js" integrity="sha384-V/6+qWbzTJSzEweFWozPRF8In+k5cIL398rKMOn3YTJwFQAubV91vSnII3clycgX" crossorigin="anonymous"></script>
@else
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.16.2/dist/cdn.min.js" integrity="sha384-hTDKg8MgHALzleab34+W1b6UpW6tektVmHXleL5Ztz8x2WFIJeaJp6ixjNBjbrDY" crossorigin="anonymous"></script>
@endif