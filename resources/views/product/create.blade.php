<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Wisata
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">

            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Nama Wisata --}}
                <div class="mb-4">
                    <label class="block mb-1">Nama Wisata</label>
                    <input
                        type="text"
                        name="nama_wisata"
                        value="{{ old('nama_wisata') }}"
                        class="w-full border rounded p-2">

                    @error('nama_wisata')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="mb-4">
                    <label class="block mb-1">Kategori</label>
                    <select
                        name="kategori"
                        class="w-full border rounded p-2">

                        <option value="">Pilih Kategori</option>
                        <option value="Pantai">Pantai</option>
                        <option value="Gunung">Gunung</option>
                        <option value="Air Terjun">Air Terjun</option>
                        <option value="Taman">Taman</option>
                        <option value="Wisata Edukasi">Wisata Edukasi</option>
                    </select>

                    @error('kategori')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div class="mb-4">
                    <label class="block mb-1">Lokasi</label>
                    <input
                        type="text"
                        name="lokasi"
                        value="{{ old('lokasi') }}"
                        class="w-full border rounded p-2">

                    @error('lokasi')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tanggal Kunjungan --}}
                <div class="mb-4">
                    <label class="block mb-1">Tanggal Kunjungan</label>
                    <input
                        type="date"
                        name="tanggal_kunjungan"
                        value="{{ old('tanggal_kunjungan') }}"
                        class="w-full border rounded p-2">

                    @error('tanggal_kunjungan')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="mb-4">
                    <label class="block mb-1">Gambar Wisata</label>
                    <input
                        type="file"
                        name="gambar"
                        accept="image/*"
                        class="w-full border rounded p-2">

                    @error('gambar')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label class="block mb-1">Deskripsi</label>
                    <textarea
                        name="deskripsi"
                        rows="4"
                        class="w-full border rounded p-2">{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <small class="text-red-600">{{ $message }}</small>
                    @enderror
                </div>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>

                <a href="{{ route('product.index') }}" class="ml-2 text-gray-600">
                    Batal
                </a>

            </form>

        </div>
    </div>
</x-app-layout>