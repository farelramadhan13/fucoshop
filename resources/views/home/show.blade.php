<x-layout>
    @slot('title', 'Top Up Diamonds ' . $game->name)
    
    <div class="grid grid-cols-3 gap-8" x-data="{ packageName: 'Pilih Nominal Top Up!', packagePrice: 0, packageId: null }">
        <div class="">

            <div class="border border-gray-600 rounded-lg p-4 bg-gray-800">

                <div class="flex flex-row gap-4 mb-3">
                    <img src="{{ asset('storage/game/' . $game->icon) }}" class="rounded-lg w-32" alt="">
                    <div class="flex flex-col gap-2">
                        <span class="text-xs w-min font-semibold bg-blue-500 rounded-full px-2 py-0.5">{{ $game->developer }}</span>
                        <h3 class="text-xl font-semibold">{{ $game->name }}</h3>
                    </div>
                </div>

                <p class="text-sm text-gray-300">
                    {{ $game->description }}
                </p>

            </div>

        </div>
        
        <form action="{{ route('orders.store') }}" method="post" class="col-span-2">
            @csrf

            <input type="hidden" name="game_id" value="{{ $game->id }}">
            <input type="hidden" name="package_id" :value="packageId">

            <div class="flex flex-col gap-4">
                <div class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800">
                    <div class="flex flex-row gap-4 items-center mb-4">
                        <span class="block text-center pt-[0.1rem] font-semibold text-lg size-8 rounded-full bg-blue-500">1</span>
                        <h3 class="text-blue-400 font-semibold">Masukkan ID Pengguna</h3>
                    </div>
                    <div class="flex flex-row gap-4">
                        <div class="border border-blue-500 overflow-hidden rounded-md flex flex-row w-fit">
                            <div class="bg-blue-500 w-fit p-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="svg-icon" style="width: 1.2em; height: 1.2em;vertical-align: middle;fill: currentColor;overflow: hidden;" viewBox="0 0 1024 1024" version="1.1"><path d="M512 170.666667a170.666667 170.666667 0 0 1 170.666667 170.666666 170.666667 170.666667 0 0 1-170.666667 170.666667 170.666667 170.666667 0 0 1-170.666667-170.666667 170.666667 170.666667 0 0 1 170.666667-170.666666m0 426.666666c188.586667 0 341.333333 76.373333 341.333333 170.666667v85.333333H170.666667v-85.333333c0-94.293333 152.746667-170.666667 341.333333-170.666667z" fill=""/></svg>
                            </div>
                            <input type="text" name="id_game" value="{{ old('id_game') }}" placeholder="ID Pengguna" class="text-xs text-center focus:border-none focus:outline-none autofill:FALSE text-gray-200 w-44">
                        </div>
                        <div class="border border-blue-500 overflow-hidden rounded-md flex flex-row w-fit relative">
                            <input type="text" name="server_game" value="{{ old('server_game') }}" placeholder="ID Zona" class="text-xs text-center focus:border-none focus:outline-none autofill:FALSE w-28 text-gray-200">
                            <span class="absolute left-4 top-0.5">(</span>
                            <span class="absolute right-4 top-0.5">)</span>
                        </div>
                    </div>
                   
                    <ul class="mt-1 text-red-500 text-xs flex gap-4">
                        @error('id_game')
                            <li class="w-[13rem] text-wrap">*{{ $message }}</li>
                        @else
                            <li class="w-[13rem] text-wrap"></li>
                        @enderror 
                        @error('server_game')
                            <li>*{{ $message }}</li>
                        @enderror
                    </ul>

                </div>
                <div class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800">
                    <div class="flex flex-row gap-4 items-center mb-4">
                        <span class="block text-center pt-[0.1rem] font-semibold text-lg size-8 rounded-full bg-blue-500 @error('package_id') bg-red-500 @enderror">2</span>
                        <h3 class="text-blue-400 font-semibold @error('package_id') text-red-500 @enderror">
                            @error('package_id')
                                {{ $message }}
                            @else
                                Pilih Nominal Top Up
                            @enderror
                        </h3>
                    </div>
                    <div class="grid grid-cols-6 gap-3">
                        @foreach($packages as $pkg)
                            <button type="button" @click="packageName = '{{ $pkg->name }}'; packagePrice = {{ $pkg->price }}; packageId = {{ $pkg->id }}" class="border border-gray-500 rounded-md bg-blue-400/30 py-4 px-1 hover:border-blue-500 hover:bg-blue-400/50 focus:bg-blue-400 focus:text-gray-100 duration-300" {{ old('package_id') == $pkg->id ? 'autofocus' : '' }}>
                                <div class="flex flex-col justify-center items-center">
                                    <img src="{{ asset('storage/game/'. $pkg->image) }}" alt="" class="w-12">
                                    <p class="text-sm text-gray-300">{{ $pkg->name }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800">
                    <div class="flex flex-row gap-4 items-center mb-4">
                        <span class="block text-center pt-[0.1rem] font-semibold text-lg size-8 rounded-full bg-blue-500">3</span>
                        <h3 class="text-blue-400 font-semibold">Pembayaran</h3>
                    </div>
                    <div class="flex flex-row items-center justify-between border border-gray-600 p-4 py-3 rounded-md bg-gray-700">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-300" x-text="packageName" x-cloak></span>
                            <span>Rp. <span x-text="packagePrice" x-cloak></span></span>
                        </div>
                        <button type="submit" class="bg-blue-500 rounded-full px-6 py-1.5 text-sm h-fit hover:bg-blue-600">Beli Sekarang!</button>
                    </div>
                </div>
            
            </div>
        </form>

    </div>

</x-layout>