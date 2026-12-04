<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <link rel="shortcut icon" href="{{ asset('assets/img/fucoshop.png') }}" type="image/x-icon">
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title ? $title .' - '. config('app.name') : config('app.name')}}</title>
</head>
<body class="bg-gray-900 text-gray-50" x-data="{ modal: false, modalHeader : 'Header', modalBody: 'Body', modalAction: '' }">
    
    @if(!request()->routeIs('loginView'))
        @include('layouts.navbar')
    @endif

    @if(str_contains(request()->uri()->path(), 'admin') && !request()->routeIs('loginView'))
        <div class="bg-slate-800 border-t border-gray-500 px-12 py-2 flex justify-between items-center">
            <h3 class="text-xl font-semibold"><span class="text-blue-400">Admin</span> {{ auth()->user()->name ?? ''}}</h3>

            <ul class="flex items-center text-sm">
                <li>
                    <a href="{{ route('admin.index') }}" class="text-gray-400 border-x-2 border-gray-600 px-3 hover:text-gray-300 
                        @if(request()->routeIs('admin.index')) text-slate-200 @endif
                    ">Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('games.index') }}" class="text-gray-400 border-r-2 border-gray-600 px-3 hover:text-gray-300 
                        @if(request()->routeIs('games.*')) text-slate-200 @endif
                    ">Games</a>
                </li>
                <li>
                    <a href="{{ route('packages.index') }}" class="text-gray-400 border-r-2 border-gray-600 px-3 hover:text-gray-300 
                        @if(request()->routeIs('packages.*')) text-slate-200 @endif
                    ">Packages</a>
                </li>
                <li>
                    <a href="{{ route('reports.index') }}" class="text-gray-400 border-r-2 border-gray-600 px-3 hover:text-gray-300 
                        @if(request()->routeIs('reports.*')) text-slate-200 @endif
                    ">Reports</a>
                </li>   
            </ul>
            
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="w-full rounded-lg px-4 py-1 border border-blue-500 text-sm hover:bg-blue-400/35 focus:bg-blue-400/45">Logout</button>
            </form>
        </div>
    @endif

    <div class="px-12 my-3">
        {{ $slot }}

    </div>

    <x-delete-modal></x-delete-modal>

</body>
</html>