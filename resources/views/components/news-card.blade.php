@props(['post'])

<a
    href="{{ route('berita.show', $post['slug']) }}"
    class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden hover:border-light-primary hover:shadow-md transition-colors duration-state-change flex flex-col h-full"
>
    <img src="{{ asset($post['image']) }}" alt="{{ $post['title'] }}" class="w-full h-48 object-cover" loading="lazy">
    <div class="p-5 flex flex-col gap-2 flex-1">
        <span class="font-label text-label-sm text-light-secondary">{{ $post['category'] }} • {{ \App\Support\PortalData::formatDate($post['date']) }}</span>
        <h3 class="font-title text-title-md text-light-primary group-hover:underline">{{ $post['title'] }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $post['excerpt'] }}</p>
    </div>
</a>
