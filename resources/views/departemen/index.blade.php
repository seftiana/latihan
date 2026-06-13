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
					
					<div class="block md:flex justify-between items-center border-b border-gray-200 pb-5 mb-6 gap-4">
						<div class="mb-4 md:mb-0">
							<h1 class="text-2md font-bold text-gray-900 block">Daftar Departemen</h1>
						</div>
						<div class="flex items-center gap-3 w-full md:w-auto justify-end">
							<form action="{{ route('departemen.index') }}" method="GET" class="relative flex items-center w-full max-w-[260px] sm:max-w-xs">
								<input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama departemen..." 
								class="w-full rounded-lg border border-gray-300 pl-3 pr-9 py-2 text-sm bg-white text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-hidden">
								<button type="submit" class="absolute right-2 text-gray-400 hover:text-blue-600 border-0 bg-transparent p-1 cursor-pointer">
									<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
										<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
									</svg>
								</button>
							</form>
							
							@if(request('search'))
								<a href="{{ route('departemen.index') }}" class="text-xs text-red-500 hover:text-red-700 hover:underline whitespace-nowrap p-1" title="Bersihkan pencarian">Clear</a>
							@endif
							<a href="{{ route('departemen.create') }}" style="background-color: #2563eb !important; color: #ffffff !important;" class="inline-block px-5 py-2 text-sm font-bold shadow-md hover:bg-blue-700 text-center text-white rounded-lg whitespace-nowrap">
								Tambah
							</a>
						</div>
					</div>
					<div class="overflow-x-auto rounded-lg border border-gray-200 w-full">
						<table class="w-full text-left text-sm text-gray-600 border-collapse">
							<thead class="bg-gray-100 text-xs uppercase text-gray-700 font-bold border-b border-gray-200">
								<tr>
									<th class="px-6 py-4">No</th>
									<th class="px-6 py-4">Nama Departemen</th>
									<th class="px-6 py-4 text-center">Aksi</th>
								</tr>
							</thead>
							<tbody class="divide-y divide-gray-100 bg-white">
								@forelse($departemens as $key => $row)
								<tr class="hover:bg-gray-50 transition-colors">
									<td class="px-6 py-2">{{ ($departemens->currentPage() - 1) * $departemens->perPage() + $loop->iteration }}</td>
									<td class="px-6 py-2">{{ $row->nama_departemen }}</td>
									<td class="px-6 py-2 text-center space-x-2">
										<a href="{{ route('departemen.edit', $row->id_departemen) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Edit</a>
										
										<form action="{{ route('departemen.destroy', $row->id_departemen) }}" method="POST" class="inline">
											@csrf
											@method('DELETE')
											<button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
												Hapus
											</button>
										</form>
									</td>
								</tr>
								@empty
								<tr>
									<td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">
										Belum ada data yang tersimpan.
									</td>
								</tr>
								@endforelse
							</tbody>
						</table>
					</div>
					<div class="mt-4">
                        {{ $departemens->links() }}
                    </div>

					
					
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
