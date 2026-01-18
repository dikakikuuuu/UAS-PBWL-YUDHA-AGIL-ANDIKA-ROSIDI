<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Anggota') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('anggota.update', $anggota->id) }}">
                        @csrf
                        @method('PATCH')

                        <!-- Nomor Anggota -->
                        <div class="mb-4">
                            <label for="nomor_anggota" class="block text-sm font-medium text-gray-700">Nomor Anggota</label>
                            <input type="text" name="nomor_anggota" id="nomor_anggota" class="form-control mt-1 block w-full" value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}" required autofocus>
                            @error('nomor_anggota')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nama -->
                        <div class="mb-4">
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control mt-1 block w-full" value="{{ old('nama', $anggota->nama) }}" required>
                            @error('nama')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-4">
                            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control mt-1 block w-full" rows="3" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                            @error('alamat')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="mb-4">
                            <label for="nomor_telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon" id="nomor_telepon" class="form-control mt-1 block w-full" value="{{ old('nomor_telepon', $anggota->nomor_telepon) }}" required>
                            @error('nomor_telepon')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Daftar -->
                        <div class="mb-4">
                            <label for="tanggal_daftar" class="block text-sm font-medium text-gray-700">Tanggal Daftar</label>
                            <input type="date" name="tanggal_daftar" id="tanggal_daftar" class="form-control mt-1 block w-full" value="{{ old('tanggal_daftar', $anggota->tanggal_daftar) }}" required>
                            @error('tanggal_daftar')
                                <p class="text-danger text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('anggota.index') }}" class="btn btn-secondary mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Update Anggota</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>