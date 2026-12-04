<x-layout>
    @slot('title', 'Package Game')

    <div class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800">

        <div class="flex flex-row gap-4 items-center mb-4">
            <span class="flex items-center justify-center font-semibold text-lg size-8 rounded-full bg-blue-500">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#fff" height="1.2em" width="1.2em" version="1.1" id="Capa_1" viewBox="0 0 233.238 233.238" xml:space="preserve">
                    <path d="M53.329,192.233c27.104,0,49.47-20.226,52.866-46.405h20.847c3.397,26.18,25.762,46.405,52.867,46.405  c29.453,0,53.329-23.876,53.329-53.329c0-28.574-22.474-51.896-50.709-53.263v-0.066h-51.845  c2.998-12.662,14.391-22.114,27.958-22.114h20.609V41.005h-20.609c-25.982,0-47.489,19.461-50.748,44.569H50.709v0.066  C22.474,87.007,0,110.33,0,138.904C0,168.357,23.876,192.233,53.329,192.233z M195.011,112.791c5.418,0,9.809,4.393,9.809,9.81  c0,5.418-4.391,9.811-9.809,9.811s-9.809-4.393-9.809-9.811C185.202,117.185,189.593,112.791,195.011,112.791z M195.011,139.607  c5.418,0,9.809,4.391,9.809,9.81c0,5.417-4.391,9.81-9.809,9.81s-9.809-4.393-9.809-9.81  C185.202,143.997,189.593,139.607,195.011,139.607z M164.629,112.791c5.418,0,9.809,4.393,9.809,9.81  c0,5.418-4.391,9.811-9.809,9.811c-5.418,0-9.809-4.393-9.809-9.811C154.82,117.185,159.211,112.791,164.629,112.791z   M164.629,139.607c5.418,0,9.809,4.391,9.809,9.81c0,5.417-4.391,9.81-9.809,9.81c-5.418,0-9.809-4.393-9.809-9.81  C154.82,143.997,159.211,139.607,164.629,139.607z M28.256,129.21h16.013v-15.184h14.54v15.184h14.356v14.538H58.808v15.185h-14.54  v-15.185H28.256V129.21z"/>
                </svg>
            </span>
            <h3 class="text-blue-400 font-semibold text-xl">List Game</h3>
        </div>

        <ul class="grid grid-cols-7 text-center mt-3 gap-8">
            @foreach( $games as $game )
                <li>
                    <a href="{{ route('packages.show', $game->id) }}" class="group">
                        <div class="bg-slate-800 rounded-lg overflow-hidden p-4 border border-gray-600 h-full flex flex-col items-center justify-between">
                            <img src="{{ asset('storage/game/'. $game->icon) }}" class="rounded-lg" alt="">
                            <div class="my-3 flex-1">
                                <span class="text-xs font-medium text-gray-300">{{ $game->developer }}</span>
                                <h3 class="font-semibold">{{ $game->name }}</h3>
                            </div>
                            <button class="border border-blue-400 text-blue-400 font-semibold w-full rounded-md text-xs py-[0.2rem] mt-2 group-hover:bg-blue-400 group-hover:text-gray-50 duration-500">See Package</button>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>

    </div>
</x-layout>