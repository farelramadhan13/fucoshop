<x-layout>
    @slot('title', 'Game Top Up')

    <div class="py-6">
        <div class="flex flex-col gap-2">
            <span class="uppercase text-xs tracking-widest text-blue-400">Game Populer</span>
            <h3 class="text-3xl font-semibold">Trending Sekarang</h3>
        </div>
    </div>

    <ul class="grid grid-cols-6 text-center mt-3 gap-8">
        @foreach( $games as $game )
            <li>
                <a href="{{ route('home.show', $game) }}" class="group">
                    <div class="bg-gray-800 rounded-lg overflow-hidden p-4 border border-gray-600">
                        <img src="{{ asset('storage/game/'. $game->icon) }}" class="rounded-lg" alt="">
                        <div class="flex flex-col my-3">
                            <span class="text-xs font-medium text-gray-300">{{ $game->developer }}</span>
                            <h3 class="text-md font-semibold">{{ $game->name }}</h3>
                        </div>
                        <button class="border border-blue-400 text-blue-400 font-semibold w-full rounded-md text-xs uppercase py-[0.2rem] mt-2 group-hover:bg-blue-400 group-hover:text-gray-50 duration-500">Top Up</button>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>

</x-layout>