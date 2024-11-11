<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Events Guna Cipta</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($event as $item)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="aspect-w-16 aspect-h-9">
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold mb-2">{{ $item->name }}</h3>
                    <p class="text-gray-600 mb-4">{{ $item->description }}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-500">
                        <span>{{ Carbon\Carbon::parse($item->event_date)->format('F j, Y') }}</span>
                        <span>{{ $item->location }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
