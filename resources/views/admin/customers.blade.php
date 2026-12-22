@extends('admin.layout')

@section('title', 'Customers')

@php
    use Illuminate\Support\Carbon;

    $customersList = isset($customers) ? collect($customers) : collect();

    $formatDate = function ($dt) {
        if (empty($dt)) return '-';
        try {
            return Carbon::parse($dt)->format('d/m/Y H:i');
        } catch (\Throwable $e) {
            return (string) $dt;
        }
    };
@endphp

@push('styles')
<style>
    .cg-cust-banner {
        background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
        border: 1px solid rgba(212, 175, 55, 0.45);
        box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
        border-radius: 22px;
    }
    .cg-cust-search {
        background-color: rgba(255, 253, 249, 0.96);
        border: 1.5px solid rgba(212, 175, 55, 0.45);
        border-radius: 14px;
        padding: 9px 14px;
        min-width: 260px;
        font-size: 0.92rem;
        color: #1F120C;
        transition: all 0.2s ease;
    }
    .cg-cust-search:focus {
        outline: none;
        background-color: #FFFFFF;
        border-color: #F3D36B;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }
    .cg-cust-table-wrap {
        background: #FFFFFF;
        border: 1px solid rgba(212, 175, 55, 0.35);
        border-radius: 20px;
        box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
        overflow: hidden;
    }
    .cg-cust-table thead th {
        background-color: #20130D;
        color: #F3D36B;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 13px 14px;
        border: none;
        white-space: nowrap;
    }
    .cg-cust-table tbody td {
        padding: 12px 14px;
        border-color: #F3ECE0;
        vertical-align: middle;
    }
    .cg-cust-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.06);
    }
    .cg-cust-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: rgba(212, 175, 55, 0.16);
        border: 1px solid rgba(212, 175, 55, 0.4);
        color: #8E690E;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.92rem;
    }
</style>
@endpush

