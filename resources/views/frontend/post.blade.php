@extends('layouts.frontend')

@section('title', $post->title)

@section('content')
<article class="py-24 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-sm text-gray-500 font-medium tracking-widest uppercase mb-4">{{ $post->created_at->format('M d, Y') }}</p>
        <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-8 tracking-tight leading-tight">{{ $post->title }}</h1>
    </div>

    @if($post->image)
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <div class="relative rounded-3xl overflow-hidden aspect-w-16 aspect-h-9 shadow-2xl">
            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" loading="lazy" class="object-cover w-full h-full">
        </div>
    </div>
    @endif

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg prose-gray mx-auto prose-a:text-black hover:prose-a:text-gray-700">
            @php
                $safeContent = strip_tags((string) $post->content, '<p><br><b><strong><i><em><u><ul><ol><li><h1><h2><h3><h4><blockquote><a><img>');
                $safeContent = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $safeContent);
                $safeContent = preg_replace('/\s(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', ' $1="#"', $safeContent);
            @endphp
            {!! $safeContent !!}
        </div>

        <hr class="my-16 border-gray-100">

        <!-- Comments Section -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Comments ({{ $post->comments->count() }})</h2>
            
            @if($post->comments->count() > 0)
                <div class="space-y-8 mb-12">
                    @foreach($post->comments as $comment)
                        <div class="bg-gray-50 p-6 rounded-2xl flex gap-4">
                            <div class="h-10 w-10 bg-black text-white rounded-full flex items-center justify-center font-bold flex-shrink-0">
                                {{ strtoupper(substr($comment->author_name ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $comment->author_name ?? 'Anonymous' }}</h4>
                                <p class="text-xs text-gray-400 mb-2">{{ $comment->created_at->diffForHumans() }}</p>
                                <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 mb-12">Be the first to share your thoughts.</p>
            @endif

            <div class="bg-gray-50 border border-gray-100 p-8 rounded-3xl text-center">
                <p class="text-gray-500 font-medium">Comments for this luxury journal entry are currently closed.</p>
            </div>
            {{--
            <div class="bg-white border border-gray-200 p-8 rounded-3xl shadow-sm">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Leave a comment</h3>
                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="author_name" placeholder="Your Name" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent transition-all">
                        <input type="email" name="author_email" placeholder="Your Email" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent transition-all">
                    </div>
                    <textarea name="content" rows="4" placeholder="Your Comment" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent transition-all"></textarea>
                    <button type="submit" class="bg-black text-white px-8 py-3 rounded-xl text-sm font-bold tracking-wide hover:bg-gray-800 transition-all duration-300 transform hover:-translate-y-0.5 shadow-md">Post Comment</button>
                </form>
            </div>
            --}}
        </div>
    </div>
</article>
@endsection
