<x-layout>
    @slot('title', 'Add Package - '. $game->name)

    <div class="border border-gray-600 p-4 rounded-lg my-8 bg-gray-800 w-1/2 m-auto">
        <form action="{{ route('packages.update', $package) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')

            <h3 class="text-2xl font-semibold mb-4">Edit Package - <span class="text-blue-400">{{ $game->name }}</span></h3>

            <input type="hidden" name="game_id" value="{{ $game->id }}">
            <div class="mb-3">
                <label for="name" class="block mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $package->name) }}" placeholder="Name" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('name') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('name')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="amount" class="block mb-2">Amount</label>
                <input type="number" name="amount" id="amount" value="{{ old('amount', $package->amount) }}" placeholder="87" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('amount') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('amount')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="block mb-2">Price</label>
                <input type="number" name="price" id="price" value="{{ old('price', $package->price) }}" placeholder="120000" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('price') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('price')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="image" class="block mb-2">Image</label>
                <input type="file" name="image" id="image" value="{{ old('image') }}" placeholder="image" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('image') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('image')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('games.index') }}" class="flex justify-center items-center hover:bg-red-700 bg-red-600 focus:ring-4 focus:ring-red-800 rounded-lg text-sm px-6 py-2 font-semibold text-end   ">Back</a>
                <button type="submit" class="flex justify-center items-center hover:bg-blue-600 bg-blue-500 focus:ring-4 focus:ring-blue-700 rounded-lg text-sm px-6 py-2 font-semibold text-end">Save</button>
            </div>
        </form>
    </div>
</x-layout>