<x-layout>
    @slot('title', 'Add Game')

    <div class="border border-gray-600 p-4 rounded-lg my-8 bg-gray-800 w-1/2 m-auto">
        <form action="{{ route('games.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <h3 class="text-2xl font-semibold mb-4">Add New Game</h3>

            <div class="mb-3">
                <label for="developer" class="block mb-2">Developer</label>
                <input type="text" name="developer" id="developer" value="{{ old('developer') }}" placeholder="Developer" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('developer') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('developer')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="name" class="block mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Name" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('name') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('name')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- <div class="mb-3">
                <label for="release_date" class="block mb-2">Release Date</label>
                <input type="date" name="release_date" value="{{ old('release_date') }}" id="release_date" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('release_date') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('release_date')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div> -->

            <div class="mb-3">
                <label for="description" class="block mb-2">Description</label>
                <textarea name="description" id="description" rows="5" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('description') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="icon" class="block mb-2">Icon</label>
                <input type="file" name="icon" id="icon" value="{{ old('icon') }}" placeholder="icon" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('icon') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('icon')
                    <p class="text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="banner" class="block mb-2">banner</label>
                <input type="file" name="banner" id="banner" value="{{ old('banner') }}" placeholder="banner" class="w-full block bg-gray-700 border border-gray-600 text-sm rounded-lg focus:ring focus:ring-blue-500 focus:border-blue-400 p-2 pl-3 focus:outline-0 @error('banner') border-red-600 focus:ring-red-600 focus:border-red-600 @enderror">
                @error('banner')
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