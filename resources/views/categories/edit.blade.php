<x-app-layout>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-2xl font-bold mb-4">Edit Kategori</h3>

            <div class="bg-white p-6 rounded-lg shadow">

                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Nama Kategori</label>
                        <input type="text" name="name" value="{{ $category->name }}"
                            class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Tipe</label>
                        <select name="type" class="w-full border rounded px-3 py-2">
                            <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>Pengeluaran
                            </option>
                        </select>
                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update
                    </button>
                </form>

            </div>

        </div>
    </div>

</x-app-layout>