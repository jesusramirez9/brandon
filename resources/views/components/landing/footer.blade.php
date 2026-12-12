<footer class="border-t border-white/10 py-10">
    <div class="container-site flex flex-col gap-4 text-sm text-muted sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="font-display text-2xl uppercase text-white">{{ setting('artist_name') }}</p>
            <p class="mt-1">{{ setting('social_handle') }}</p>
        </div>
        <p>
            En colaboración con
            <a href="{{ setting('sponsor_url', 'https://trepstom.com') }}" target="_blank" rel="noopener" data-track="sponsor" class="font-bold text-gold hover:underline">{{ setting('sponsor_name') }}</a>
        </p>
    </div>
</footer>
