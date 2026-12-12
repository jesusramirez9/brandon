@use('App\Support\Landing')
@php
    $sponsor = [
        '@type' => 'Organization',
        'name' => setting('sponsor_name'),
        'url' => setting('sponsor_url', 'https://trepstom.com'),
    ];

    $group = [
        '@context' => 'https://schema.org',
        '@type' => ['MusicGroup', 'PerformingGroup'],
        'name' => setting('artist_name'),
        'url' => url('/'),
        'image' => asset('media/img-a.jpeg'),
        'description' => setting('tagline'),
        'genre' => 'Cumbia peruana',
        'telephone' => '+'.Landing::whatsapp(),
        'areaServed' => ['@type' => 'Country', 'name' => 'Perú'],
        'sameAs' => array_values(Landing::socials()),
        'sponsor' => $sponsor,
    ];

    $faq = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => Landing::data()['faqs']->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
        ])->values()->all(),
    ];

    $events = Landing::upcomingShows()->map(fn ($show) => array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'MusicEvent',
        'name' => $show->title,
        'startDate' => $show->startsAt()->toIso8601String(),
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'location' => [
            '@type' => 'Place',
            'name' => $show->venue,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $show->city, 'addressCountry' => 'PE'],
        ],
        'performer' => ['@type' => 'MusicGroup', 'name' => setting('artist_name')],
        'description' => $show->ticket_info,
        'url' => url('/#agenda'),
    ]))->values()->all();

    $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
@endphp

<script type="application/ld+json">{!! json_encode($group, $flags) !!}</script>
@if (! empty($faq['mainEntity']))
<script type="application/ld+json">{!! json_encode($faq, $flags) !!}</script>
@endif
@foreach ($events as $event)
<script type="application/ld+json">{!! json_encode($event, $flags) !!}</script>
@endforeach
