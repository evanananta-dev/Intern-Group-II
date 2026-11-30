<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Berhasil --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Alert Hapus --}}
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif


            {{-- 2. FORM TAMBAH KATEGORI --}}
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">

                <h3 class="text-lg font-semibold mb-4">
                    Tambah Kategori
                </h3>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block mb-2 font-medium">
                            Nama Kategori
                        </label>

                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Masukkan nama kategori" class="w-full border-gray-300 rounded-lg shadow-sm">

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Kategori
                    </button>
                </form>

            </div>

            {{-- 3. TABEL DAFTAR KATEGORI --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-4">
                        Daftar Kategori
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 text-left border">No</th>
                                    <th class="px-6 py-3 text-left border">Nama Kategori</th>
                                    <th class="px-6 py-3 text-left border">Jumlah Unit</th>
                                    <th class="px-6 py-3 text-left border">Tanggal Dibuat</th>
                                    <th class="px-6 py-3 text-left border">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="px-6 py-3 border">
                                          {{ $categories->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-6 py-3 border">
                                            {{ $category->name }}
                                        </td>
                                        <td class="px-6 py-3 border">
                                            {{ $category->products_count }} Unit
                                        </td>

                                        <td class="px-6 py-3 border">
                                            {{ $category->created_at->format('d-m-Y') }}
                                        </td>
                                        <td class="px-6 py-3 border">
                                            <a href="{{ route('categories.edit', ['category' => $category->id]) }}"
                                                style="display: inline-block; background-color: orange; color: black; padding: 8px 15px; border-radius: 5px; text-decoration: none;">
                                                Edit
                                            </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                                style="display:inline-block;">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                    style="background-color:red; color:white; padding:8px 15px; border-radius:5px;">
                                                    Hapus
                                                </button>

                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center border">
                                            Belum ada kategori.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $categories->links() }}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app-layout>