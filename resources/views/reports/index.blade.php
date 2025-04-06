<x-layout>
    @slot('title', 'Report')

    <div class="bg-gray-800 p-4 rounded-lg border border-gray-600 mb-4">
        <h3 class="text-2xl font-semibold">Reports</h3>
    </div>

    <div class="bg-gray-900 rounded-lg overflow-hidden">
        <div class="">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-300 border border-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 text-center border-b border-gray-600">
                    <tr>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">No</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">Datetime</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">Game</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">Title</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">ID Game</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">Total</th>
                        <th scope="col" class="px-4 py-3 border-r border-gray-600">Status</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($reports as $report)
                    <tr class="border-b border-gray-600 text-center">
                        <th scope="row" class="px-4 py-3 font-medium text-gray-300 border-r border-gray-600">{{ $loop->iteration }}</th>
                        <td class="px-4 py-3 border-r border-gray-600">{{ $report->created_at }}</td>
                        <td class="px-4 py-3 border-r border-gray-600">{{ $report->games->name }}</td>
                        <td class="px-4 py-3 border-r border-gray-600">{{ $report->title }}</td>
                        <td class="px-4 py-3 border-r border-gray-600">{{ $report->id_game }}</td>
                        <td class="px-4 py-3 border-r border-gray-600">Rp. {{ $report->total_price }}</td>
                        <td class="px-4 py-3 border-r border-gray-600 capitalize">{{ $report->status }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-layout>