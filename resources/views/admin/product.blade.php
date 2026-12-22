@extends('admin.layout')

@section('title', 'Products Stock - MORNING COFFEE')

@section('content')
    @php
        $stockValue = function ($p) {
            return (int) ($p->stock ?? $p->quantity ?? 0);
        };
        $inStockProducts  = $products->filter(fn($p) => $stockValue($p) > 0);
        $outStockProducts = $products->filter(fn($p) => $stockValue($p) <= 0);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h3 class="fw-bold mb-0">បញ្ជីភេសជ្ជៈ និងស្ថានភាពស្តុក (Products Stock)</h3>
        <a href="{{ route('admin.product.index') }}" class="btn btn-gold">
            + បន្ថែម / គ្រប់គ្រងភេសជ្ជៈ
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-coffee p-3 text-center">
                <h6 class="text-muted">ភេសជ្ជៈសរុប</h6>
                <h2 class="fw-bold text-dark mb-0">{{ $products->count() }} មុខ</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-coffee p-3 text-center border border-success">
                <h6 class="text-success fw-bold">មាននៅស្តុក (In Stock)</h6>
                <h2 class="fw-bold text-success mb-0">{{ $inStockProducts->count() }} មុខ</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-coffee p-3 text-center border border-danger">
                <h6 class="text-danger fw-bold">អស់ស្តុក (Out of Stock)</h6>
                <h2 class="fw-bold text-danger mb-0">{{ $outStockProducts->count() }} មុខ</h2>
            </div>
        </div>
    </div>

    <ul class="nav nav-pills mb-3" id="stockTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-all" type="button">
                ទាំងអស់ ({{ $products->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-in" type="button">
                មាននៅស្តុក ({{ $inStockProducts->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-out" type="button">
                អស់ស្តុក ({{ $outStockProducts->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        @foreach([
            ['id' => 'tab-all', 'active' => 'show active', 'list' => $products],
            ['id' => 'tab-in',  'active' => '',            'list' => $inStockProducts],
            ['id' => 'tab-out', 'active' => '',            'list' => $outStockProducts],
        ] as $tab)
            <div class="tab-pane fade {{ $tab['active'] }}" id="{{ $tab['id'] }}">
                <div class="bg-white p-3 rounded border border-warning">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>រូបភាព</th>
                                    <th>ឈ្មោះខ្មែរ</th>
                                    <th>ឈ្មោះអង់គ្លេស</th>
                                    <th>តម្លៃ</th>
                                    <th>ស្ថានភាព</th>
                                    <th class="text-end">ចំនួនស្តុក</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tab['list'] as $product)
                                    @php
                                        $qty = $stockValue($product);
                                        $imgUrl = $product->image
                                            ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://'])
                                                ? $product->image
                                                : asset(ltrim($product->image, '/')))
                                            : 'https://placehold.co/50x50?text=No+Img';
                                    @endphp
                                    <tr class="{{ $qty <= 0 ? 'table-danger' : '' }}">
                                        <td>
                                            <img src="{{ $imgUrl }}"
                                                 alt="{{ $product->name_en }}"
                                                 class="rounded border"
                                                 style="width: 50px; height: 50px; object-fit: cover;"
                                                 onerror="this.src='https://placehold.co/50x50?text=No+Img'">
                                        </td>
                                        <td class="fw-bold">{{ $product->name_km }}</td>
                                        <td>{{ $product->name_en }}</td>
                                        <td class="text-success fw-bold">${{ number_format((float) $product->price, 2) }}</td>
                                        <td>
                                            @if($qty > 0)
                                                <span class="badge bg-success">មាននៅស្តុក</span>
                                            @else
                                                <span class="badge bg-danger">អស់ស្តុក</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.product.stock', $product->id) }}" method="POST" class="d-inline-flex align-items-center justify-content-end gap-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="stock" value="{{ $qty }}" min="0"
                                                       class="form-control form-control-sm text-center" style="width: 75px;">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">រក្សាទុក</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">មិនមានទិន្នន័យភេសជ្ជៈ</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection