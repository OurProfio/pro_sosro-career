@if (filled(config('services.turnstile.site_key')))
    <div {{ $attributes->merge(['class' => 'flex flex-col items-center w-full max-w-full overflow-x-clip']) }}>
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-language="id"></div>
        @error('cf-turnstile-response')
            <x-input-error :message="$message" />
        @enderror
    </div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
