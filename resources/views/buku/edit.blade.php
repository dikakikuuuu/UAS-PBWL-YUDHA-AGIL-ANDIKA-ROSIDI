<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('buku.update', $buku->id) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Kode Buku -->
                        <div class="mb-4">
                            <label for="kode_buku" class="block text-sm font-medium text-gray-700">Kode Buku</label>
                            <input type="text" name="kode_buku" id="kode_buku" class="form-control mt-1 block w-full" value="{{ old('kode_buku', $buku->kode_buku) }}" required autofocus>
                            @error('kode_buku')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Judul -->
                        <div class="mb-4">
                            <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                            <input type="text" name="judul" id="judul" class="form-control mt-1 block w-full" value="{{ old('judul', $buku->judul) }}" required>
                            @error('judul')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penulis -->
                        <div class="mb-4">
                            <label for="penulis" class="block text-sm font-medium text-gray-700">Penulis</label>
                            <input type="text" name="penulis" id="penulis" class="form-control mt-1 block w-full" value="{{ old('penulis', $buku->penulis) }}" required>
                            @error('penulis')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penerbit -->
                        <div class="mb-4">
                            <label for="penerbit" class="block text-sm font-medium text-gray-700">Penerbit</label>
                            <input type="text" name="penerbit" id="penerbit" class="form-control mt-1 block w-full" value="{{ old('penerbit', $buku->penerbit) }}" required>
                            @error('penerbit')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tahun Terbit -->
                        <div class="mb-4">
                            <label for="tahun_terbit" class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control mt-1 block w-full" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required min="1000" max="{{ date('Y') }}">
                            @error('tahun_terbit')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="mb-4">
                            <label for="stok" class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stok" id="stok" class="form-control mt-1 block w-full" value="{{ old('stok', $buku->stok) }}" required min="0">
                            @error('stok')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Update Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>