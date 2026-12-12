/**
 * Medición (GA4 / Meta Pixel opcionales).
 * Alpine.js viene incluido con Livewire: no se importa aquí.
 */
const track = (event, params = {}) => {
    if (typeof window.gtag === 'function') {
        window.gtag('event', event, params);
    }

    if (typeof window.fbq === 'function') {
        const fbEvents = { generate_lead: 'Lead', contact: 'Contact' };
        if (fbEvents[event]) {
            window.fbq('track', fbEvents[event], params);
        } else {
            window.fbq('trackCustom', event, params);
        }
    }
};

window.track = track;

// `contact` al hacer clic en cualquier enlace de WhatsApp; `sponsor_click` en el auspiciador.
document.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (!link) return;

    if (link.href.includes('wa.me/')) {
        track('contact', { method: 'whatsapp', location: link.dataset.track || 'link' });
    }

    if (link.dataset.track === 'sponsor') {
        track('sponsor_click', { sponsor: link.hostname });
    }
});

// `generate_lead` cuando el formulario de contacto se envía con éxito.
window.addEventListener('lead-generated', (event) => {
    track('generate_lead', event.detail ?? {});
});
