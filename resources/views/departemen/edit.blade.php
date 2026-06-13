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

					<div class="py-12">
						<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
							<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
								<div class="p-6 text-gray-900">
									<div class="border-b border-gray-200 pb-4 mb-6">
										<h1 class="text-2xl font-bold text-gray-900">Formulir Ubah Data</h1>
										<p class="text-xs text-gray-500 mt-1">Perbarui informasi detail data di bawah ini.</p>
									</div>
									<form action="{{ route('departemen.update', $departemens->id_departemen) }}" method="POST" class="space-y-6">
										@csrf
										@method('PUT') @if ($errors->any())
										<div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
											<ul class="list-disc pl-5 space-y-1">
											@foreach ($errors->all() as $error)
												<li class="font-medium">{{ $error }}</li>
											@endforeach
											</ul>
										</div>
										@endif
										
										<div>
											<label for="nama_departemen" class="block text-sm font-medium text-gray-700 mb-1">Nama Departemen</label>
											<input type="text" name="nama_departemen" id="nama_departemen" value="{{ old('nama_departemen', $departemens->nama_departemen) }}" placeholder="" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm bg-white text-gray-900 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-hidden">
										</div>
					
										<div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100 w-full">
											<a href="{{ route('departemen.index') }}" class="inline-block px-5 py-2.5 rounded-lg text-sm font-semibold border border-gray-300 text-gray-700 hover:bg-gray-50 text-center min-w-[100px]">
												Batal
											</a>
											<button type="submit" style="background-color: #2563eb !important; color: #ffffff !important; -webkit-appearance: none !important;" 
											class="inline-block px-5 py-2.5 rounded-lg text-sm font-bold shadow-md hover:bg-blue-700 text-center text-white min-w-[130px] border-0 cursor-pointer font-sans">
											Perbarui
											</button>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>