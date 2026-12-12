@use('App\Support\Landing')

<section id="contacto" class="bg-linear-to-b from-ink via-[#170a28] to-ink py-20 sm:py-28">
    <div class="container-site grid gap-10 lg:grid-cols-[1fr_1.3fr] lg:gap-16">
        <div>
            <x-landing.heading :eyebrow="setting('contact_eyebrow')" :title="e(setting('contact_title'))" :note="setting('contact_text')" />

            <a href="{{ Landing::whatsappUrl(setting('wa_float_message')) }}" target="_blank" rel="noopener" data-track="contacto"
                class="card mt-8 flex items-center gap-5 p-6 transition hover:border-wa">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-wa text-white"><x-icon.whatsapp class="size-7" /></span>
                <span>
                    <span class="eyebrow block text-wa">WhatsApp · Booking</span>
                    <span class="mt-1 block font-display text-[36px] leading-none">{{ Landing::whatsappDisplay() }}</span>
                </span>
            </a>
        </div>

        <livewire:contact-form />
    </div>
</section>
