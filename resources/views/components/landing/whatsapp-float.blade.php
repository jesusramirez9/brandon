@use('App\Support\Landing')

<a href="{{ Landing::whatsappUrl(setting('wa_float_message')) }}" target="_blank" rel="noopener" data-track="flotante"
    aria-label="Escríbenos por WhatsApp"
    class="fixed bottom-5 right-5 z-40 flex size-[60px] items-center justify-center rounded-full bg-wa text-white shadow-lg animate-wa-pulse transition hover:scale-105">
    <x-icon.whatsapp class="size-8" />
</a>
