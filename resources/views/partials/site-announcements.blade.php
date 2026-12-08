@php($siteAnnouncements = $siteAnnouncements ?? app(\App\Services\Settings\AnnouncementManager::class)->visibleTo($announcementViewer ?? null))

@if ($siteAnnouncements->isNotEmpty())
    <section aria-label="Pengumuman" class="border-b border-blue-200 bg-blue-50">
        <div class="mx-auto max-w-7xl divide-y divide-blue-200 px-4 sm:px-6 lg:px-8">
            @foreach ($siteAnnouncements as $siteAnnouncement)
                <article class="break-words py-3 text-sm text-blue-950">
                    <h2 class="font-bold">{{ $siteAnnouncement->title }}</h2>
                    <p class="mt-1 whitespace-pre-line">{{ $siteAnnouncement->body }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
