@props(['album'])

<article class="group">
    <a href="{{ route('gallery.show', $album) }}" class="block focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand-600">
        <div class="relative aspect-4/3 overflow-hidden bg-paper-deep">
            <img src="{{ $album->coverUrl() }}"
                 alt="Sampul album {{ $album->name }}"
                 loading="lazy"
                 class="size-full object-cover transition group-hover:brightness-95">
        </div>

        <div class="pt-3">
            <p class="text-xs text-muted">
                {{ $album->category->label() }} &middot; {{ $album->photos_count ?? $album->photos()->count() }} foto
            </p>

            <h3 class="mt-1 font-serif text-xl leading-snug font-semibold text-ink transition group-hover:text-brand-700">
                {{ $album->name }}
            </h3>
            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-muted">
                {{ $album->description }}
            </p>
            <p class="mt-2 text-xs text-muted">{{ $album->formattedEventDate() }}</p>
        </div>
    </a>
</article>
