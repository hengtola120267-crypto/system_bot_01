@extends('admin.layout')

@section('title', 'Dashboard')

@php
    use Illuminate\Support\Facades\Route;

    $homeMenuUrl = Route::has('shop.menu')
        ? route('shop.menu')
        : (Route::has('home') ? route('home') : url('/shopping/show_menu'));
    $ordersUrl = Route::has('admin.orders.index')
        ? route('admin.orders.index')
        : (Route::has('admin.orders') ? route('admin.orders') : '#');
    $productsUrl = Route::has('admin.products.index')
        ? route('admin.products.index')
        : (Route::has('admin.product.create') ? route('admin.product.create') : '#');

    $recentOrdersList = isset($recentOrders)
        ? $recentOrders->take(8)
        : (isset($orders) ? collect($orders)->take(8) : collect());

    $todayRevenueValue = (float) ($todayRevenue ?? ($dailyIncome ?? 0));
    $dailyExpenseValue = (float) ($dailyExpense ?? 0);
    $todayOrdersValue = (int) ($todayOrdersCount ?? 0);
    $pendingOrdersValue = (int) ($pendingOrdersCount ?? 0);
    $newCustomersValue = (int) ($newCustomersCount ?? 0);
    $totalCustomersValue = isset($customers) ? collect($customers)->count() : 0;

    $defaultDailySales = [
        'labels' => ['ច័ន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍', 'អាទិត្យ'],
        'values' => [0, 0, 0, 0, 0, 0, 0],
    ];

    $defaultMonthlySales = [
        'labels' => ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'],
        'values' => [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
    ];

    if (isset($topProductsChart)) {
        $resolvedTopProducts = $topProductsChart;
    } elseif (isset($products)) {
        $topFive = collect($products)->sortByDesc('sold_qty')->take(5);
        $resolvedTopProducts = [
            'labels' => $topFive->map(fn($p) => $p->name_km ?? $p->name_en ?? 'ភេសជ្ជៈ')->values()->all(),
            'values' => $topFive->map(fn($p) => (int) ($p->sold_qty ?? 0))->values()->all(),
        ];
    } else {
        $resolvedTopProducts = ['labels' => [], 'values' => []];
    }

    $dailySalesJson = json_encode($dailySalesChart ?? $defaultDailySales, JSON_UNESCAPED_UNICODE);
    $monthlySalesJson = json_encode($monthlySalesChart ?? $defaultMonthlySales, JSON_UNESCAPED_UNICODE);
    $topProductsJson = json_encode($resolvedTopProducts, JSON_UNESCAPED_UNICODE);
@endphp

@push('styles')
<style>
    .cg-dash-banner {
        background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
        border: 1px solid rgba(212, 175, 55, 0.45);
        box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
        border-radius: 22px;
    }
    .cg-kpi-card {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
        border: 1px solid rgba(212, 175, 55, 0.32);
        border-radius: 20px;
        box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .cg-kpi-card:hover {
        transform: translateY(-2px);
        border-color: rgba(212, 175, 55, 0.6);
        box-shadow: 0 18px 36px -12px rgba(27, 15, 10, 0.16);
    }
    .cg-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .cg-panel-card {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
        border: 1px solid rgba(212, 175, 55, 0.32);
        border-radius: 20px;
        box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
    }
    .btn-cg-dash-gold {
        background: linear-gradient(135deg, #E8C766 0%, #D4AF37 58%, #B28D1B 100%);
        color: #1B0F0A;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 18px rgba(178, 141, 27, 0.25);
        transition: transform 0.18s ease, filter 0.18s ease;
    }
    .btn-cg-dash-gold:hover {
        transform: translateY(-1px);
        filter: brightness(1.04);
        color: #1B0F0A;
    }
    .cg-dash-table thead th {
        background-color: #20130D;
        color: #F3D36B;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 12px 14px;
        border: none;
        white-space: nowrap;
    }
    .cg-dash-table tbody td {
        padding: 12px 14px;
        border-color: #F3ECE0;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
    {{-- Header Banner --}}
    <div class="cg-dash-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>MORNING COFFEE • LIVE OVERVIEW</span>
                </div>
                <h3 class="fw-bold mb-1 text-white">ផ្ទាំងគ្រប់គ្រងទូទៅ (Dashboard)</h3>
                <p class="mb-0 small" style="color: rgba(250, 246, 240, 0.78);">
                    ទិន្នន័យសង្ខេបរហ័ស ការវិភាគការលក់ និងស្ថានភាពប្រតិបត្តិការប្រចាំថ្ងៃ
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $homeMenuUrl }}"
                   class="btn btn-sm fw-semibold rounded-3 px-3 py-2"
                   style="background: rgba(255, 255, 255, 0.1); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-house me-1"></i> Home
                </a>
                <a href="{{ $ordersUrl }}"
                   class="btn btn-sm fw-semibold rounded-3 px-3 py-2"
                   style="background: rgba(255, 255, 255, 0.1); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.2);">
                    <i class="fa-solid fa-receipt me-1 text-warning"></i> មើលការកម្ម៉ង់ទាំងអស់
                </a>
                <a href="{{ $productsUrl }}" class="btn btn-sm btn-cg-dash-gold px-3 py-2">
                    <i class="fa-solid fa-mug-hot me-1"></i> គ្រប់គ្រងភេសជ្ជៈ
                </a>
            </div>
        </div>
    </div>

    {{-- ១. Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="cg-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="text-muted small d-block mb-1 fw-semibold">ចំណូលថ្ងៃនេះ (Today's Revenue)</span>
                        <h3 class="fw-bold text-success mb-1">${{ number_format($todayRevenueValue, 2) }}</h3>
                    </div>
                    <span class="cg-kpi-icon bg-success-subtle text-success">
                        <i class="fa-solid fa-coins"></i>
                    </span>
                </div>
                <div class="pt-2 mt-2 border-top small text-muted" style="border-color: #F3ECE0 !important;">
                    ចំណាយថ្ងៃនេះ: <strong class="text-danger">${{ number_format($dailyExpenseValue, 2) }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="cg-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="text-muted small d-block mb-1 fw-semibold">ការកម្ម៉ង់ថ្ងៃនេះ (Today's Orders)</span>
                        <h3 class="fw-bold mb-1" style="color: #2C1A12;">
                            {{ $todayOrdersValue }} <span class="fs-6 fw-normal text-muted">វិក្កយបត្រ</span>
                        </h3>
                    </div>
                    <span class="cg-kpi-icon bg-warning-subtle text-warning-emphasis">
                        <i class="fa-solid fa-mug-hot"></i>
                    </span>
                </div>
                <div class="pt-2 mt-2 border-top small text-muted" style="border-color: #F3ECE0 !important;">
                    កំពុងរង់ចាំ: <strong class="text-warning-emphasis">{{ $pendingOrdersValue }}</strong>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="cg-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="text-muted small d-block mb-1 fw-semibold">អតិថិជនថ្មី (New Customers)</span>
                        <h3 class="fw-bold mb-1" style="color: #B28D1B;">
                            {{ $newCustomersValue }} <span class="fs-6 fw-normal text-muted">នាក់</span>
                        </h3>
                    </div>
                    <span class="cg-kpi-icon bg-warning-subtle text-warning-emphasis">
                        <i class="fa-solid fa-users"></i>
                    </span>
                </div>
                <div class="pt-2 mt-2 border-top small text-muted" style="border-color: #F3ECE0 !important;">
                    សរុបទាំងអស់: <strong>{{ $totalCustomersValue }}</strong> នាក់
                </div>
            </div>
        </div>
    </div>

    {{-- ២. Charts --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="cg-panel-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #2C1A12;">ក្រាហ្វប្រៀបធៀបការលក់ (Sales Trend)</h6>
                        <small class="text-muted">ប្ដូរមើលតាមថ្ងៃ ឬតាមខែបានរហ័ស</small>
                    </div>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button"
                                class="btn btn-cg-dash-gold active"
                                id="btnDailyChart"
                                onclick="switchSalesMode('daily')">
                            ប្រចាំថ្ងៃ
                        </button>
                        <button type="button"
                                class="btn btn-outline-secondary rounded-end-3"
                                id="btnMonthlyChart"
                                onclick="switchSalesMode('monthly')">
                            ប្រចាំខែ
                        </button>
                    </div>
                </div>
                <div style="position: relative; height: 260px;">
                    <canvas id="salesTrendChart"
                            data-daily="{{ $dailySalesJson }}"
                            data-monthly="{{ $monthlySalesJson }}"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="cg-panel-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #2C1A12;">Top ភេសជ្ជៈលក់ដាច់ជាងគេ</h6>
                        <small class="text-muted">រាប់ចំនួនកែវ/មុខដែលលក់បាន</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-1 fw-bold"
                          style="background-color: #FEF3C7; color: #78350F; border: 1px solid #FDE68A;">
                        Top 5
                    </span>
                </div>
                <div style="position: relative; height: 260px;">
                    <canvas id="topProductsChart"
                            data-top="{{ $topProductsJson }}"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ៣. Recent Orders --}}
    <div class="row g-3">
        <div class="col-12">
            <div class="cg-panel-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #2C1A12;">ការកម្ម៉ង់ថ្មីៗបំផុត (Recent Orders)</h6>
                        <small class="text-muted">បង្ហាញ ៨ ចុងក្រោយ</small>
                    </div>
                    <span class="badge rounded-pill px-3 py-1"
                          style="background-color: #FAF6F0; color: #2C1A12; border: 1px solid #E5D7C2;">
                        {{ $recentOrdersList->count() }} ការកម្ម៉ង់
                    </span>
                </div>

                <div class="table-responsive rounded-3 border" style="border-color: #F3ECE0 !important;">
                    <table class="table cg-dash-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>លេខកូដ</th>
                                <th>អតិថិជន</th>
                                <th>តម្លៃសរុប</th>
                                <th>ស្ថានភាព</th>
                                <th class="text-end">សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrdersList as $order)
                                @php
                                    $status = strtolower((string) ($order->status ?? 'pending'));
                                    $badgeClass = match(true) {
                                        in_array($status, ['completed', 'paid', 'delivered']) => 'bg-success text-white',
                                        in_array($status, ['processing', 'preparing', 'delivering']) => 'bg-info text-dark',
                                        in_array($status, ['cancelled', 'canceled']) => 'bg-danger text-white',
                                        default => 'bg-warning text-dark',
                                    };
                                    $updateStatusUrl = Route::has('admin.order.status')
                                        ? route('admin.order.status', $order->id)
                                        : (Route::has('admin.orders.updateStatus') ? route('admin.orders.updateStatus', $order->id) : '#');
                                @endphp
                                <tr>
                                    <td class="fw-bold text-dark">#{{ $order->order_code ?? $order->id }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            {{ $order->customer_name ?? ($order->customer->name ?? 'ភ្ញៀវទូទៅ') }}
                                        </div>
                                        @if(optional($order->created_at)->diffForHumans())
                                            <small class="text-muted">
                                                {{ optional($order->created_at)->diffForHumans() }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-success fw-bold">
                                        ${{ number_format($order->total_price ?? 0, 2) }}
                                    </td>
                                    <td>
                                        <form action="{{ $updateStatusUrl }}" method="POST" class="d-inline">
                                            @csrf
                                            <select name="status"
                                                    onchange="this.form.submit()"
                                                    class="form-select form-select-sm border-0 fw-bold rounded-3 {{ $badgeClass }}"
                                                    style="width: auto; min-width: 125px; cursor: pointer;">
                                                <option value="Pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Preparing" {{ $status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                                                <option value="Delivering" {{ $status === 'delivering' ? 'selected' : '' }}>Delivering</option>
                                                <option value="Completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="Cancelled" {{ in_array($status, ['cancelled', 'canceled']) ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ $ordersUrl }}" class="btn btn-sm btn-outline-dark rounded-3 fw-semibold">
                                            គ្រប់គ្រង
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">មិនទាន់មានការកម្ម៉ង់ថ្មីៗ</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let salesDailyData = { labels: [], values: [] };
    let salesMonthlyData = { labels: [], values: [] };
    let topProductsChartData = { labels: [], values: [] };

    function parseChartAttr(el, attrName, fallback) {
        if (!el) return fallback;
        const raw = el.getAttribute(attrName);
        if (!raw) return fallback;
        try {
            return JSON.parse(raw);
        } catch (err) {
            return fallback;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const salesCanvas = document.getElementById('salesTrendChart');
        if (salesCanvas) {
            salesDailyData = parseChartAttr(salesCanvas, 'data-daily', salesDailyData);
            salesMonthlyData = parseChartAttr(salesCanvas, 'data-monthly', salesMonthlyData);
        }

        if (salesCanvas && typeof Chart !== 'undefined') {
            const ctx = salesCanvas.getContext('2d');
            const goldGradient = ctx.createLinearGradient(0, 0, 0, 260);
            goldGradient.addColorStop(0, 'rgba(212, 175, 55, 0.35)');
            goldGradient.addColorStop(1, 'rgba(212, 175, 55, 0.02)');

            window.salesTrendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesDailyData.labels || [],
                    datasets: [{
                        label: 'ចំណូលលក់ ($)',
                        data: salesDailyData.values || [],
                        borderColor: '#D4AF37',
                        backgroundColor: goldGradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#1B0F0A',
                        pointBorderColor: '#D4AF37',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return '$' + value;
                                }
                            }
                        }
                    }
                }
            });
        }

        const topCanvas = document.getElementById('topProductsChart');
        if (topCanvas) {
            topProductsChartData = parseChartAttr(topCanvas, 'data-top', topProductsChartData);
        }

        if (topCanvas && typeof Chart !== 'undefined') {
            new Chart(topCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: topProductsChartData.labels || [],
                    datasets: [{
                        label: 'ចំនួនលក់បាន (កែវ)',
                        data: topProductsChartData.values || [],
                        backgroundColor: ['#1B0F0A', '#4A2E20', '#79543A', '#D4AF37', '#F3D36B'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }
    });

    function switchSalesMode(mode) {
        if (!window.salesTrendChart) return;

        const btnDaily = document.getElementById('btnDailyChart');
        const btnMonthly = document.getElementById('btnMonthlyChart');

        if (mode === 'monthly') {
            window.salesTrendChart.data.labels = salesMonthlyData.labels || [];
            window.salesTrendChart.data.datasets[0].data = salesMonthlyData.values || [];
            if (btnMonthly) btnMonthly.className = 'btn btn-cg-dash-gold active';
            if (btnDaily) btnDaily.className = 'btn btn-outline-secondary rounded-start-3';
        } else {
            window.salesTrendChart.data.labels = salesDailyData.labels || [];
            window.salesTrendChart.data.datasets[0].data = salesDailyData.values || [];
            if (btnDaily) btnDaily.className = 'btn btn-cg-dash-gold active';
            if (btnMonthly) btnMonthly.className = 'btn btn-outline-secondary rounded-end-3';
        }

        window.salesTrendChart.update();
    }
</script>
@endsection