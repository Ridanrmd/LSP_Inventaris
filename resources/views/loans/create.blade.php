<x-app-layout>
    @php $rolePrefix = auth()->user()->role . '.'; @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Ajukan Peminjaman') }}</h2>
            <a href="{{ route($rolePrefix.'loans.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded">Kembali</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route($rolePrefix.'loans.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Pilih Barang</label>
                        <select name="item_id" class="mt-1 block w-full rounded border-gray-300" required>
                            <option value="">Pilih barang tersedia</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>{{ $item->name }} ({{ $item->category ?? '-' }})</option>
                            @endforeach
                        </select>
                        @error('item_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" class="mt-1 block w-full rounded border-gray-300" required>
                        @error('quantity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Catatan</label>
                        <textarea name="note" rows="3" class="mt-1 block w-full rounded border-gray-300">{{ old('note') }}</textarea>
                        @error('note') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route($rolePrefix.'loans.index') }}" class="px-4 py-2 bg-gray-200 rounded">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Kirim Permintaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
