<div class="container mx-auto px-4 py-12">
    <h2 class="text-2xl md:text-3xl font-bold text-center mb-10 text-gray-800">Link Terkait</h2>
    
    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-6">
        @foreach($linkTerkaits as $link)
        <div class="transform transition-all duration-300 hover:scale-105">
            <a href="{{ $link->url }}" 
               class="group block w-full bg-white p-4 rounded-xl shadow-sm hover:shadow-lg transition-all duration-300" 
               
               target="_blank"
               rel="noopener noreferrer">
                <img src="{{ $link->image }}" 
                     alt="{{ $link->nama }}" 
                     class="w-full h-24 object-contain rounded-lg"
                     loading="lazy">
                <p class="mt-2 text-sm text-center text-gray-600">
                    {{ Str::limit($link->nama, 30) }}
                </p>
            </a>
        </div>
        @endforeach
    </div>
</div>
