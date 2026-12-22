@extends('admin.layout')

@section('title', 'Add Product')

@php
    use Illuminate\Support\Str;

    $categoriesList = isset($categories) ? collect($categories) : collect();
    $productsList   = isset($products) ? collect($products) : collect();
    $defaultImg     = 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=120';

    $resolveImg = function ($path, $fallback = null) use ($defaultImg) {
        $fb = $fallback ?? $defaultImg;
        if (empty($path)) return $fb;
        return Str::startsWith($path, ['http://', 'https://']) ? $path : asset(ltrim($path, '/'));
    };
@endphp

@push('styles')
<style>
    .cg-page-banner {
        background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
        border: 1px solid rgba(212, 175, 55, 0.45);
        box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
        border-radius: 22px;
    }
    .cg-section-card {
        background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
        border: 1px solid rgba(212, 175, 55, 0.32);
        border-radius: 20px;
        box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
    }
    .cg-step-title {
        color: #2C1A12;
        font-weight: 700;
        font-size: 1rem;
        padding-bottom: 10px;
        margin-bottom: 16px;
        border-bottom: 1px solid #EFE4D4;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cg-step-badge {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: rgba(212, 175, 55, 0.18);
        border: 1px solid rgba(212, 175, 55, 0.45);
        color: #9A7410;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .cg-option-box {
        background-color: #FAF6F0;
        border: 1px solid #E7DAC6;
        border-radius: 14px;
        padding: 12px 14px;
        height: 100%;
    }
    .cg-input, .cg-select {
        border-radius: 12px !important;
        border: 1.5px solid #E5D7C2 !important;
        background-color: #FAF6F0 !important;
        padding: 10px 13px !important;
        font-size: 0.94rem;
        transition: all 0.2s ease;
    }
    .cg-input:focus, .cg-select:focus {
        background-color: #FFFFFF !important;
        border-color: #D4AF37 !important;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.18) !important;
    }
    .btn-cg-gold {
        background: linear-gradient(135deg, #E8C766 0%, #D4AF37 58%, #B28D1B 100%);
        color: #1B0F0A;
        font-weight: 700;
        border: none;
        border-radius: 12px;
        padding: 10px 22px;
        box-shadow: 0 10px 20px rgba(178, 141, 27, 0.24);
        transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }
    .btn-cg-gold:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 24px rgba(178, 141, 27, 0.34);
        filter: brightness(1.03);
        color: #1B0F0A;
    }
    .cg-table-wrap {
        background: #FFFFFF;
        border: 1px solid rgba(212, 175, 55, 0.35);
        border-radius: 20px;
        box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
        overflow: hidden;
    }
    .cg-table thead th {
        background-color: #20130D;
        color: #F3D36B;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 13px 14px;
        border: none;
        white-space: nowrap;
    }
    .cg-table tbody td {
        padding: 12px 14px;
        border-color: #F3ECE0;
        vertical-align: middle;
    }
    .cg-table tbody tr:hover {
        background-color: rgba(212, 175, 55, 0.06);
    }
</style>
@endpush

