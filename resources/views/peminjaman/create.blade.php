<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pinjam Buku Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('peminjaman.store') }}">
                        @csrf

                        <!-- Buku -->
                        <div class="mb-4">
                            <label for="buku_id" class="block text-sm font-medium text-gray-700">Pilih Buku</label>
                            <select name="buku_id" id="buku_id" class="form-control mt-1 block w-full" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($buku as $item)
                                    <option value="{{ $item->id }}" {{ old('buku_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->judul }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('buku_id')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Anggota -->
                        <div class="mb-4">
                            <label for="anggota_id" class="block text-sm font-medium text-gray-700">Pilih Anggota</label>
                            <select name="anggota_id" id="anggota_id" class="form-control mt-1 block w-full" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach ($anggota as $item)
                                    <option value="{{ $item->id }}" {{ old('anggota_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} ({{ $item->nomor_anggota }})
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div class="mb-4">
                            <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control mt-1 block w-full" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Catat Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>