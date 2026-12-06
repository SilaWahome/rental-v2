@extends('layouts.frontend')

@section('title', 'Blog')

@section('content')
<div class="py-24 bg-white/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">Our Journal</h1>
            <p class="mt-4 text-xl text-gray-500">Insights, news, and tips about living your best life in our properties.</p>
        </div>

        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                @foreach($posts as $post)
                    <article class="flex flex-col items-start justify-between group cursor-pointer" onclick="window.location='{{ route('blog.show', $post) }}'">
                        <div class="relative w-full">
                            <div class="aspect-w-16 aspect-h-9 sm:aspect-w-2 sm:aspect-h-1 lg:aspect-w-3 lg:aspect-h-2 relative overflow-hidden rounded-2xl bg-gray-100">
                                @if($post->image)
                                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-tr from-gray-200 to-gray-100 flex items-center justify-center group-hover:scale-105 transition-transform duration-700">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1l2.293-2.293A1 1 0 0121 5.414v13.172a1 1 0 01-1.707.707L17 17v1a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="max-w-xl">
                            <div class="mt-6 flex items-center gap-x-4 text-xs">
                                <time datetime="{{ $post->created_at->format('Y-m-d') }}" class="text-gray-500">{{ $post->created_at->format('M d, Y') }}</time>
                            </div>
                            <div class="group relative">
                                <h3 class="mt-3 text-2xl font-bold leading-6 text-gray-900 group-hover:text-gray-600 transition-colors">
                                    <a href="{{ route('blog.show', $post) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-gray-600">
                                    {{ Str::limit(strip_tags($post->content), 150) }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            
            <div class="mt-16 text-center">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm mx-auto max-w-2xl">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <h3 class="text-xl font-medium text-gray-900">No stories yet</h3>
                <p class="text-gray-500 mt-2">Check back soon for latest news and insights.</p>
            </div>
        @endif
    </div>
</div>
@endsection
