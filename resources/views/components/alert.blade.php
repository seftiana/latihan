@if(session()->has('success'))
    <div x-data="{ show: true }" 
         x-show="show" 
         x-init="setTimeout(() => show = false, 4000)"
         x-transition:leave="transition ease-in duration-500"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         class="mb-4 flex items-center justify-between p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg shadow-xs">
        
        <div class="flex items-center gap-3">
            <span class="text-green-500 bg-white rounded-full p-1 shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold text-green-800">Berhasil!</p>
                <p class="text-xs text-green-700">{{ session('success') }}</p>
            </div>
        </div>

        <button @click="show = false" class="text-green-500 hover:text-green-700 p-1 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
@endif