@extends('admin.layout')

@section('title', 'Categories')

@section('content')
    @php
        $editing = $editCategory ?? null;
        $categoriesCollection = isset($categories) ? collect($categories) : collect();
    @endphp

    @push('styles')
    <style>
        .cg-cat-banner {
            background: linear-gradient(135deg, #1B0F0A 0%, #2C1A12 58%, #4A2E20 100%);
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 16px 34px -14px rgba(27, 15, 10, 0.25);
            border-radius: 22px;
        }
        .cg-cat-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #FFFDF9 100%);
            border: 1px solid rgba(212, 175, 55, 0.32);
            border-radius: 20px;
            box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
        }
        .cg-cat-input, .cg-cat-select {
            border-radius: 12px !important;
            border: 1.5px solid #E5D7C2 !important;
            background-color: #FAF6F0 !important;
            padding: 10px 13px !important;
            font-size: 0.94rem;
            transition: all 0.2s ease;
        }
        .cg-cat-input:focus, .cg-cat-select:focus {
            background-color: #FFFFFF !important;
            border-color: #D4AF37 !important;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.18) !important;
        }
        .btn-cg-cat-gold {
            background: linear-gradient(135deg, #E8C766 0%, #D4AF37 58%, #B28D1B 100%);
            color: #1B0F0A;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 10px 22px;
            box-shadow: 0 10px 20px rgba(178, 141, 27, 0.24);
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn-cg-cat-gold:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 24px rgba(178, 141, 27, 0.34);
            filter: brightness(1.03);
            color: #1B0F0A;
        }
        .cg-cat-table-wrap {
            background: #FFFFFF;
            border: 1px solid rgba(212, 175, 55, 0.35);
            border-radius: 20px;
            box-shadow: 0 12px 28px -12px rgba(27, 15, 10, 0.11);
            overflow: hidden;
        }
        .cg-cat-table thead th {
            background-color: #20130D;
            color: #F3D36B;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 13px 14px;
            border: none;
            white-space: nowrap;
        }
        .cg-cat-table tbody td {
            padding: 12px 14px;
            border-color: #F3ECE0;
            vertical-align: middle;
        }
        .cg-cat-table tbody tr:hover {
            background-color: rgba(212, 175, 55, 0.06);
        }
        .cg-icon-badge {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(212, 175, 55, 0.14);
            border: 1px solid rgba(212, 175, 55, 0.35);
            color: #8E690E;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }
    </style>
    @endpush

    {{-- Header Banner --}}
    <div class="cg-cat-banner p-4 p-md-5 mb-4 text-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 small fw-semibold"
                     style="background: rgba(212, 175, 55, 0.16); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.35);">
                    <i class="fa-solid fa-tags"></i>
                    <span>CATEGORY MANAGEMENT</span>
                </div>
                <h3 class="fw-bold mb-1 text-white">គ្រប់គ្រងប្រភេទមុខទំនិញ (Categories)</h3>
                <p class="mb-0 small" style="color: rgba(250, 246, 240, 0.78);">
                    បង្កើត កែសម្រួល តម្រៀបលំដាប់ និងគ្រប់គ្រងស្ថានភាពប្រភេទភេសជ្ជៈក្នុងហាង
                </p>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill px-3 py-2 fs-6 fw-bold"
                      style="background: rgba(212, 175, 55, 0.18); color: #F3D36B; border: 1px solid rgba(212, 175, 55, 0.4);">
                    <i class="fa-solid fa-folder-open me-1"></i> សរុប {{ $categoriesCollection->count() }} ប្រភេទ
                </span>
                @if($editing)
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-light rounded-3 px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-xmark me-1"></i> បោះបង់ការកែប្រែ
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-check fs-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Create / Edit Category Form --}}
    <div class="cg-cat-card p-4 p-md-5 mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 pb-2 border-bottom" style="border-color: #EFE4D4 !important;">
            <h6 class="fw-bold mb-0" style="color: #2C1A12;">
                <i class="fa-solid {{ $editing ? 'fa-pen-to-square' : 'fa-circle-plus' }} text-warning me-2"></i>
                {{ $editing ? 'កែសម្រួលប្រភេទ (Edit Category)' : 'បង្កើតប្រភេទថ្មី (Create Category)' }}
            </h6>
            @if($editing)
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                    កំពុងកែប្រែ៖ {{ $editing->name_km }}
                </span>
            @endif
        </div>

        <form action="{{ $editing ? route('admin.category.update', $editing->id) : route('admin.category.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="row g-3">
            @csrf
            @if($editing)
                @method('PUT')
            @endif

            <div class="col-md-4">
                <label class="form-label fw-bold small">ឈ្មោះ Category (ខ្មែរ) <span class="text-danger">*</span></label>
                <input type="text"
                       name="name_km"
                       value="{{ old('name_km', $editing->name_km ?? '') }}"
                       class="form-control cg-cat-input"
                       placeholder="ឧ. កាហ្វេទឹកកក / ម៉ាត់ឆា"
                       required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">ឈ្មោះ Category (អង់គ្លេស) <span class="text-danger">*</span></label>
                <input type="text"
                       name="name_en"
                       value="{{ old('name_en', $editing->name_en ?? '') }}"
                       class="form-control cg-cat-input"
                       placeholder="ឧ. Iced Coffee, Matcha Series"
                       required>
            </div>
    
            <div class="col-md-4">
                <label class="form-label fw-bold small">ស្ថានភាព</label>
                @php $catStatus = strtolower(old('status', $editing->status ?? 'active')); @endphp
                <select name="status" class="form-select cg-cat-select w-100">
                    <option value="active" {{ $catStatus === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $catStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label fw-bold small">រូបភាព / Icon Class</label>
                <div class="row g-2">
                    <div class="col-sm-6">
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 12px 0 0 12px; border: 1.5px solid #E5D7C2; background:#F5EFE6; color:#79543A;">
                                <i class="fa-solid fa-icons"></i>
                            </span>
                            <input type="text"
                                   name="icon"
                                   value="{{ old('icon', $editing->icon ?? 'fa-solid fa-mug-hot') }}"
                                   class="form-control cg-cat-input"
                                   style="border-radius: 0 12px 12px 0 !important;"
                                   placeholder="fa-solid fa-mug-hot">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <input type="file" name="image" class="form-control cg-cat-input" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex align-items-end justify-content-md-end gap-2">
                <button type="submit" class="btn btn-cg-cat-gold w-100 w-md-auto">
                    <i class="fa-solid fa-check me-1"></i>
                    {{ $editing ? 'រក្សាទុកការកែប្រែ' : 'បន្ថែម Category' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Category Overview Table --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0" style="color: #2C1A12;">ទិដ្ឋភាពទូទៅនៃប្រភេទមុខទំនិញ (Category Overview)</h5>
            <small class="text-muted">ពិនិត្យចំនួនភេសជ្ជៈតាមប្រភេទ លំដាប់បង្ហាញ និងស្ថានភាព</small>
        </div>
    </div>

    <div class="cg-cat-table-wrap">
        <div class="table-responsive">
            <table class="table cg-cat-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Sort</th>
                        <th>Icon / រូបភាព</th>
                        <th>ឈ្មោះខ្មែរ</th>
                        <th>ឈ្មោះអង់គ្លេស</th>
                        <th class="text-center">ចំនួនផលិតផល</th>
                        <th class="text-center">ស្ថានភាព</th>
                        <th class="text-end">សកម្មភាព</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categoriesCollection as $c)
                        @php $isActive = strtolower($c->status ?? 'active') === 'active'; @endphp
                        <tr>
                            <td class="fw-bold text-stone-500">{{ $c->sort_order ?? 0 }}</td>
                            <td>
                                @if(!empty($c->image))
                                    <img src="{{ \Illuminate\Support\Str::startsWith($c->image, ['http://', 'https://']) ? $c->image : asset(ltrim($c->image, '/')) }}"
                                         width="40" height="40"
                                         class="rounded-3 object-fit-cover border"
                                         alt="{{ $c->name_en ?? 'Category' }}">
                                @else
                                    <span class="cg-icon-badge">
                                        <i class="{{ $c->icon ?? 'fa-solid fa-mug-hot' }}"></i>
                                    </span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">{{ $c->name_km }}</td>
                            <td class="text-secondary">{{ $c->name_en }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-1.5 fw-bold"
                                      style="background-color: #FEF3C7; color: #78350F; border: 1px solid #FDE68A;">
                                    {{ $c->products_count ?? ($c->products->count() ?? 0) }} មុខ
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-2.5 py-1.5 {{ $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }}">
                                    {{ $isActive ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-end gap-3">
                                    <a href="{{ route('admin.category.edit', $c->id) }}"
                                    class="btn btn-sm btn-warning fw-bold rounded-3 px-3 text-nowrap">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> កែប្រែ
                                    </a>
                                    <form action="{{ route('admin.category.destroy', $c->id) }}"
                                        method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('តើអ្នកពិតជាចង់លុបប្រភេទភេសជ្ជៈនេះមែនទេ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3 text-nowrap">
                                            <i class="fa-solid fa-trash me-1"></i> លុប
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-solid fa-tags fs-3 d-block mb-2 opacity-50"></i>
                                មិនទាន់មានប្រភេទភេសជ្ជៈនៅឡើយទេ
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection