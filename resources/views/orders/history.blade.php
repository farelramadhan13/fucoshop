<x-layout>
    @slot('title', 'History Top Up')

    <section class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800 mb-4">
        <h3 class="text-xl font-semibold mb-6 text-blue-400">Riwayat Top Up</h3>
        <form action="" method="get" class="flex">
            <div class="grid grid-cols-3 gap-4 w-11/12">
                <div class="mb-3">
                    <label for="game_id" class="block mb-2">Pilih Game</label>
                    
                    <select name="game_id" id="game_id" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 focus:outline-0 @error('game_id') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                        @foreach($games as $game)
                            <option value="{{ $game->id }}" {{ old('game_id', request()->game_id ) == $game->id ? 'selected' : ''}}>{{ $game->name }}</option>
                        @endforeach
                    </select>
                    @error('game_id')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="id_game" class="block mb-2">ID Game</label>
                    <input type="text" name="id_game" id="id_game" value="{{ old('id_game', request()->id_game) }}" placeholder="ID Game" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('id_game') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                    @error('id_game')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="server_game" class="block mb-2">Server Game</label>
                    <input type="text" name="server_game" id="server_game" value="{{ old('server_game', request()->server_game) }}" placeholder="Server Game" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('server_game') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                    @error('server_game')
                        <p class="text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="flex justify-end items-center w-1/12">
                <button type="submit" class="hover:bg-blue-600 bg-blue-500 focus:ring-4 focus:ring-blue-700 rounded-lg text-sm px-6 py-2 font-semibold text-end @if($errors->any()) @else mt-4 @endif">Cari!</button>
            </div>
        </form>
    </section>

    <div class="overflow-hidden bg-gray-800 rounded-lg">
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-sm text-gray-400">
                <thead class="text-xs uppercase bg-gray-700 text-gray-400">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-center">No</th>
                        <th scope="col" class="px-4 py-3 text-center">Datetime</th>
                        <th scope="col" class="px-4 py-3 text-center">Title</th>
                        <th scope="col" class="px-4 py-3 text-center">Amount</th>
                        <th scope="col" class="px-4 py-3 text-center">Price</th>
                        <th scope="col" class="px-4 py-3 text-center">Status</th>
                        <th scope="col" class="px-4 py-3 text-center">Link</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach( $orders as $order )
                    <tr class="border-b border-gray-700 text-center">
                        <th scope="row" class="px-1 py-3">{{ $loop->iteration }}</th>
                        <td class="px-4 py-3">{{ $order->created_at }}</td>
                        <td class="px-4 py-3">{{ $order->title }}</td>
                        <td class="px-4 py-3">{{ $order->amount }}</td>
                        <td class="px-4 py-3">{{ $order->total_price }}</td>
                        <td class="px-4 py-3">
                            <span class="capitalize font-semibold text-gray-300">{{ $order->status }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="https://{{ $order->url }}" class="underline text-blue-500 hover:text-blue-600">https://{{ $order->url }}</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-2">

            </div>
        </div>
    </div>

</x-layout>