<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Buku</h3>
                        <a href="{{ route('buku.create') }}" class="btn btn-primary">Tambah Buku Baru</a>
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
                                    <th class="border border-gray-300 px-4 py-2 text-left">Kode Buku</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Judul</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Penulis</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Penerbit</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tahun Terbit</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Stok</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($buku as $item)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->kode_buku }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->judul }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->penulis }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->penerbit }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->tahun_terbit }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->stok }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">Tidak ada data buku.</td>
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