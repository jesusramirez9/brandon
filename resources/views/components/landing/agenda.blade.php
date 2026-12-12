<section id="agenda" class="pb-20 sm:pb-28">
    <div class="container-site">
        <x-landing.heading :eyebrow="setting('agenda_eyebrow')" :title="e(setting('agenda_title'))" :note="setting('agenda_note')" tone="violet" />

        <div class="mt-10">
            <livewire:agenda />
        </div>
    </div>
</section>
