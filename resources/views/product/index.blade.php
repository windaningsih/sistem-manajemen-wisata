<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Wisata
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <h3 class="text-lg font-semibold mb-4">
                        Data Wisata
                    </h3>

                    <div class="flex justify-end mb-4 gap-3">
                        <a href="{{ route('product.create') }}"
                           class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                            Tambah Wisata
                        </a>

                        <a href="{{ route('product.cetakPdf') }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow">
                            Cetak PDF
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border">No</th>
                                <th class="p-2 border">Nama Wisata</th>
                                <th class="p-2 border">Kategori</th>
                                <th class="p-2 border">Lokasi</th>
                                <th class="p-2 border">Tanggal Kunjungan</th>
                                <th class="p-2 border">Gambar</th>
                                <th class="p-2 border">Deskripsi</th>
                                <th class="p-2 border">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($product as $row)
                                <tr>
                                    <td class="p-2 border text-center">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-2 border">
                                        {{ $row->nama_wisata }}
                                    </td>

                                    <td class="p-2 border">
                                        {{ $row->kategori }}
                                    </td>

                                    <td class="p-2 border">
                                        {{ $row->lokasi }}
                                    </td>

                                    <td class="p-2 border">
                                        {{ $row->tanggal_kunjungan }}
                                    </td>

                                    <td class="p-2 border text-center">
                                        @if($row->gambar)
                                            <img
                                                src="{{ asset('storage/' . $row->gambar) }}"
                                                width="100"
                                                class="mx-auto rounded shadow"
                                            >
                                        @else
                                            <span class="text-gray-500">
                                                Tidak ada gambar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-2 border">
                                        {{ $row->deskripsi }}
                                    </td>

                                    <td class="p-2 border">
                                        <a href="{{ route('product.show', $row->id) }}"
                                           class="inline-block bg-gray-500 text-white px-3 py-1 rounded text-sm">
                                            Lihat
                                        </a>

                                        <a href="{{ route('product.edit', $row->id) }}"
                                           class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('product.destroy', $row->id) }}"
                                              method="POST"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus data?')"
                                                    class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center p-4">
                                        Belum ada data wisata.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>