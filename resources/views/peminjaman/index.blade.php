<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Peminjaman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Peminjaman Aktif</h3>
                        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">Pinjam Buku Baru</a>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="table-auto w-full border-collapse border border-gray-400">
                            <thead>
                                <tr class="bg-gray-200">
                                    <th class="border border-gray-300 px-4 py-2 text-left">Buku</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Anggota</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Pinjam</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($peminjaman as $item)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->buku->judul }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->anggota->nama }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->tanggal_pinjam }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->status }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($item->status == 'Dipinjam')
                                                <form action="{{ route('peminjaman.update', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Konfirmasi pengembalian buku?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Kembali">
                                                    <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                                                </form>
                                            @else
                                                <span class="text-gray-500">Sudah Kembali</span>
                                            @endif
                                            {{-- Delete functionality can be added here if needed --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="border border-gray-300 px-4 py-2 text-center">Tidak ada peminjaman aktif.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>