<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Departemen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">


                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Departemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departemens as $key => $row)
                        <tr>
                            <td>{{ $key }}</td>
                            <td>{{ $row->nama_departemen }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2">tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
