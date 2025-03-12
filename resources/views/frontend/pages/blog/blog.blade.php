@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-slate-50 to-white min-h-screen">
    <!-- Search Section -->
    <div class="container mx-auto px-4 py-16">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-slate-800 mb-4 animate-fade-in">Latest Updates & News</h1>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Stay informed with our latest news, events, and educational insights</p>
        </div>

        <div class="max-w-3xl mx-auto mb-16">
            <div class="bg-white rounded-2xl shadow-xl p-6 transform hover:shadow-2xl transition-all duration-300">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" 
                               id="searchBlog" 
                               placeholder="Search articles..." 
                               class="w-full px-6 py-4 bg-slate-50 rounded-xl border-0 focus:ring-2 focus:ring-red-500 transition-all duration-300">
                    </div>
                    <div class="md:w-48">
                        <select id="categoryFilter" 
                                class="w-full px-6 py-4 bg-slate-50 rounded-xl border-0 focus:ring-2 focus:ring-red-500 transition-all duration-300">
                            <option value="">All Categories</option>
                            <option value="news">News</option>
                            <option value="events">Events</option>
                            <option value="education">Education</option>
                        </select>
                    </div>
                    <button class="bg-red-600 text-white px-8 py-4 rounded-xl hover:bg-red-700 transition-colors duration-300 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Search
                    </button>
                </div>
            </div>
        </div>

        <!-- Blog Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if($blogs->count() > 0)
                @foreach($blogs as $blog)
                    <article class="bg-white rounded-2xl shadow-lg overflow-hidden group transform hover:-translate-y-2 transition-all duration-500">
                        <div class="relative aspect-w-16 aspect-h-9 overflow-hidden">
                            @if($blog->image)
                                <img src="{{ asset($blog->image) }}" 
                                     alt="{{ $blog->title }}" 
                                     class="w-full h-[250px] object-cover transform group-hover:scale-110 transition-transform duration-700">
                            @endif
                            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <span class="bg-red-600 text-white text-sm font-medium px-4 py-2 rounded-full shadow-lg">
                                    {{ $blog->category }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="flex items-center gap-4 text-sm text-slate-600">
                                <span class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $blog->created_at->format('M d, Y') }}
                                </span>
                            </div>

                            <h2 class="text-xl font-bold text-slate-800 group-hover:text-red-600 transition-colors duration-300">
                                {{ $blog->title }}
                            </h2>

                            <p class="text-slate-600 leading-relaxed line-clamp-3">
                                {{ Str::limit(strip_tags($blog->content), 150) }}
                            </p>

                            <a href="{{ route('blog.show', $blog->slug) }}" 
                               class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 transition-colors duration-300 group/link">
                                Read More 
                                <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="col-span-full">
                    <div class="bg-white rounded-2xl shadow-lg p-16 text-center max-w-2xl mx-auto transform hover:shadow-xl transition-all duration-300">
                        <svg class="w-24 h-24 text-slate-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        <h2 class="text-4xl font-bold text-slate-800 mb-4">Coming Soon</h2>
                        <p class="text-xl text-slate-600">Our blog content will be available shortly.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        <div class="mt-12 flex justify-center">
            <button class="px-6 py-3 bg-white text-red-600 rounded-xl border-2 border-red-600 hover:bg-red-50 transition-all duration-300 font-medium inline-flex items-center gap-2">
                Load More
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out forwards;
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out forwards;
    animation-delay: 0.2s;
    opacity: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchBlog');
    const categoryFilter = document.getElementById('categoryFilter');
    const blogGrid = document.querySelector('.grid');
    const loadMoreBtn = document.querySelector('button');

    let currentPage = 1;

    searchInput.addEventListener('input', debounce(filterBlogs, 300));
    categoryFilter.addEventListener('change', filterBlogs);
    loadMoreBtn.addEventListener('click', loadMore);

    function filterBlogs() {
        const searchTerm = searchInput.value.toLowerCase();
        const category = categoryFilter.value;
        
        // Reset to first page when filtering
        currentPage = 1;
        
        // Implement your search and filter logic here
        // You can make an AJAX call to your backend
        fetch(`/api/blogs/search?q=${searchTerm}&category=${category}&page=${currentPage}`)
            .then(response => response.json())
            .then(data => {
                updateBlogGrid(data);
            });
    }

    function loadMore() {
        currentPage++;
        // Implement load more logic
    }

    function updateBlogGrid(data) {
        // Update the blog grid with new data
    }

    // Debounce function to prevent too many API calls
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
});
</script>
@endsection
