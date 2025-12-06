<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h3 class="text-2xl font-bold mb-4">Transaksi</h3>

            <a href="{{ route('transactions.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg inline-block mb-4">
                Tambah Transaksi
            </a>

            <div class="bg-white shadow sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-3 font-semibold">Tanggal</th>
                            <th class="pb-3 font-semibold">Kategori</th>
                            <th class="pb-3 font-semibold">Tipe</th>
                            <th class="pb-3 font-semibold">Nominal</th>
                            <th class="pb-3 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $t)
                            <tr class="border-b">
                                <td class="py-2">{{ $t->date }}</td>
                                <td class="py-2">{{ $t->category->name }}</td>
                                <td class="py-2">{{ ucfirst($t->category->type) }}</td>
                                <td class="py-2">{{ number_format($t->amount) }}</td>
                                <td class="py-2">{{ $t->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</x-app-layout>