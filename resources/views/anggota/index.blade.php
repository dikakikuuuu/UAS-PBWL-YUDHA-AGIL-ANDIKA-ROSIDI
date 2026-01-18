<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Anggota') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Anggota</h3>
                        <a href="{{ route('anggota.create') }}" class="btn btn-primary">Tambah Anggota Baru</a>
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
                                    <th class="border border-gray-300 px-4 py-2 text-left">Nomor Anggota</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Nama</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Alamat</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Nomor Telepon</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Tanggal Daftar</th>
                                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($anggota as $item)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_anggota }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->nama }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->alamat }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->nomor_telepon }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $item->tanggal_daftar }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('anggota.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="border border-gray-300 px-4 py-2 text-center">Tidak ada data anggota.</td>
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