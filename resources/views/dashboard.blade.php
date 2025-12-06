<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-green-100 border border-green-300 rounded-xl p-6 shadow">
                    <h3 class="text-lg font-semibold text-green-700">Total Pemasukan</h3>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($income) }}</p>
                </div>

                <div class="bg-red-100 border border-red-300 rounded-xl p-6 shadow">
                    <h3 class="text-lg font-semibold text-red-700">Total Pengeluaran</h3>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($expense) }}</p>
                </div>

                <div class="bg-blue-100 border border-blue-300 rounded-xl p-6 shadow">
                    <h3 class="text-lg font-semibold text-blue-700">Saldo</h3>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($balance) }}</p>
                </div>
            </div>

            {{-- CHART + RECENT TRANSACTIONS --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10">

                {{-- DOUGHNUT: INCOME vs EXPENSE --}}
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Perbandingan Pemasukan vs Pengeluaran</h3>
                        <span class="text-sm text-gray-500">Tahun {{ date('Y') }}</span>
                    </div>

                    <div class="h-64">
                        <canvas id="incomeExpenseDoughnut"></canvas>
                    </div>

                    <div class="mt-4 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Pemasukan</span>
                            <span class="font-semibold text-green-700">Rp {{ number_format($income) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pengeluaran</span>
                            <span class="font-semibold text-red-700">Rp {{ number_format($expense) }}</span>
                        </div>
                    </div>
                </div>

                {{-- RECENT TRANSACTIONS --}}
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Riwayat Transaksi Terbaru</h3>
                        <a href="{{ route('transactions.index') }}" class="text-sm text-blue-600 hover:underline">
                            Lihat semua
                        </a>
                    </div>

                    @forelse($recentTransactions as $t)
                        <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                            <div class="min-w-0">
                                <div class="font-semibold truncate">{{ $t->category->name }}</div>
                                <div class="text-sm text-gray-600">
                                    {{ ucfirst($t->category->type) }} •
                                    {{ \Carbon\Carbon::parse($t->date)->format('d M Y') }}
                                </div>
                                @if($t->description)
                                    <div class="text-xs text-gray-500 truncate">{{ $t->description }}</div>
                                @endif
                            </div>

                            <div class="font-bold ml-4 whitespace-nowrap
                                    {{ $t->category->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                Rp {{ number_format($t->amount) }}
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">Belum ada transaksi.</p>
                    @endforelse
                </div>

            </div>

            {{-- BAR CHART: MONTHLY TREND --}}
            <div class="bg-white p-6 rounded-lg shadow mt-10">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold">Tren Bulanan: Pemasukan vs Pengeluaran</h3>
                    <span class="text-sm text-gray-500">Tahun {{ date('Y') }}</span>
                </div>

                <div class="h-80">
                    <canvas id="monthlyBarChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Data dari Laravel (aman)
        const totalIncome = {{ (float) $income }};
        const totalExpense = {{ (float) $expense }};
        const monthLabels = @json($monthLabels ?? []);
        const incomeBar = @json($incomeBar ?? []);
        const expenseBar = @json($expenseBar ?? []);

        // Doughnut (Income vs Expense)
        const doughnutCanvas = document.getElementById('incomeExpenseDoughnut');
        if (doughnutCanvas) {
            new Chart(doughnutCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Pemasukan', 'Pengeluaran'],
                    datasets: [{
                        data: [totalIncome, totalExpense],
                        backgroundColor: ['#4ade80', '#f87171'],
                        hoverOffset: 10,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    const val = ctx.parsed || 0;
                                    return `${ctx.label}: Rp ${val.toLocaleString('id-ID')}`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Bar chart (Monthly trend)
        const barCanvas = document.getElementById('monthlyBarChart');
        if (barCanvas) {
            new Chart(barCanvas, {
                type: 'bar',
                data: {
                    labels: monthLabels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: incomeBar,
                            backgroundColor: '#4ade80',
                            borderWidth: 0
                        },
                        {
                            label: 'Pengeluaran',
                            data: expenseBar,
                            backgroundColor: '#f87171',
                            borderWidth: 0
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    const val = ctx.parsed.y || 0;
                                    return `${ctx.dataset.label}: Rp ${val.toLocaleString('id-ID')}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + Number(value).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>