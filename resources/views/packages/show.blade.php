<x-layout>
    @slot('title', 'Package ' . $game->name)

    <div class="grid grid-cols-3 gap-8">
        <div class="col-span-2 flex flex-col gap-4">

            <div class="border border-gray-600 rounded-lg p-6 pb-7 bg-gray-800">

                <div class="flex flex-row gap-4 items-center mb-4 ">
                    <span class="grid place-items-center pt-[0.1rem] font-semibold text-lg size-8 px-1.5 rounded-full bg-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#fff" height="1.2em" width="1.2em" version="1.1" id="Layer_1" viewBox="0 0 64 64" enable-background="new 0 0 64 64" xml:space="preserve">
                            <path id="Diamond" d="M63.6870499,18.5730648L48.7831497,4.278266c-0.1855011-0.1758003-0.4316025-0.4813001-0.6870003-0.4813001  H15.9037514c-0.2553005,0-0.5014,0.3054998-0.6870003,0.4813001l-14.9038,14.1908998  c-0.374,0.3535004-0.4184,0.9855995-0.1025,1.3917999c0.21,0.2703991,30.8237991,39.7256012,31.0517006,39.9812012  c0.1022987,0.1149979,0.2402992,0.2215996,0.3428001,0.266098c0.2763996,0.1206017,0.5077,0.1296997,0.7900982,0.0065002  c0.1025009-0.0444984,0.2404022-0.1348991,0.3428001-0.2499008c0.0151024-0.0168991,0.0377007-0.0224991,0.0517006-0.0404968  L63.789547,19.9121666C64.1054459,19.5058651,64.0610504,18.9265652,63.6870499,18.5730648z M15.6273508,6.4344659  l4.9945002,11.3625011H3.6061509L15.6273508,6.4344659z M24.0795517,17.7969666l7.9203987-11.2617006l7.9204979,11.2617006  H24.0795517z M40.7191467,19.7969666l-8.7191963,34.8769989l-8.719099-34.8769989H40.7191467z M33.9257507,5.7969656h12.5423012  l-4.8240013,10.9746008L33.9257507,5.7969656z M22.3559513,16.7715664L17.53195,5.7969656h12.5423012L22.3559513,16.7715664z   M21.2191505,19.7969666l8.6596012,34.638401L2.975451,19.7969666H21.2191505z M42.7808495,19.7969666h18.2436981  l-26.9032974,34.638401L42.7808495,19.7969666z M43.3781471,17.7969666l4.9944992-11.3625011l12.0212021,11.3625011H43.3781471z"/>
                        </svg>
                    </span>

                    <h3 class="text-blue-400 font-semibold text-xl min-w-max">List Package <span class="text-gray-300">{{ $game->name }}</span></h3>

                    <div class="w-full flex justify-end">
                        <a href="{{ route('packages.create', $game) }}" class="w-max flex justify-center items-center hover:bg-blue-600 bg-blue-500 focus:ring-4 focus:ring-blue-700 rounded-lg text-sm px-4 py-2">+ Add Package</a>
                    </div>
                </div>

                <form action="" method="get">
                    <div class="grid grid-cols-6 gap-3">
                        @foreach($packages as $pkg )
                            <button type="submit" name="package" value="{{ $pkg->id }}" class="border border-gray-500 rounded-md bg-blue-400/30 py-4 px-1 hover:border-blue-500 hover:bg-blue-400/50 focus:bg-blue-400 focus:text-gray-100 duration-300 @if(!request()->package && $loop->first) bg-blue-400/80 @endif @if(request()->package == $pkg->id) bg-blue-400/80 @endif">
                                <div class="flex flex-col justify-center items-center">
                                    <img src="{{ asset('storage/game/'. $pkg->image) }}" alt="" class="w-12">
                                    <p class="text-sm text-gray-300">{{ $pkg->name }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </form>

            </div>

        </div>

        <div class="">

            <div class="border border-gray-600 rounded-lg p-4 bg-gray-800">

                <div class="flex flex-row gap-4 mb-3">
                    <img src="{{ asset('storage/game/' . ($package->image  ?? 'packages/white-cart.jpg')) }}" class="rounded-lg w-32 border border-blue-500 bg-blue-400/35" alt="">
                    <div class="flex flex-col gap-2">
                        <span class="text-xs w-max font-semibold bg-blue-500 rounded-full px-2 py-0.5">{{ $game->name }}</span>
                        <h3 class="text-xl font-semibold">{{ $package->name ?? 'Belum Tersedia'}} ( <span class="text-blue-400">{{ $package->amount ?? 0 }}</span> )</h3>
                        <h3 class="text-xl font-semibold text-blue-400">Rp. {{ $package->price ?? 0 }}</h3>
                    </div>
                </div>
                
                @if($package)
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('packages.edit', $package) }}" class=" flex justify-center items-center hover:bg-blue-600 bg-blue-500 focus:ring-4 focus:ring-blue-700 rounded-lg text-sm px-4 py-2 font-semibold">Edit Package</a>
                    
                    <button @click="modal = !modal; modalHeader = 'Delete Package {{$package->name}}'; modalBody = 'Are you sure you want to delete this package?'; modalAction = '{{ route('packages.destroy', $package) }}'" class="flex justify-center items-center hover:bg-red-800 bg-red-700 focus:ring-4 focus:ring-red-800 rounded-lg text-sm px-5 py-1.5 font-semibold text-end">Delete</button>
                </div>
                @endif
            </div>

        </div>


    </div>

</x-layout>