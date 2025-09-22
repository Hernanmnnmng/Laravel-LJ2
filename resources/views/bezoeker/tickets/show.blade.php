<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $event->name }} - Select Tickets
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Event Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $event->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ $event->description }}</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ $event->start_date->format('M d') }} - {{ $event->end_date->format('M d, Y') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ $event->location }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Saturday Tickets -->
            @if($saturdayTickets->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h4 class="text-lg font-semibold text-gray-900">Zaterdag Tickets</h4>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($saturdayTickets as $ticket)
                        <div class="border rounded-lg p-4 {{ $ticket->isAvailable() ? 'border-gray-300 hover:border-orange-500 hover:shadow-md transition-all' : 'border-gray-200 bg-gray-50' }}">
                            <div class="flex justify-between items-start mb-2">
                                <h5 class="font-semibold text-gray-900">{{ $ticket->name }}</h5>
                                <span class="text-lg font-bold text-orange-600">{{ $ticket->formatted_price }}</span>
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-3">{{ $ticket->description }}</p>
                            
                            <div class="flex items-center justify-between text-sm">
                                @if($ticket->isAvailable())
                                    <span class="text-green-600">{{ $ticket->available_quantity }} available</span>
                                    <a href="{{ route('bezoeker.tickets.purchase', [$event, $ticket]) }}" 
                                       class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Buy Now
                                    </a>
                                @else
                                    <span class="text-red-600">Sold Out</span>
                                    <button disabled class="bg-gray-400 text-white font-bold py-2 px-4 rounded text-sm cursor-not-allowed">
                                        Sold Out
                                    </button>
                                @endif
                            </div>

                            @if($ticket->features)
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($ticket->features as $feature)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $feature }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Sunday Tickets -->
            @if($sundayTickets->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h4 class="text-lg font-semibold text-gray-900">Zondag Tickets</h4>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($sundayTickets as $ticket)
                        <div class="border rounded-lg p-4 {{ $ticket->isAvailable() ? 'border-gray-300 hover:border-orange-500 hover:shadow-md transition-all' : 'border-gray-200 bg-gray-50' }}">
                            <div class="flex justify-between items-start mb-2">
                                <h5 class="font-semibold text-gray-900">{{ $ticket->name }}</h5>
                                <span class="text-lg font-bold text-orange-600">{{ $ticket->formatted_price }}</span>
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-3">{{ $ticket->description }}</p>
                            
                            <div class="flex items-center justify-between text-sm">
                                @if($ticket->isAvailable())
                                    <span class="text-green-600">{{ $ticket->available_quantity }} available</span>
                                    <a href="{{ route('bezoeker.tickets.purchase', [$event, $ticket]) }}" 
                                       class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        Buy Now
                                    </a>
                                @else
                                    <span class="text-red-600">Sold Out</span>
                                    <button disabled class="bg-gray-400 text-white font-bold py-2 px-4 rounded text-sm cursor-not-allowed">
                                        Sold Out
                                    </button>
                                @endif
                            </div>

                            @if($ticket->features)
                            <div class="mt-3 pt-3 border-t border-gray-200">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($ticket->features as $feature)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $feature }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <div class="mt-6 text-center">
                <a href="{{ route('bezoeker.tickets.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    ← Back to Events
                </a>
            </div>
        </div>
    </div>
</x-app-layout>