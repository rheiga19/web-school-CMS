@extends('layouts.app')

@section('content')
<div class="bg-slate-50 py-16">
    <div class="container mx-auto px-4">
        <article class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm overflow-hidden">
            @if($blog->image)
                <img src="{{ asset($blog->image) }}" 
                     alt="{{ $blog->title }}" 
                     class="w-full h-[500px] object-cover">
            @endif
            
            <div class="p-8 lg:p-12">
                <div class="flex items-center gap-4 mb-6">
                    <span class="bg-red-600 text-white text-sm font-medium px-3 py-1.5 rounded-full">
                        {{ $blog->category }}
                    </span>
                    <span class="text-slate-600 text-sm">
                        {{ $blog->created_at->format('M d, Y') }}
                    </span>
                </div>

                <h1 class="text-4xl font-bold text-slate-800 mb-6">
                    {{ $blog->title }}
                </h1>

                <div class="prose prose-lg max-w-none text-slate-600">
                    {!! $blog->content !!}
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
