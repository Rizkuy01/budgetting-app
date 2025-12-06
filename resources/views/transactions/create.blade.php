<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-2xl font-bold mb-4">Tambah Transaksi</h3>

            <div class="bg-white p-6 rounded-lg shadow">

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf

                    {{-- TANGGAL --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Tanggal</label>
                        <input type="date" name="date" class="w-full border rounded px-3 py-2" required>
                    </div>

                    {{-- TIPE TRANSAKSI --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Tipe Transaksi</label>
                        <select name="type" id="type-select" class="w-full border rounded px-3 py-2" required>
                            <option value="income">Pemasukan</option>
                            <option value="expense">Pengeluaran</option>
                        </select>
                    </div>

                    {{-- DROPDOWN (UNTUK PEMASUKAN) --}}
                    <div class="mb-4" id="category-dropdown">
                        <label class="block font-semibold mb-1">Kategori (Pemasukan)</label>
                        <select name="category_id" class="w-full border rounded px-3 py-2">
                            @foreach($categories as $category)
                                @if($category->type == 'income')
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    {{-- INPUT MANUAL (UNTUK PENGELUARAN) --}}
                    <div class="mb-4 hidden" id="manual-category">
                        <label class="block font-semibold mb-1">Kategori (Pengeluaran)</label>
                        <input type="text" name="manual_category" placeholder="Masukkan kategori pengeluaran"
                            class="w-full border rounded px-3 py-2">
                    </div>

                    {{-- NOMINAL --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Nominal</label>
                        <input type="number" name="amount" class="w-full border rounded px-3 py-2" required>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Catatan</label>
                        <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Simpan
                    </button>
                </form>

            </div>

        </div>
    </div>

    {{-- SCRIPT UNTUK MENAMPILKAN / MENYEMBUNYIKAN INPUT --}}
    <script>
        const typeSelect = document.getElementById('type-select');
        const dropdownCat = document.getElementById('category-dropdown');
        const manualCat = document.getElementById('manual-category');

        typeSelect.addEventListener('change', function () {
            if (this.value === 'expense') {
                dropdownCat.classList.add('hidden');
                manualCat.classList.remove('hidden');
            } else {
                dropdownCat.classList.remove('hidden');
                manualCat.classList.add('hidden');
            }
        });
    </script>

</x-app-layout>