@extends('admin.layout')

@section('title', 'Orders')

@section('content')
    @php
        use Illuminate\Support\Facades\Route;
        use Illuminate\Support\Carbon;

        $ordersSource = $orders ?? collect();
        $allOrders = $ordersSource instanceof \Illuminate\Pagination\AbstractPaginator
            ? $ordersSource->getCollection()
            : collect($ordersSource);

        $normalizeStatus = function ($status) {
            $s = strtolower((string) $status);
            if (str_contains($s, 'pending') || str_contains($s, 'ថ្មី')) return 'pending';
            if (str_contains($s, 'preparing') || str_contains($s, 'ឆុង')) return 'preparing';
            if (str_contains($s, 'delivering') || str_contains($s, 'ដឹក')) return 'delivering';
            if (str_contains($s, 'completed') || str_contains($s, 'រួចរាល់')) return 'completed';
            if (str_contains($s, 'cancel') || str_contains($s, 'លុប')) return 'cancelled';
            return 'pending';
        };

        $counts = [
            'all'        => $allOrders->count(),
            'pending'    => $allOrders->filter(fn($o) => $normalizeStatus(data_get($o, 'status')) === 'pending')->count(),
            'preparing'  => $allOrders->filter(fn($o) => $normalizeStatus(data_get($o, 'status')) === 'preparing')->count(),
            'delivering' => $allOrders->filter(fn($o) => $normalizeStatus(data_get($o, 'status')) === 'delivering')->count(),
            'completed'  => $allOrders->filter(fn($o) => $normalizeStatus(data_get($o, 'status')) === 'completed')->count(),
            'cancelled'  => $allOrders->filter(fn($o) => $normalizeStatus(data_get($o, 'status')) === 'cancelled')->count(),
        ];

        $actionRequiredCount = $counts['pending'] + $counts['preparing'] + $counts['delivering'];
        $currentTab = request('status', 'all');

        $formatTime = function ($dt) {
            if (empty($dt)) return '-';
            try {
                return Carbon::parse($dt)->format('H:i d/m');
            } catch (\Throwable $e) {
                return (string) $dt;
            }
        };
    @endphp

    @push('styles')
    <style>
        .cg-orders-banner {
            background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
            border-radius: 22px;
        }
        .cg-search-box {
            background-color: rgba(255, 253, 249, 0.96);
            border: 1.5px solid rgba(212, 175, 55, 0.45);
            border-radius: 14px;
            padding: 9px 14px;
            min-width: 260px;
            font-size: 0.92rem;
            color: #1F120C;
            transition: all 0.2s ease;
        }
        .cg-search-box:focus {
            outline: none;
            background-color: #FFFFFF;
            border-color: #F3D36B;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
        .cg-filter-bar {
            background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
            border: 1px solid rgba(212, 175, 55, 0.32);
            border-radius: 18px;
            padding: 10px 12px;
            box-shadow: 0 10px 24px -12px rgba(27, 15, 10, 0.1);
        }
        .cg-filter-bar .nav-link {
            border-radius: 12px;
            padding: 8px 13px;
            font-size: 0.86rem;
            transition: all 0.18s ease;
        }
        .cg-filter-bar .nav-link:not(.active):hover {
            background-color: #FAF6F0;
            color: #2C1A12;
        }
        .cg-orders-table-wrap {
            background: #FFFFFF;
            border: 1px solid rgba(212, 175, 55, 0.35);
            border-radius: 20px;
            box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
            overflow: hidden;
        }
        .cg-orders-table thead th {
            background-color: #20130D;
            color: #F3D36B;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 13px 14px;
            border: none;
            white-space: nowrap;
        }
        .cg-orders-table tbody td {
            padding: 12px 14px;
            border-color: #F3ECE0;
            vertical-align: middle;
        }
        .cg-orders-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.06);
        }
        .cg-item-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background-color: #FAF6F0;
            border: 1px solid #E7DAC6;
            color: #2C1A12;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 0.76rem;
            font-weight: 600;
            margin: 0 3px 4px 0;
        }
    </style>
    @endpush

    {{-- Header Banner --}}
    <div class="cg-orders-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-receipt"></i>
                    <span>ORDER OPERATIONS</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2.5">
                    <h3 class="fw-bold mb-0 text-white">គ្រប់គ្រងការកម្ម៉ង់ (Orders)</h3>
                    <span class="badge rounded-pill px-3 py-1.5 fs-6 fw-bold bg-danger text-white shadow-sm"
                          title="ការកម្ម៉ង់ដែលត្រូវដោះស្រាយ">
                        {{ $actionRequiredCount }} ត្រូវដោះស្រាយ
                    </span>
                </div>
                <p class="mb-0 mt-1 small" style="color: rgba(250, 246, 240, 0.78);">
                    តាមដានស្ថានភាពកម្ម៉ង់ ឆុង/ដឹកជញ្ជូន ពិនិត្យការទូទាត់ និងបោះពុម្ពវិក្កយបត្រ
                </p>
            </div>

            <div class="w-100 w-sm-auto">
                <div class="position-relative">
                    <input type="text"
                           id="orderSearchInput"
                           class="cg-search-box w-100"
                           placeholder="ស្វែងរក #ID, ឈ្មោះ ឬទូរស័ព្ទ...">
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <ul class="nav nav-pills cg-filter-bar mb-4 gap-1.5 flex-wrap" id="orderFilterTabs">
        @php
            $tabs = [
                'all'        => ['label' => 'All', 'badge' => 'bg-dark text-white'],
                'pending'    => ['label' => 'Pending', 'badge' => 'bg-warning text-dark'],
                'preparing'  => ['label' => 'Preparing', 'badge' => 'bg-info text-dark'],
                'delivering' => ['label' => 'Delivering', 'badge' => 'bg-primary text-white'],
                'completed'  => ['label' => 'Completed', 'badge' => 'bg-success text-white'],
                'cancelled'  => ['label' => 'Cancelled', 'badge' => 'bg-danger text-white'],
            ];
        @endphp

        @foreach($tabs as $key => $tab)
            <li class="nav-item">
                <button type="button"
                        class="nav-link fw-semibold {{ $currentTab === $key ? 'active bg-dark text-warning shadow-sm' : 'text-dark' }}"
                        data-filter="{{ $key }}"
                        onclick="filterOrderRows('{{ $key }}', this)">
                    {{ $tab['label'] }}
                    <span class="badge rounded-pill {{ $tab['badge'] }} ms-1">{{ $counts[$key] }}</span>
                </button>
            </li>
        @endforeach
    </ul>

    {{-- Order List / Table --}}
    <div class="cg-orders-table-wrap">
        <div class="table-responsive">
            <table class="table cg-orders-table align-middle mb-0" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>អតិថិជន & ទូរស័ព្ទ</th>
                        <th>ទីតាំងដឹកជញ្ជូន / Pickup</th>
                        <th>មុខទំនិញកម្ម៉ង់</th>
                        <th>តម្លៃសរុប</th>
                        <th>ការទូទាត់</th>
                        <th>ស្ថានភាព</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordersSource as $order)
                        @php
                            $normStatus = $normalizeStatus(data_get($order, 'status'));
                            $rawItems = data_get($order, 'items', []);
                            if (is_array($rawItems)) {
                                $orderItems = $rawItems;
                            } elseif (is_string($rawItems) && $rawItems !== '') {
                                $decoded = json_decode($rawItems, true);
                                $orderItems = is_array($decoded) ? $decoded : [];
                            } else {
                                $orderItems = [];
                            }

                            $locationAddr = data_get($order, 'location_address');
                            $deliveryType = strtolower((string) data_get($order, 'delivery_type', ''));
                            $isPickup = empty($locationAddr) || str_contains($deliveryType, 'pickup');

                            $paymentMethod = strtoupper((string) data_get($order, 'payment_method', 'COD'));
                            $paymentStatus = strtolower((string) data_get($order, 'payment_status', ''));
                            $isPaid = $paymentStatus === 'paid' || in_array($paymentMethod, ['KHQR', 'ABA', 'ABA PAYWAY'], true);

                            $statusBadge = match($normStatus) {
                                'pending'    => 'bg-warning text-dark border-warning',
                                'preparing'  => 'bg-info text-dark border-info',
                                'delivering' => 'bg-primary text-white border-primary',
                                'completed'  => 'bg-success text-white border-success',
                                'cancelled'  => 'bg-danger text-white border-danger',
                                default      => 'bg-secondary text-white border-secondary',
                            };

                            $nextAction = match($normStatus) {
                                'pending'    => ['value' => 'Preparing', 'label' => 'ទទួល & ឆុង', 'btn' => 'btn-info text-dark'],
                                'preparing'  => ['value' => 'Delivering', 'label' => 'ចេញដឹក', 'btn' => 'btn-primary'],
                                'delivering' => ['value' => 'Completed', 'label' => 'រួចរាល់', 'btn' => 'btn-success'],
                                default      => null,
                            };

                            $statusUrl = Route::has('admin.order.status')
                                ? route('admin.order.status', $order->id)
                                : (Route::has('admin.orders.updateStatus') ? route('admin.orders.updateStatus', $order->id) : '#');

                            $orderCode = data_get($order, 'order_code') ?? data_get($order, 'id');
                            $custName  = data_get($order, 'customer_name', '-');
                            $custPhone = data_get($order, 'phone', '');
                            $totalCups = data_get($order, 'total_cups') ?? collect($orderItems)->sum(fn($i) => (int) data_get($i, 'qty', 1));
                            $totalPrice = (float) data_get($order, 'total_price', 0);
                            $mapLink = data_get($order, 'map_link');
                            $safeMapLink = (!empty($mapLink) && preg_match('/^https?:\/\//i', $mapLink)) ? $mapLink : null;
                        @endphp

                        <tr class="order-row"
                            data-status="{{ $normStatus }}"
                            data-search="{{ strtolower('#'.$orderCode.' '.$order->id.' '.$custName.' '.$custPhone) }}">
                            <td class="fw-bold text-dark whitespace-nowrap">
                                <div>#{{ $orderCode }}</div>
                                <div class="small text-muted fw-normal">{{ $formatTime(data_get($order, 'created_at')) }}</div>
                            </td>

                            <td>
                                <div class="fw-bold text-dark">{{ $custName }}</div>
                                @if($custPhone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $custPhone) }}"
                                       class="small text-primary fw-semibold text-decoration-none">
                                        <i class="fa-solid fa-phone me-1" style="font-size: 0.72rem;"></i>{{ $custPhone }}
                                    </a>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>

                            <td style="max-width: 220px;">
                                @if($isPickup)
                                    <span class="badge rounded-pill px-2.5 py-1.5"
                                          style="background-color: #FAF6F0; color: #2C1A12; border: 1px solid #E5D7C2;">
                                        Pickup (មកយកផ្ទាល់)
                                    </span>
                                @else
                                    <small class="d-block text-truncate text-dark fw-medium" title="{{ $locationAddr }}">
                                        {{ $locationAddr }}
                                    </small>
                                    @if($safeMapLink)
                                        <a href="{{ $safeMapLink }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="small fw-semibold text-decoration-none"
                                           style="color: #9A7410;">
                                            <i class="fa-solid fa-location-dot me-1"></i>មើលផែនទី
                                        </a>
                                    @endif
                                @endif
                            </td>

                            <td style="min-width: 190px;">
                                @foreach($orderItems as $item)
                                    @php
                                        $itemName = data_get($item, 'name_km') ?? data_get($item, 'name', 'Item');
                                        $itemSize = data_get($item, 'size');
                                        $itemQty  = data_get($item, 'qty', 1);
                                    @endphp
                                    <span class="cg-item-chip">
                                        <span>{{ $itemName }}</span>
                                        @if(!empty($itemSize))
                                            <span class="text-muted">({{ $itemSize }})</span>
                                        @endif
                                        <strong class="text-dark">x{{ $itemQty }}</strong>
                                    </span>
                                @endforeach
                            </td>

                            <td class="whitespace-nowrap">
                                <span class="fw-bold text-danger fs-6">${{ number_format($totalPrice, 2) }}</span>
                                <div class="small text-muted">({{ $totalCups }} កែវ)</div>
                            </td>

                            <td class="whitespace-nowrap">
                                <span class="badge rounded-pill px-2.5 py-1"
                                      style="background-color: #20130D; color: #F3D36B;">
                                    {{ $paymentMethod }}
                                </span>
                                <div class="mt-1">
                                    @if($isPaid)
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">
                                            Paid
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                            Unpaid
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="whitespace-nowrap">
                                <form action="{{ $statusUrl }}" method="POST">
                                    @csrf
                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="form-select form-select-sm fw-bold rounded-3 {{ $statusBadge }}"
                                            style="min-width: 132px; cursor: pointer;">
                                        <option value="Pending" {{ $normStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Preparing" {{ $normStatus === 'preparing' ? 'selected' : '' }}>Preparing</option>
                                        <option value="Delivering" {{ $normStatus === 'delivering' ? 'selected' : '' }}>Delivering</option>
                                        <option value="Completed" {{ $normStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ $normStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>

                            <td class="text-end whitespace-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    @if($nextAction)
                                        <form action="{{ $statusUrl }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="status" value="{{ $nextAction['value'] }}">
                                            <button type="submit" class="btn btn-sm {{ $nextAction['btn'] }} fw-bold rounded-3 px-3 text-nowrap">
                                                {{ $nextAction['label'] }}
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button"
                                            class="btn btn-sm btn-outline-dark fw-semibold rounded-3 px-3 text-nowrap"
                                            data-bs-toggle="modal"
                                            data-bs-target="#orderDetailModal{{ $order->id }}">
                                        View Details
                                    </button>

                                    @if(!in_array($normStatus, ['completed', 'cancelled'], true))
                                        <form action="{{ $statusUrl }}"
                                            method="POST"
                                            class="m-0"
                                            onsubmit="return confirm('តើអ្នកពិតជាចង់ Cancel ការកម្ម៉ង់ #{{ $orderCode }} មែនទេ?')">
                                            @csrf
                                            <input type="hidden" name="status" value="Cancelled">
                                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold rounded-3 px-3 text-nowrap">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                {{-- Modal View Details / វិក្កយបត្រ --}}
                                <div class="modal fade text-start" id="orderDetailModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                                            <div class="modal-header px-4 py-3"
                                                 style="background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 100%); color: #F3D36B; border-bottom: 2px solid #D4AF37;">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="fa-solid fa-file-invoice me-2"></i>វិក្កយបត្រកម្ម៉ង់ #{{ $orderCode }}
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4" style="background-color: #FFFDF9;">
                                                <div class="p-3 rounded-3 mb-3 small" style="background-color: #FAF6F0; border: 1px solid #E7DAC6;">
                                                    <div class="mb-1"><strong>អតិថិជន:</strong> {{ $custName }} @if($custPhone) ({{ $custPhone }}) @endif</div>
                                                    <div class="mb-1"><strong>ប្រភេទទទួល:</strong> {{ $isPickup ? 'Pickup' : 'Delivery' }}</div>
                                                    @if(!$isPickup)
                                                        <div class="mb-1"><strong>ទីតាំង:</strong> {{ $locationAddr }}</div>
                                                    @endif
                                                    <div class="mb-1"><strong>ការទូទាត់:</strong> {{ $paymentMethod }} — {{ $isPaid ? 'Paid' : 'Unpaid' }}</div>
                                                    <div>
                                                        <strong>ស្ថានភាព:</strong>
                                                        <span class="badge rounded-pill {{ $statusBadge }}">{{ ucfirst($normStatus) }}</span>
                                                    </div>
                                                </div>

                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered mb-0 bg-white">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>មុខទំនិញ</th>
                                                                <th class="text-center">ចំនួន</th>
                                                                <th class="text-end">តម្លៃ</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($orderItems as $item)
                                                                @php
                                                                    $qty = (int) data_get($item, 'qty', 1);
                                                                    $price = (float) data_get($item, 'price', 0);
                                                                    $toppingsVal = data_get($item, 'toppings');
                                                                    $toppingsText = is_array($toppingsVal) ? implode(', ', $toppingsVal) : (string) ($toppingsVal ?? '');
                                                                @endphp
                                                                <tr>
                                                                    <td>
                                                                        <div class="fw-semibold">
                                                                            {{ data_get($item, 'name_km') ?? data_get($item, 'name', 'Item') }}
                                                                        </div>
                                                                        @if(data_get($item, 'size') || data_get($item, 'sweetness') || $toppingsText !== '')
                                                                            <div class="small text-muted">
                                                                                {{ data_get($item, 'size', '') }}
                                                                                {{ data_get($item, 'sweetness', '') }}
                                                                                {{ $toppingsText }}
                                                                            </div>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">{{ $qty }}</td>
                                                                    <td class="text-end fw-semibold">${{ number_format($price * $qty, 2) }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="table-warning fw-bold">
                                                                <td colspan="2" class="text-end">សរុបទឹកប្រាក់:</td>
                                                                <td class="text-end text-danger">${{ number_format($totalPrice, 2) }}</td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer px-4 py-3 bg-white border-top">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">
                                                    បិទ
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm fw-bold rounded-3 px-3"
                                                        style="background: linear-gradient(135deg, #E8C766 0%, #D4AF37 60%, #B28D1B 100%); color: #1B0F0A; border: none;"
                                                        onclick="window.print()">
                                                    <i class="fa-solid fa-print me-1"></i> បោះពុម្ពវិក្កយបត្រ
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fa-solid fa-receipt fs-3 d-block mb-2 opacity-50"></i>
                                មិនទាន់មានទិន្នន័យការកម្ម៉ង់នៅឡើយទេ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let activeStatusFilter = 'all';

    function filterOrderRows(status, btnElement) {
        activeStatusFilter = status;
        document.querySelectorAll('#orderFilterTabs .nav-link').forEach(btn => {
            btn.classList.remove('active', 'bg-dark', 'text-warning', 'shadow-sm');
            btn.classList.add('text-dark');
        });
        if (btnElement) {
            btnElement.classList.add('active', 'bg-dark', 'text-warning', 'shadow-sm');
            btnElement.classList.remove('text-dark');
        }
        applyOrderFilters();
    }

    document.getElementById('orderSearchInput')?.addEventListener('input', applyOrderFilters);

    function applyOrderFilters() {
        const keyword = (document.getElementById('orderSearchInput')?.value || '').toLowerCase().trim();
        document.querySelectorAll('#ordersTable tbody tr.order-row').forEach(row => {
            const matchStatus = (activeStatusFilter === 'all' || row.getAttribute('data-status') === activeStatusFilter);
            const matchKeyword = (!keyword || (row.getAttribute('data-search') || '').includes(keyword));
            row.style.display = (matchStatus && matchKeyword) ? '' : 'none';
        });
    }
</script>
@endpush