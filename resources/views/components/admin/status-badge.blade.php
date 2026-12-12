@props(['status'])

<span @class([
    'inline-flex rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider',
    'bg-gold text-[#1a1020]' => $status === 'nueva',
    'bg-violet/25 text-white' => $status === 'contactado',
    'bg-white/10 text-muted' => $status === 'cerrado',
])>{{ \App\Models\BookingRequest::STATUSES[$status] ?? $status }}</span>