@section('content')
    {{-- Header Banner --}}
    <div class="cg-page-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-mug-hot"></i>
                    <span>PRODUCT MANAGEMENT</span>
                </div>
                <h3 class="fw-bold mb-1 text-white">បន្ថែមភេសជ្ជៈ / ផលិតផលថ្មី</h3>
                <p class="mb-0 small" style="color: rgba(250, 246, 240, 0.78);">
                    បង្កើតមុខភេសជ្ជៈ កំណត់តម្លៃ ជម្រើសផ្អែម/ទំហំ និងកែសម្រួលបញ្ជីផលិតផល
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill px-3 py-2 fs-6 fw-bold"
                      style="background: rgba(212, 175, 55, 0.18); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.4);">
                    <i class="fa-solid fa-layer-group me-1"></i> សរុប {{ $productsList->count() }} មុខ
                </span>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <div class="fw-bold mb-1">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> សូមពិនិត្យទិន្នន័យឡើងវិញ៖
            </div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Add Product Form Card --}}
    <div class="cg-section-card p-4 p-md-5 mb-5">
        <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- ១. ព័ត៌មានមូលដ្ឋាន --}}
            <div class="cg-step-title">
                <span class="cg-step-badge">១</span>
                <span>ព័ត៌មានមូលដ្ឋាន (Basic Info)</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">ឈ្មោះភេសជ្ជៈ (ភាសាខ្មែរ) <span class="text-danger">*</span></label>
                    <input type="text"
                           name="name_km"
                           value="{{ old('name_km') }}"
                           class="form-control cg-input"
                           placeholder="ឧ. កាហ្វេដូងក្រអូប"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold small">ឈ្មោះភេសជ្ជៈ (ភាសាអង់គ្លេស) <span class="text-danger">*</span></label>
                    <input type="text"
                           name="name_en"
                           value="{{ old('name_en') }}"
                           class="form-control cg-input"
                           placeholder="ឧ. Coconut Coffee"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">ប្រភេទ (Category) <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select cg-select" required>
                        <option value="">-- ជ្រើសរើសប្រភេទ --</option>
                        @foreach($categoriesList as $cat)
                            <option value="{{ $cat->id }}" {{ (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name_km ?? '' }} ({{ $cat->name_en ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">តម្លៃលក់ Price ($) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold" style="border-radius: 12px 0 0 12px; border: 1.5px solid #E5D7C2; background:#F5EFE6;">$</span>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="price"
                               value="{{ old('price') }}"
                               class="form-control cg-input"
                               style="border-radius: 0 12px 12px 0 !important;"
                               placeholder="2.50"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold small">ថ្លៃដើម Cost ($)</label>
                    <div class="input-group">
                        <span class="input-group-text fw-bold" style="border-radius: 12px 0 0 12px; border: 1.5px solid #E5D7C2; background:#F5EFE6;">$</span>
                        <input type="number"
                               step="0.01"
                               min="0"
                               name="cost"
                               value="{{ old('cost') }}"
                               class="form-control cg-input"
                               style="border-radius: 0 12px 12px 0 !important;"
                               placeholder="1.10">
                    </div>
                </div>
            </div>

            {{-- ២. ជម្រើសបន្ថែម --}}
            <div class="cg-step-title">
                <span class="cg-step-badge">២</span>
                <span>ជម្រើសបន្ថែម (Size, Sweetness Level, Toppings / Add-ons)</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-4">
                    <div class="cg-option-box">
                        <label class="form-label fw-bold small d-block mb-2">
                            <i class="fa-solid fa-cup-straw text-warning me-1"></i> ទំហំ (Size)
                        </label>
                        @php $oldSizes = is_array(old('sizes')) ? old('sizes') : ['M']; @endphp
                        <div class="d-flex flex-wrap gap-3">
                            @foreach(['S' => 'S', 'M' => 'M', 'L' => 'L'] as $val => $label)
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="sizes[]"
                                           value="{{ $val }}"
                                           id="size_{{ $val }}"
                                           {{ in_array($val, $oldSizes, true) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold small" for="size_{{ $val }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cg-option-box">
                        <label class="form-label fw-bold small d-block mb-2">
                            <i class="fa-solid fa-droplet text-warning me-1"></i> កម្រិតផ្អែម (Sweetness Level)
                        </label>
                        @php $oldSweetness = is_array(old('sweetness_levels')) ? old('sweetness_levels') : ['100%', '50%']; @endphp
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(['0%', '25%', '50%', '75%', '100%'] as $sweet)
                                @php $sweetId = 'sweet_' . str_replace('%', '', $sweet); @endphp
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="sweetness_levels[]"
                                           value="{{ $sweet }}"
                                           id="{{ $sweetId }}"
                                           {{ in_array($sweet, $oldSweetness, true) ? 'checked' : '' }}>
                                    <label class="form-check-label small fw-semibold" for="{{ $sweetId }}">{{ $sweet }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cg-option-box">
                        <label class="form-label fw-bold small d-block mb-2">
                            <i class="fa-solid fa-boba text-warning me-1"></i> Toppings / Add-ons
                        </label>
                        @php $oldToppings = is_array(old('toppings')) ? old('toppings') : []; @endphp
                        <div class="row g-1">
                            @foreach([
                                'Boba / Pearl' => 'គុជ (Pearl)',
                                'Cheese Foam' => 'ពពុះឈីស (Cheese Foam)',
                                'Coconut Jelly' => 'ចាហួយដូង (Jelly)',
                                'Extra Shot' => 'ថែមកាហ្វេ (Extra Shot)'
                            ] as $key => $label)
                                @php $topId = 'top_' . Str::slug($key); @endphp
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="toppings[]"
                                               value="{{ $key }}"
                                               id="{{ $topId }}"
                                               {{ in_array($key, $oldToppings, true) ? 'checked' : '' }}>
                                        <label class="form-check-label small" for="{{ $topId }}">{{ $label }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- ៣. រូបភាព និងស្ថានភាព --}}
            <div class="cg-step-title">
                <span class="cg-step-badge">៣</span>
                <span>រូបភាព និងស្ថានភាព (Image & Status)</span>
            </div>

            <div class="row g-3 mb-4 align-items-start">
                <div class="col-md-7">
                    <label class="form-label fw-bold small">រូបភាពផលិតផល (Product Image)</label>
                    <input type="file" name="image" id="productImageInput" class="form-control cg-input" accept="image/*">
                    <div class="mt-2 d-flex align-items-center gap-3 p-2 rounded-3 bg-white border">
                        <img id="newProductPreview"
                             src="{{ $defaultImg }}"
                             alt="Preview"
                             width="54" height="54"
                             class="rounded-3 object-fit-cover border">
                        <div>
                            <div class="small fw-semibold text-dark">មើលរូបភាពជាមុន</div>
                            <small class="text-muted">គាំទ្រ JPG, PNG, WEBP</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-bold small">ស្ថានភាព (Status) <span class="text-danger">*</span></label>
                    <select name="status" class="form-select cg-select" required>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color: #EFE4D4 !important;">
                <button type="submit" class="btn btn-cg-gold">
                    <i class="fa-solid fa-floppy-disk me-1"></i> រក្សាទុកភេសជ្ជៈថ្មី
                </button>
                <button type="reset" class="btn btn-outline-secondary rounded-3 px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-rotate-left me-1"></i> សម្អាតទម្រង់
                </button>
            </div>
        </form>
    </div>

    {{-- Products Table --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0" style="color: #2C1A12;">បញ្ជីភេសជ្ជៈដែលបានបង្កើត</h5>
            <small class="text-muted">គ្រប់គ្រងតម្លៃ ស្ថានភាព និងកែសម្រួលព័ត៌មានភេសជ្ជៈ</small>
        </div>
    </div>

    <div class="cg-table-wrap">
        <div class="table-responsive">
            <table class="table cg-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>រូបភាព</th>
                        <th>ឈ្មោះខ្មែរ</th>
                        <th>ឈ្មោះអង់គ្លេស</th>
                        <th>ប្រភេទ</th>
                        <th>តម្លៃ / ថ្លៃដើម</th>
                        <th>ស្ថានភាព</th>
                        <th class="text-end">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productsList as $p)
                        @php
                            $pStatus = strtolower((string) ($p->status ?? 'active'));
                            $pImg    = $resolveImg($p->image ?? null);
                        @endphp
                        <tr>
                            <td>
                                <img src="{{ $pImg }}"
                                     onerror="this.onerror=null;this.src='{{ $defaultImg }}';"
                                     width="50" height="50"
                                     class="rounded-3 object-fit-cover border"
                                     alt="{{ $p->name_en ?? 'Product' }}">
                            </td>
                            <td class="fw-bold text-dark">{{ $p->name_km ?? '-' }}</td>
                            <td class="text-secondary">{{ $p->name_en ?? '-' }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1"
                                      style="background-color: #FAF6F0; color: #2C1A12; border: 1px solid #E5D7C2;">
                                    {{ $p->category->name_km ?? ($p->category->name_en ?? '-') }}
                                </span>
                            </td>
                            <td>
                                <div class="text-danger fw-bold">${{ number_format((float) ($p->price ?? 0), 2) }}</div>
                                @if(isset($p->cost) && $p->cost !== null && $p->cost !== '')
                                    <small class="text-muted">Cost: ${{ number_format((float) $p->cost, 2) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 {{ $pStatus === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' }}">
                                    {{ ucfirst($pStatus) }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-end gap-3">
                                    <button type="button"
                                            class="btn btn-sm btn-warning fw-bold rounded-3 px-3 text-nowrap"
                                            onclick="openEditProductModal(this)"
                                            data-id="{{ $p->id }}"
                                            data-name-km="{{ $p->name_km ?? '' }}"
                                            data-name-en="{{ $p->name_en ?? '' }}"
                                            data-price="{{ $p->price ?? 0 }}"
                                            data-cost="{{ $p->cost ?? '' }}"
                                            data-status="{{ $pStatus }}"
                                            data-category-id="{{ $p->category_id ?? '' }}"
                                            data-image="{{ $pImg }}">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                    </button>

                                    <form action="{{ route('admin.product.delete', $p->id) }}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('ចង់លុបភេសជ្ជៈនេះមែនទេ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-3 px-3 text-nowrap"
                                                aria-label="Delete product">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-solid fa-mug-hot fs-3 d-block mb-2 opacity-50"></i>
                                មិនទាន់មានភេសជ្ជៈនៅឡើយទេ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header px-4 py-3" style="background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 100%); color: #F3D36B; border-bottom: 2px solid #D4AF37;">
                <h5 class="modal-title fw-bold" id="editProductModalLabel">
                    <i class="fa-solid fa-pen-to-square me-2"></i>កែសម្រួលភេសជ្ជៈ (Edit Product)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4" style="background-color: #FFFDF9;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ឈ្មោះភេសជ្ជៈ (ខ្មែរ) <span class="text-danger">*</span></label>
                            <input type="text" name="name_km" id="edit_name_km" class="form-control cg-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ឈ្មោះភេសជ្ជៈ (អង់គ្លេស) <span class="text-danger">*</span></label>
                            <input type="text" name="name_en" id="edit_name_en" class="form-control cg-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">តម្លៃលក់ Price ($) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="price" id="edit_price" class="form-control cg-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ថ្លៃដើម Cost ($)</label>
                            <input type="number" step="0.01" min="0" name="cost" id="edit_cost" class="form-control cg-input">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ប្រភេទ (Category)</label>
                            <select name="category_id" id="edit_category_id" class="form-select cg-select">
                                @foreach($categoriesList as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name_km ?? '' }} ({{ $cat->name_en ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">ស្ថានភាព (Status)</label>
                            <select name="status" id="edit_status" class="form-select cg-select">
                                <option value="active">Active</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold small">ប្តូររូបភាពថ្មី (បើមិនប្តូរ ទុកទទេ)</label>
                            <input type="file" name="image" id="editProductImageInput" class="form-control cg-input" accept="image/*">
                        </div>
                        <div class="col-md-4 d-flex align-items-center gap-3 pt-md-3">
                            <img id="edit_preview_image"
                                 src="{{ $defaultImg }}"
                                 alt="Preview"
                                 width="60" height="60"
                                 class="rounded-3 border object-fit-cover">
                            <small class="text-muted">រូបភាពបច្ចុប្បន្ន</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 bg-white border-top">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn btn-cg-gold">
                        <i class="fa-solid fa-check me-1"></i> រក្សាទុកការកែប្រែ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const updateProductUrlTemplate = "{{ url('/admin/products/:id') }}";

    const newImgInput = document.getElementById('productImageInput');
    const newImgPreview = document.getElementById('newProductPreview');
    if (newImgInput && newImgPreview) {
        newImgInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                newImgPreview.src = URL.createObjectURL(file);
            }
        });
    }

    const editImgInput = document.getElementById('editProductImageInput');
    const editImgPreview = document.getElementById('edit_preview_image');
    if (editImgInput && editImgPreview) {
        editImgInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (file) {
                editImgPreview.src = URL.createObjectURL(file);
            }
        });
    }

    function openEditProductModal(button) {
        const form = document.getElementById('editProductForm');
        if (!form || !button.dataset.id) return;

        form.action = updateProductUrlTemplate.replace(':id', encodeURIComponent(button.dataset.id));

        document.getElementById('edit_name_km').value = button.dataset.nameKm || '';
        document.getElementById('edit_name_en').value = button.dataset.nameEn || '';
        document.getElementById('edit_price').value = button.dataset.price || '';
        document.getElementById('edit_cost').value = button.dataset.cost || '';
        document.getElementById('edit_status').value = button.dataset.status || 'active';
        document.getElementById('edit_category_id').value = button.dataset.categoryId || '';
        document.getElementById('edit_preview_image').src = button.dataset.image || '{{ $defaultImg }}';

        const modalEl = document.getElementById('editProductModal');
        if (modalEl && window.bootstrap) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
    }
</script>
@endsection