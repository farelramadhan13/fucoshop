<x-layout>

    @slot('title', 'Login Admin') 
    <div class="grid place-items-center h-[95vh]">
        <div class="border border-gray-600 bg-gray-800 p-6 rounded-lg w-72">
            <form action="{{ route('login') }}" method="post">
                @csrf
                <h3 class="text-2xl font-semibold text-center mb-6">Login Admin</h3>

                <div class="mb-4 flex flex-col gap-2">
                    <label for="email" class="capitalize">email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="px-2 py-1.5 text-sm border border-blue-500 rounded-md duration-300 focus:outline-0 focus:ring-4 focus:ring-blue-400/35 @error('email') border-red-600 focus:ring-red-500/35 @enderror">
                    @error('email')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-8 flex flex-col gap-2">
                    <label for="password" class="capitalize">password</label>
                    <input type="password" name="password" id="password" value="{{ old('password') }}" class="px-2 py-1.5 text-sm border border-blue-500 rounded-md duration-300 focus:outline-0 focus:ring-4 focus:ring-blue-400/35 @error('password') border-red-600 focus:ring-red-500/35 @enderror">
                    @error('password')
                        <div class="text-sm text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-lg py-1.5 bg-blue-500 focus:bg-blue-600 font-semibold">Login</button>
            </form>
        </div>
    </div>

</x-layout>