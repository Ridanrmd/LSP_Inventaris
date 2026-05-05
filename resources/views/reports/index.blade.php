<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Laporan Inventaris') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="p-4 bg-white shadow sm:rounded-lg">
                    <h3 class="text-sm font-medium text-gray-500">Total Barang</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalItems }}</p>
                </div>
                <div class="p-4 bg-white shadow sm:rounded-lg">
                    <h3 class="text-sm font-medium text-gray-500">Tersedia</h3>
                    <p class="mt-2 text-3xl font-semibold text-green-700">{{ $availableItems }}</p>
                </div>
                <div class="p-4 bg-white shadow sm:rounded-lg">
                    <h3 class="text-sm font-medium text-gray-500">Dipinjam</h3>
                    <p class="mt-2 text-3xl font-semibold text-yellow-700">{{ $borrowedItems }}</p>
                </div>
                <div class="p-4 bg-white shadow sm:rounded-lg">
                    <h3 class="text-sm font-medium text-gray-500">Rusak</h3>
                    <p class="mt-2 text-3xl font-semibold text-red-700">{{ $damagedItems }}</p>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">Rekap Status Peminjaman</h3>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-sm text-gray-500">Pending</div>
                        <div class="mt-2 text-2xl font-semibold text-yellow-700">{{ $loanStats['pending'] ?? 0 }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-sm text-gray-500">Disetujui</div>
                        <div class="mt-2 text-2xl font-semibold text-green-700">{{ $loanStats['approved'] ?? 0 }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-sm text-gray-500">Dikembalikan</div>
                        <div class="mt-2 text-2xl font-semibold text-blue-700">{{ $loanStats['returned'] ?? 0 }}</div>
                    </div>
                    <div class="p-4 bg-gray-50 rounded">
                        <div class="text-sm text-gray-500">Ditolak</div>
                        <div class="mt-2 text-2xl font-semibold text-red-700">{{ $loanStats['rejected'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">Barang Paling Sering Dipinjam</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Peminjaman</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($popularItems as $item)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->loans_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-gray-500">Belum ada data peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900">Log Aktivitas Terakhir</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($latestLogs as $log)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $log->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $log->user?->name ?? 'Sistem' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $log->description }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada log aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
