<x-filament-panels::page>
    <div class="space-y-6">
        @if($contacts->isEmpty())
            <div class="p-6 text-center text-gray-500 dark:text-gray-400">
                <x-heroicon-o-user-group class="mx-auto h-12 w-12 mb-4 opacity-40" />
                <p class="text-lg font-medium">No contacts available yet.</p>
                <p class="text-sm">Please check back later or contact the property manager.</p>
            </div>
        @else
            {{-- Group by role --}}
            @foreach($contacts->groupBy('role') as $role => $roleContacts)
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
                    <div class="bg-primary-600 dark:bg-primary-700 px-4 py-3">
                        <h2 class="text-white font-semibold text-sm tracking-wide uppercase">{{ $role }}</h2>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($roleContacts as $contact)
                            <div class="flex items-center justify-between px-4 py-4 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $contact->name }}</p>
                                    @if($contact->availability)
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            <x-heroicon-o-clock class="inline h-3 w-3 mr-1" />
                                            {{ $contact->availability }}
                                        </p>
                                    @endif
                                </div>
                                <a
                                    href="tel:{{ $contact->phone }}"
                                    class="inline-flex items-center gap-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 text-sm font-medium transition-colors"
                                >
                                    <x-heroicon-o-phone class="h-4 w-4" />
                                    {{ $contact->phone }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-filament-panels::page>