@section('content')
    {{-- Header Banner --}}
    <div class="cg-cust-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-users"></i>
                    <span>CUSTOMER DIRECTORY</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2.5">
                    <h3 class="fw-bold mb-0 text-white">បញ្ជីអតិថិជន (Customers)</h3>
                    <span class="badge rounded-pill px-3 py-1.5 fs-6 fw-bold"
                          style="background: rgba(212, 175, 55, 0.18); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.4);">
                        {{ $customersList->count() }} នាក់
                    </span>
                </div>
                <p class="mb-0 mt-1 small" style="color: rgba(250, 246, 240, 0.78);">
                    ពិនិត្យព័ត៌មានទំនាក់ទំនង ទីតាំងដឹកជញ្ជូន ចំនួនកម្ម៉ង់សរុប និងប្រវត្តិទិញរបស់អតិថិជន
                </p>
            </div>

            <div class="w-100 w-sm-auto">
                <input type="text"
                       id="customerSearchInput"
                       class="cg-cust-search w-100"
                       placeholder="ស្វែងរកឈ្មោះ ទូរស័ព្ទ ឬ Email...">
            </div>
        </div>
    </div>

    {{-- Customers Table --}}
    <div class="cg-cust-table-wrap">
        <div class="table-responsive">
            <table class="table cg-cust-table align-middle mb-0" id="customersTable">
                <thead>
                    <tr>
                        <th>ឈ្មោះអតិថិជន</th>
                        <th>ទូរស័ព្ទ / Email</th>
                        <th>ទីតាំងដែលធ្លាប់ប្រើ</th>
                        <th class="text-center">Total Orders</th>
                        <th class="text-end">Total Spent</th>
                        <th class="text-end">ប្រវត្តិកម្ម៉ង់</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customersList as $index => $cust)
                        @php
                            $custName    = $cust->customer_name ?? ($cust->name ?? 'អតិថិជន');
                            $custPhone   = $cust->phone ?? '-';
                            $custEmail   = $cust->email ?? '';
                            $custAddress = $cust->location_address ?? ($cust->address ?? '-');
                            $rawOrders   = $cust->orders ?? ($cust->order_history ?? []);
                            $ordersHist  = collect(is_array($rawOrders) || $rawOrders instanceof \Traversable ? $rawOrders : []);
                            $totalOrders = $cust->total_orders ?? $ordersHist->count();
                            $totalSpent  = (float) ($cust->total_spent ?? 0);
                            $initial     = mb_strtoupper(mb_substr(trim((string) $custName), 0, 1, 'UTF-8'), 'UTF-8');
                        @endphp
                        <tr data-search="{{ strtolower($custName.' '.$custPhone.' '.$custEmail.' '.$custAddress) }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="cg-cust-avatar">{{ $initial ?: 'C' }}</span>
                                    <span class="fw-bold text-dark">{{ $custName }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $custPhone }}</div>
                                @if($custEmail)
                                    <small class="text-muted">{{ $custEmail }}</small>
                                @endif
                            </td>
                            <td style="max-width: 240px;">
                                <span class="small text-secondary d-inline-block text-truncate" style="max-width: 230px;" title="{{ $custAddress }}">
                                    {{ $custAddress }}
                                </span>
                            </td>
                            <td class="text-center whitespace-nowrap">
                                <span class="badge rounded-pill px-3 py-1.5 fw-bold bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $totalOrders }} ដង
                                </span>
                            </td>
                            <td class="text-end text-success fw-bold whitespace-nowrap fs-6">
                                ${{ number_format($totalSpent, 2) }}
                            </td>
                            <td class="text-end whitespace-nowrap">
                                <button type="button"
                                        class="btn btn-sm fw-bold rounded-3 px-3"
                                        style="background: linear-gradient(135deg, #E8C766 0%, #D4AF37 60%, #B28D1B 100%); color: #1B0F0A; border: none;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#customerHistoryModal{{ $index }}">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i> មើលប្រវត្តិ
                                </button>

                                {{-- Customer Detail View Modal --}}
                                <div class="modal fade text-start" id="customerHistoryModal{{ $index }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                                            <div class="modal-header px-4 py-3"
                                                 style="background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 100%); color: #F3D36B; border-bottom: 2px solid #D4AF37;">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="fa-solid fa-user-clock me-2"></i>ប្រវត្តិការកម្ម៉ង់ — {{ $custName }}
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4" style="background-color: #FFFDF9;">
                                                <div class="row g-2 mb-3 small p-3 rounded-3" style="background-color: #FAF6F0; border: 1px solid #E7DAC6;">
                                                    <div class="col-md-4"><strong>ទូរស័ព្ទ:</strong> {{ $custPhone }}</div>
                                                    <div class="col-md-4"><strong>សរុបកម្ម៉ង់:</strong> {{ $totalOrders }} ដង</div>
                                                    <div class="col-md-4"><strong>ចំណាយសរុប:</strong> <span class="text-success fw-bold">${{ number_format($totalSpent, 2) }}</span></div>
                                                    <div class="col-12"><strong>ទីតាំង:</strong> {{ $custAddress }}</div>
                                                </div>

                                                <div class="table-responsive rounded-3 border">
                                                    <table class="table table-sm table-bordered mb-0 bg-white">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Order ID</th>
                                                                <th>កាលបរិច្ឆេទ</th>
                                                                <th>ភេសជ្ជៈដែលកម្ម៉ង់</th>
                                                                <th class="text-end">តម្លៃ</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse($ordersHist as $ord)
                                                                @php
                                                                    $ordItemsRaw = data_get($ord, 'items', []);
                                                                    if (is_array($ordItemsRaw)) {
                                                                        $oItems = $ordItemsRaw;
                                                                    } elseif (is_string($ordItemsRaw) && $ordItemsRaw !== '') {
                                                                        $decoded = json_decode($ordItemsRaw, true);
                                                                        $oItems = is_array($decoded) ? $decoded : [];
                                                                    } else {
                                                                        $oItems = [];
                                                                    }
                                                                    $ordId    = data_get($ord, 'order_code') ?? data_get($ord, 'id', '-');
                                                                    $ordDate  = $formatDate(data_get($ord, 'created_at'));
                                                                    $ordPrice = (float) (data_get($ord, 'total_price', 0));
                                                                @endphp
                                                                <tr>
                                                                    <td class="fw-bold text-dark">#{{ $ordId }}</td>
                                                                    <td class="small text-muted">{{ $ordDate }}</td>
                                                                    <td>
                                                                        @foreach($oItems as $it)
                                                                            @php
                                                                                $itName = data_get($it, 'name_km') ?? data_get($it, 'name', 'Item');
                                                                                $itQty  = data_get($it, 'qty', 1);
                                                                            @endphp
                                                                            <span class="badge rounded-pill px-2.5 py-1 mb-1"
                                                                                  style="background-color: #FAF6F0; color: #2C1A12; border: 1px solid #E7DAC6;">
                                                                                {{ $itName }} x{{ $itQty }}
                                                                            </span>
                                                                        @endforeach
                                                                    </td>
                                                                    <td class="text-end fw-bold text-danger">${{ number_format($ordPrice, 2) }}</td>
                                                                </tr>
                                                            @empty
                                                                <tr>
                                                                    <td colspan="4" class="text-center text-muted py-3">មិនទាន់មានប្រវត្តិកម្ម៉ង់លម្អិត</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer px-4 py-3 bg-white border-top">
                                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">បិទ</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fa-solid fa-users fs-3 d-block mb-2 opacity-50"></i>
                                មិនទាន់មានទិន្នន័យអតិថិជននៅឡើយទេ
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
    document.getElementById('customerSearchInput')?.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('#customersTable tbody tr[data-search]').forEach(tr => {
            const text = tr.getAttribute('data-search') || '';
            tr.style.display = (!q || text.includes(q)) ? '' : 'none';
        });
    });
</script>
@endpush