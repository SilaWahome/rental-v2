@php
    $announcement = $this->getAnnouncement();
@endphp

<x-filament-widgets::widget>
    @if($announcement)
        <x-filament::section>
            <div class="flex flex-col md:flex-row gap-6 items-center">
                @if($announcement->image)
                    <div class="w-full md:w-1/3 shrink-0">
                        <img src="{{ asset('storage/' . $announcement->image) }}" 
                             alt="{{ $announcement->title }}" 
                             class="w-full h-48 object-cover rounded-xl shadow-lg ring-1 ring-gray-950/5 dark:ring-white/10">
                    </div>
                @endif
                
                <div class="flex-1 space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 bg-primary-500/10 text-primary-600 dark:text-primary-400 text-[10px] font-bold uppercase tracking-wider rounded-md">
                            Latest Announcement
                        </span>
                        <span class="text-[10px] text-gray-400 font-medium">
                            {{ $announcement->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
                        {{ $announcement->title }}
                    </h2>

                    <div class="prose prose-sm dark:prose-invert max-w-none text-gray-600 dark:text-gray-400 line-clamp-3">
                        {!! $announcement->content !!}
                    </div>

                    <div class="pt-2">
                        <x-filament::button
                            href="{{ \App\Filament\Tenant\Resources\Announcements\AnnouncementResource::getUrl('view', ['record' => $announcement]) }}"
                            tag="a"
                            color="gray"
                            size="sm"
                            outlined
                        >
                            Read Full Announcement
                        </x-filament::button>
                    </div>
                </div>
            </div>
        </x-filament::section>
    @endif
</x-filament-widgets::widget>
