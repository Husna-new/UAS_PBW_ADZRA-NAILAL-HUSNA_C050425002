@props(['status'])

<span
    role="status"
    @class([
        'inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm whitespace-nowrap',
        \App\Support\PortalFormat::badgeClass((string) $status),
    ])
>{{ $status }}</span>
