<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MORNING COFFEE | Premium Coffee Shop</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Icons and Fonts -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap"
          rel="stylesheet">
    <!-- Tailwind Theme -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            950: '#20130D',
                            900: '#2C1A12',
                            800: '#4E342E',
                            700: '#684735',
                            100: '#F3E8D9',
                            50: '#FAF6F0'
                        },
                        gold: {
                            400: '#E7C766',
                            500: '#D4AF37',
                            600: '#B8941F'
                        }
                    },
                    fontFamily: {
                        khmer: ['Kantumruy Pro', 'sans-serif'],
                        display: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-coffee-50 text-coffee-900 font-khmer antialiased">
    <header class="sticky top-0 z-40 bg-coffee-950 text-white shadow-xl">
        <div class="h-1 bg-gradient-to-r from-coffee-800 via-gold-500 to-coffee-800"></div>
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 no-underline">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" 
                            alt="Morning Coffee Logo" 
                            class="h-12 w-12 rounded-full object-cover">
                        <div>
                            <span class="block font-display text-2xl font-bold tracking-wider text-gold-400 sm:text-3xl">
                                MORNING COFFEE
                            </span>
                            <span class="block text-[10px] tracking-[0.25em] text-stone-300">
                                PREMIUM COFFEE & TEA
                            </span>
                        </div>
                    </div>
                </a>
                <!-- Search -->
                <form action="{{ route('home') }}"
                    method="GET"
                    class="order-3 flex w-full overflow-hidden rounded-full border border-white/20 bg-white/10 p-1 transition focus-within:border-gold-400 focus-within:bg-white/15 sm:order-none sm:max-w-sm lg:max-w-md">
                    <input type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="ស្វែងរកភេសជ្ជៈដែលអ្នកចូលចិត្ត..."
                        class="min-w-0 flex-1 bg-transparent px-4 py-2 text-sm text-white outline-none placeholder:text-stone-300">
                    <button type="submit"
                        aria-label="Search"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold-500 text-coffee-950 transition hover:bg-gold-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
                <!-- Admin + Cart -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('admin.login') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-gold-500/70 px-3 py-2 text-sm font-semibold text-gold-400 transition hover:bg-gold-500 hover:text-coffee-950 sm:px-4">
                        <i class="fa-solid fa-user-shield"></i>
                        <span class="hidden sm:inline">Admin</span>
                    </a>
                    <button type="button"
                            onclick="openCart()"
                            class="relative inline-flex items-center gap-2 rounded-full bg-gold-500 px-4 py-3 text-sm font-bold text-coffee-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-gold-400">

                        <i class="fa-solid fa-basket-shopping"></i>
                        <span class="hidden sm:inline">កន្ត្រក</span>

                        <span id="cart-badge"
                              class="absolute -right-2 -top-2 flex h-6 min-w-6 items-center justify-center rounded-full border-2 border-coffee-950 bg-red-600 px-1 text-xs font-bold text-white">
                            0
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </header>
    <section class="relative isolate overflow-hidden bg-coffee-950 text-white">
        <div class="absolute inset-0 -z-20">
            <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&w=1800&q=85"
                alt="Fresh coffee"
                class="h-full w-full object-cover">
        </div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-coffee-950/95 via-coffee-950/80 to-coffee-950/40"></div>
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8 lg:py-36">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-gold-400/50 bg-white/10 px-4 py-2 text-xs font-bold tracking-widest text-gold-400 backdrop-blur-sm sm:text-sm">
                    <i class="fa-solid fa-star"></i>
                    PREMIUM ROASTED & FRESH TEA
                </span>

                <h1 class="mt-6 text-4xl font-bold leading-tight sm:text-5xl lg:text-7xl">
                    ស្វាគមន៍មកកាន់
                    <span class="mt-2 block font-display text-gold-400">
                        MORNING COFFEE
                    </span>
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-8 text-stone-200 sm:text-lg">
                    រសជាតិកាហ្វេឈ្ងុយឆ្ងាញ់ និងតែស្រស់ៗ
                    ឆុងថ្មីៗរៀងរាល់ថ្ងៃ ជាមួយគ្រឿងផ្សំដែលមានគុណភាព
                    និងសេវាកម្មដឹកជញ្ជូនដល់ទីកន្លែង។
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#menu-section"
                       class="inline-flex items-center gap-3 rounded-full bg-gold-500 px-7 py-4 font-bold text-coffee-950 shadow-xl transition hover:-translate-y-1 hover:bg-gold-400">
                        កម្ម៉ង់ឥឡូវនេះ
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                    <a href="#about-section"
                       class="inline-flex items-center gap-2 rounded-full border border-white/40 px-7 py-4 font-semibold text-white transition hover:bg-white/10">
                        <i class="fa-solid fa-circle-info"></i>
                        អំពីហាងរបស់យើង
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap gap-6 text-sm text-stone-200">
                    <span><i class="fa-solid fa-mug-hot mr-2 text-gold-400"></i>ឆុងថ្មីៗរៀងរាល់ថ្ងៃ</span>
                    <span><i class="fa-solid fa-truck-fast mr-2 text-gold-400"></i>សេវាដឹកជញ្ជូន</span>
                </div>

            </div>
        </div>
    </section>

    <section class="border-b border-coffee-100 bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-6 px-4 py-7 sm:grid-cols-3 sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-coffee-100 text-xl text-coffee-800">
                    <i class="fa-solid fa-seedling"></i>
                </span>
                <div>
                    <h3 class="font-bold">គ្រឿងផ្សំមានគុណភាព</h3>
                    <p class="mt-1 text-sm text-stone-500">ជ្រើសរើសគ្រឿងផ្សំយ៉ាងយកចិត្តទុកដាក់</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-coffee-100 text-xl text-coffee-800">
                    <i class="fa-solid fa-mug-hot"></i>
                </span>
                <div>
                    <h3 class="font-bold">រសជាតិឆ្ងាញ់</h3>
                    <p class="mt-1 text-sm text-stone-500">ភេសជ្ជៈស្រស់សម្រាប់រាល់ថ្ងៃ</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-coffee-100 text-xl text-coffee-800">
                    <i class="fa-solid fa-truck-fast"></i>
                </span>
                <div>
                    <h3 class="font-bold">ងាយស្រួលកម្ម៉ង់</h3>
                    <p class="mt-1 text-sm text-stone-500">ជ្រើសរើសភេសជ្ជៈតាមអនឡាញ</p>
                </div>
            </div>

        </div>
    </section>

    <!-- product menu -->
    <main id="menu-section" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">

        <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-bold uppercase tracking-[0.2em] text-gold-600">
                    Our Selection
                </span>

                <h2 class="mt-2 text-3xl font-bold sm:text-4xl">
                    ម៉ឺនុយភេសជ្ជៈ
                    <span class="text-gold-600">ពិសេស</span>
                </h2>

                <p class="mt-3 text-sm text-stone-500 sm:text-base">
                    ជ្រើសរើសរសជាតិដែលអ្នកចូលចិត្ត ហើយដាក់ចូលកន្ត្រក។
                </p>
            </div>
        
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-coffee-800 shadow-sm ring-1 ring-coffee-100">
                <i class="fa-solid fa-mug-saucer text-gold-600"></i>
                ភេសជ្ជៈមានជម្រើសច្រើន
            </span>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse($products as $product)

                <article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-coffee-100 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:border-gold-500/60 hover:shadow-xl">

                    <!-- Product Image -->
                    <div class="relative h-56 overflow-hidden bg-coffee-100">
                        <img src="{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80' }}"
                             alt="{{ $product->name_en }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80';"
                             class="h-full w-full object-cover transition duration-500 group-hover:scale-110">

                        <span class="absolute left-3 top-3 rounded-full bg-coffee-950/90 px-3 py-1.5 text-xs font-semibold text-gold-400 backdrop-blur">
                            <i class="fa-solid fa-star mr-1"></i> Morning Coffee
                        </span>
                    </div>

                    <!-- Product Details -->
                    <div class="flex flex-1 flex-col p-5">

                        <h3 class="text-lg font-bold text-coffee-950">
                            {{ $product->name_km }}
                        </h3>

                        <p class="mt-1 text-sm text-stone-500">
                            {{ $product->name_en }}
                        </p>

                        <div class="mt-4 flex items-center justify-between gap-3">
                            <div>
                                <span class="text-xs text-stone-400">តម្លៃ</span>
                                <p class="text-2xl font-bold text-gold-600">
                                    ${{ number_format($product->price, 2) }}
                                </p>
                            </div>

                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-coffee-50 text-coffee-700 transition group-hover:bg-gold-500 group-hover:text-coffee-950">
                                <i class="fa-solid fa-mug-hot"></i>
                            </span>
                        </div>

                        <button type="button"
                                onclick="handleAddToCart(this)"
                                data-id="{{ $product->id }}"
                                data-name-km="{{ $product->name_km }}"
                                data-name-en="{{ $product->name_en }}"
                                data-price="{{ $product->price }}"
                                data-image="{{ $product->image ? asset($product->image) : 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80' }}"
                                class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full bg-coffee-900 px-4 py-3 font-bold text-white shadow-md transition hover:bg-gold-500 hover:text-coffee-950 focus:outline-none focus:ring-4 focus:ring-gold-500/30">

                            <i class="fa-solid fa-cart-plus"></i>
                            ដាក់ចូលកន្ត្រក
                        </button>

                    </div>
                </article>

            @empty

                <div class="col-span-full rounded-3xl border border-dashed border-coffee-100 bg-white px-6 py-16 text-center">
                    <i class="fa-solid fa-mug-hot text-5xl text-gold-500"></i>
                    <h3 class="mt-5 text-xl font-bold">មិនទាន់មានផលិតផលទេ</h3>
                    <p class="mt-2 text-stone-500">
                        សូមបន្ថែមផលិតផលពីប្រព័ន្ធ Admin ជាមុនសិន។
                    </p>
                </div>

            @endforelse

        </div>
    </main>

    <footer id="about-section" class="bg-coffee-950 text-stone-300">

        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 lg:px-8">

            <div>
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-3 no-underline">
                   <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" 
                            alt="Morning Coffee Logo" 
                            class="h-12 w-12 rounded-full object-cover">
                        
                        <div>
                            <span class="block font-display text-2xl font-bold tracking-wider text-gold-400 sm:text-3xl">
                                MORNING COFFEE
                            </span>
                            <span class="block text-[10px] tracking-[0.25em] text-stone-300">
                                PREMIUM COFFEE & TEA
                            </span>
                        </div>
                    </div>
                </a>

                <h3 class="mt-6 text-xl font-bold text-white">
                    អំពីហាង MORNING COFFEE
                </h3>

                <p class="mt-3 max-w-xl text-sm leading-8 text-stone-400">
                    MORNING COFFEE ជាហាងភេសជ្ជៈដែលផ្តោតលើរសជាតិ
                    និងគុណភាព ដើម្បីផ្តល់ជូនអតិថិជននូវកាហ្វេ
                    និងតែដែលឆ្ងាញ់ ស្រស់ស្រាយ និងងាយស្រួលក្នុងការកម្ម៉ង់រៀងរាល់ថ្ងៃ។
                </p>
            </div>

            <div class="md:pl-10">
                <h3 class="text-xl font-bold text-gold-400">
                    ទំនាក់ទំនង និងម៉ោងបើក
                </h3>

                <ul class="mt-5 space-y-4 text-sm text-stone-300">
                    <li class="flex items-start gap-3">
                        <i class="fa-regular fa-clock mt-1 text-gold-400"></i>
                        <span>រៀងរាល់ថ្ងៃ៖ 6:30 ព្រឹក – 9:00 យប់</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-phone mt-1 text-gold-400"></i>
                        <span>012 345 678 / 096 123 4567</span>
                    </li>

                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-gold-400"></i>
                        <span>រាជធានីភ្នំពេញ ប្រទេសកម្ពុជា</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-center text-xs text-stone-500 sm:flex-row sm:px-6 lg:px-8">
                <p>© {{ date('Y') }} MORNING COFFEE.</p>
                <p>Made with <i class="fa-solid fa-heart text-red-500"></i> for coffee lovers</p>
            </div>
        </div>

    </footer>

     <!-- cart drawer -->
    <div id="cart-overlay"
         onclick="closeCart()"
         class="fixed inset-0 z-50 hidden bg-coffee-950/60 opacity-0 backdrop-blur-sm transition-opacity duration-300">
    </div>

    <aside id="cartDrawer"
           aria-label="Shopping cart"
           aria-hidden="true"
           class="fixed inset-y-0 right-0 z-[60] flex w-full max-w-md translate-x-full flex-col bg-coffee-50 shadow-2xl transition-transform duration-300">

        <div class="flex items-center justify-between bg-coffee-950 px-5 py-5 text-white">
            <div>
                <h2 class="text-xl font-bold text-gold-400">
                    <i class="fa-solid fa-basket-shopping mr-2"></i>
                    កន្ត្រកទំនិញរបស់អ្នក
                </h2>
                <p class="mt-1 text-xs text-stone-400">ពិនិត្យមើលការកម្ម៉ង់របស់អ្នក</p>
            </div>

            <button type="button"
                    onclick="closeCart()"
                    aria-label="Close cart"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div id="cart-items-container"
             class="flex-1 overflow-y-auto p-4">
        </div>

        <div class="border-t border-coffee-100 bg-white p-5 shadow-[0_-5px_20px_rgba(44,26,18,0.05)]">

            <div class="flex justify-between text-sm">
                <span class="text-stone-500">ចំនួនកែវសរុប</span>
                <strong id="cart-total-cups" class="text-coffee-900">0 កែវ</strong>
            </div>

            <div class="mt-3 flex items-center justify-between">
                <span class="font-bold">តម្លៃសរុប</span>
                <span id="cart-total-price" class="text-2xl font-bold text-red-600">$0.00</span>
            </div>

            <button type="button"
                    onclick="openCheckoutModal()"
                    id="btn-confirm-cart"
                    disabled
                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full bg-gold-500 px-5 py-4 font-bold text-coffee-950 transition hover:bg-gold-400 disabled:cursor-not-allowed disabled:opacity-40">
                <i class="fa-solid fa-circle-check"></i>
                បញ្ជាក់ការកម្ម៉ង់
            </button>

            <button type="button"
                    onclick="closeCart()"
                    class="mt-3 w-full rounded-full border border-coffee-100 py-3 text-sm font-semibold text-coffee-800 transition hover:bg-coffee-50">
                បន្តជ្រើសរើសភេសជ្ជៈ
            </button>
        </div>
    </aside>

    <!-- ================= REDESIGNED CHECKOUT MODAL ================= -->
    <div id="checkoutModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="checkout-title"
         aria-hidden="true"
         class="fixed inset-0 z-[70] hidden items-center justify-center overflow-y-auto bg-coffee-950/75 p-3 backdrop-blur-sm sm:p-6">

        <div class="my-auto w-full max-w-3xl overflow-hidden rounded-3xl border border-gold-500/20 bg-coffee-50 shadow-2xl">

            <!-- Modal Header -->
            <div class="relative flex items-center justify-between bg-gradient-to-r from-coffee-950 via-coffee-900 to-coffee-800 px-5 py-5 text-white sm:px-8">
                <div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-500/15 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-gold-400 ring-1 ring-gold-400/30">
                        <i class="fa-solid fa-sparkles"></i> MORNING COFFEE Express
                    </span>
                    <h2 id="checkout-title" class="mt-2 text-xl font-bold sm:text-2xl">
                        បំពេញព័ត៌មានកម្ម៉ង់ភេសជ្ជៈ
                    </h2>
                </div>

                <button type="button"
                        onclick="closeCheckoutModal()"
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-stone-200 transition hover:rotate-90 hover:bg-gold-500 hover:text-coffee-950"
                        aria-label="Close checkout">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="max-h-[78vh] overflow-y-auto p-4 sm:p-7">

                <form id="orderForm" class="space-y-5">

                    <!-- Section 1: Customer Info -->
                    <div class="rounded-2xl border border-coffee-100 bg-white p-4 shadow-sm sm:p-6">
                        <div class="mb-4 flex items-center gap-2.5 border-b border-coffee-100 pb-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gold-500/20 text-sm font-bold text-gold-600">
                                1
                            </span>
                            <h3 class="font-bold text-coffee-950">ព័ត៌មានអ្នកទទួល</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- Customer Name -->
                            <div>
                                <label for="customer_name" class="mb-1.5 block text-sm font-semibold text-coffee-900">
                                    ឈ្មោះអតិថិជន <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fa-regular fa-user pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"></i>
                                    <input type="text"
                                           id="customer_name"
                                           required
                                           maxlength="150"
                                           autocomplete="name"
                                           placeholder="ឈ្មោះរបស់អ្នក"
                                           class="w-full rounded-xl border border-coffee-100 bg-coffee-50/50 py-3 pl-11 pr-4 text-sm text-coffee-950 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="mb-1.5 block text-sm font-semibold text-coffee-900">
                                    លេខទូរស័ព្ទ <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fa-solid fa-phone pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"></i>
                                    <input type="tel"
                                           id="phone"
                                           required
                                           maxlength="30"
                                           autocomplete="tel"
                                           placeholder="012 345 678"
                                           class="w-full rounded-xl border border-coffee-100 bg-coffee-50/50 py-3 pl-11 pr-4 text-sm text-coffee-950 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Delivery Location -->
                    <div class="rounded-2xl border border-coffee-100 bg-white p-4 shadow-sm sm:p-6">
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-coffee-100 pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gold-500/20 text-sm font-bold text-gold-600">
                                    2
                                </span>
                                <label for="location_address" class="font-bold text-coffee-950">
                                    ទីតាំងដឹកជញ្ជូន <span class="text-red-500">*</span>
                                </label>
                            </div>

                            <button type="button"
                                    id="btn-current-location"
                                    onclick="useCurrentGoogleMapLocation()"
                                    class="inline-flex items-center gap-2 rounded-full bg-coffee-900 px-3.5 py-2 text-xs font-bold text-gold-400 shadow-sm transition hover:bg-gold-500 hover:text-coffee-950">
                                <i class="fa-solid fa-location-crosshairs"></i>
                                <span>អាស័យដ្ឋានបច្ចុប្បន្ននៅ Google Map</span>
                            </button>
                        </div>

                        <div class="overflow-hidden rounded-2xl border border-coffee-100 bg-coffee-50">
                            <iframe
                                id="delivery-google-map"
                                title="Google Map Phnom Penh"
                                width="100%"
                                height="190"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://maps.google.com/maps?q=Phnom%20Penh%2C%20Cambodia&z=13&output=embed"
                                class="block w-full border-0">
                            </iframe>
                        </div>

                        <div class="relative mt-3">
                            <i class="fa-solid fa-location-dot pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-red-500"></i>
                            <input type="text"
                                   id="location_address"
                                   required
                                   maxlength="1000"
                                   placeholder="បញ្ចូលផ្លូវ ផ្ទះលេខ សង្កាត់/ខណ្ឌ ឬចុចប៊ូតុងយកទីតាំងបច្ចុប្បន្ន..."
                                   class="w-full rounded-xl border border-coffee-100 bg-coffee-50/50 py-3 pl-11 pr-4 text-sm text-coffee-950 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                        </div>
                    </div>

                    <!-- Section 3: Payment Method & Summary -->
                    <div class="rounded-2xl border border-coffee-100 bg-white p-4 shadow-sm sm:p-6">
                        <div class="mb-4 flex items-center gap-2.5 border-b border-coffee-100 pb-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-gold-500/20 text-sm font-bold text-gold-600">
                                3
                            </span>
                            <h3 class="font-bold text-coffee-950">
                                វិធីទូទាត់ និងសង្ខេបតម្លៃ <span class="text-red-500">*</span>
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            <label class="group relative flex cursor-pointer items-center gap-3.5 rounded-2xl border-2 border-coffee-100 bg-coffee-50/40 p-4 transition hover:border-gold-500/60 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-500/10 has-[:checked]:shadow-sm">
                                <input type="radio"
                                       name="payment_method"
                                       id="pay_qr"
                                       value="ទូទាត់តាម QR (KHQR)"
                                       checked
                                       onchange="toggleQR(true)"
                                       class="h-4 w-4 accent-yellow-600">

                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-600">
                                    <i class="fa-solid fa-qrcode"></i>
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span class="block font-bold text-coffee-950">ទូទាត់តាម QR</span>
                                    <span class="mt-0.5 block text-xs text-stone-500">ស្កេន KHQR ងាយស្រួលរហ័ស</span>
                                </span>
                            </label>

                            <label class="group relative flex cursor-pointer items-center gap-3.5 rounded-2xl border-2 border-coffee-100 bg-coffee-50/40 p-4 transition hover:border-gold-500/60 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-500/10 has-[:checked]:shadow-sm">
                                <input type="radio"
                                       name="payment_method"
                                       id="pay_cod"
                                       value="អ៊ីវ៉ាន់ដល់ដៃទើបទូទាត់"
                                       onchange="toggleQR(false)"
                                       class="h-4 w-4 accent-yellow-600">

                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-600">
                                    <i class="fa-solid fa-hand-holding-dollar"></i>
                                </span>

                                <span class="min-w-0 flex-1">
                                    <span class="block font-bold text-coffee-950">ទូទាត់ពេលទទួល</span>
                                    <span class="mt-0.5 block text-xs text-stone-500">បង់ប្រាក់សុទ្ធពេលដឹកដល់</span>
                                </span>
                            </label>
                        </div>

                        <!-- Demo QR Card -->
                        <div id="qr-preview"
                             class="mt-4 rounded-2xl border border-dashed border-gold-500 bg-gradient-to-b from-gold-500/10 to-white p-5 text-center">

                            <span class="inline-flex items-center gap-1.5 rounded-full bg-coffee-950 px-3 py-1 text-xs font-semibold text-gold-400">
                                <i class="fa-solid fa-shield-halved"></i> KHQR Instant Scan
                            </span>

                            <p class="mt-2.5 text-base font-bold text-coffee-950">QR Payment — MORNING COFFEE</p>

                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=CG_COFFEE_DEMO_PAYMENT"
                                 alt="Demo payment QR"
                                 class="mx-auto mt-3 h-40 w-40 rounded-2xl border border-gold-500/40 bg-white p-2.5 shadow-sm">

                            <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-stone-500">
                                QR នេះសម្រាប់បង្ហាញជា Demo ប៉ុណ្ណោះ។
                                សូមប្តូរទៅជា KHQR ពិតរបស់ហាង មុនប្រើទទួលប្រាក់។
                            </p>
                        </div>

                        <!-- Order Summary Box -->
                        <div class="mt-5 rounded-2xl bg-coffee-950 p-4 text-white sm:p-5">
                            <div class="flex items-center justify-between text-sm text-stone-300">
                                <span>ចំនួនកែវសរុប</span>
                                <strong id="modal-total-cups" class="text-base font-bold text-white">0 កែវ</strong>
                            </div>

                            <div class="my-3 border-t border-white/10"></div>

                            <div class="flex items-center justify-between gap-4">
                                <span class="text-sm font-semibold text-gold-400">តម្លៃត្រូវទូទាត់សរុប</span>
                                <strong id="modal-total-price" class="text-2xl font-bold text-gold-400 sm:text-3xl">$0.00</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-1">
                        <button type="submit"
                                id="btn-submit-order"
                                class="inline-flex w-full items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-400 px-6 py-4 text-base font-bold text-coffee-950 shadow-xl transition hover:-translate-y-0.5 hover:shadow-2xl disabled:cursor-not-allowed disabled:opacity-50">
                            <i class="fa-solid fa-paper-plane"></i>
                            បញ្ជាក់ និងផ្ញើការកម្ម៉ង់
                        </button>

                        <p class="mt-3 text-center text-xs text-stone-500">
                            <i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i>
                            សូមពិនិត្យព័ត៌មានឱ្យបានត្រឹមត្រូវមុនពេលបញ្ជូនការកម្ម៉ង់។
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Notification -->
    <div id="toast-message"
         role="status"
         aria-live="polite"
         class="pointer-events-none fixed right-4 top-24 z-[100] hidden max-w-sm rounded-2xl bg-coffee-950 px-5 py-4 text-sm font-semibold text-white shadow-2xl">
    </div>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        'use strict';

        const CART_KEY = 'cg_coffee_cart';

        function loadCart() {
            try {
                const saved = JSON.parse(localStorage.getItem(CART_KEY) || '[]');

                if (!Array.isArray(saved)) return [];

                return saved.filter(item =>
                    item &&
                    item.id !== undefined &&
                    Number.isFinite(Number(item.price)) &&
                    Number(item.price) >= 0 &&
                    Number.isInteger(Number(item.qty)) &&
                    Number(item.qty) > 0
                ).map(item => ({
                    ...item,
                    id: String(item.id),
                    price: Number(item.price),
                    qty: Number(item.qty),
                    name_km: String(item.name_km || ''),
                    name_en: String(item.name_en || ''),
                    image: String(item.image || '')
                }));
            } catch (error) {
                return [];
            }
        }

        let cart = loadCart();
        let toastTimer = null;
        let orderSubmitting = false;

        const money = amount => '$' + Number(amount).toFixed(2);

        function escapeHTML(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function getCartTotals() {
            return cart.reduce((result, item) => {
                result.cups += item.qty;
                result.price += item.price * item.qty;
                return result;
            }, { cups: 0, price: 0 });
        }

        function saveAndRenderCart() {
            try {
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
            } catch (error) {
                showToast('មិនអាចរក្សាទុកកន្ត្រកក្នុង Browser បានទេ។');
            }

            renderCart();
        }

        function showToast(message) {
            const toast = document.getElementById('toast-message');

            toast.textContent = message;
            toast.classList.remove('hidden');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
            }, 2200);
        }

        function handleAddToCart(button) {
            const id = String(button.dataset.id || '');
            const nameKm = button.dataset.nameKm || '';
            const nameEn = button.dataset.nameEn || '';
            const price = Number(button.dataset.price);
            const image = button.dataset.image || '';

            if (!id || !Number.isFinite(price) || price < 0) {
                showToast('ព័ត៌មានផលិតផលមិនត្រឹមត្រូវទេ។');
                return;
            }

            addToCart(id, nameKm, nameEn, price, image);
        }

        function addToCart(id, name_km, name_en, price, image) {
            const existing = cart.find(item => item.id === String(id));

            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    id: String(id),
                    name_km,
                    name_en,
                    price: Number(price),
                    image,
                    qty: 1
                });
            }

            saveAndRenderCart();
            showToast('បានបន្ថែម ' + name_km + ' ចូលកន្ត្រក!');

            const badge = document.getElementById('cart-badge');
            badge.classList.remove('scale-100');
            badge.classList.add('scale-110');

            setTimeout(() => {
                badge.classList.remove('scale-110');
            }, 150);
        }

        function updateQty(index, delta) {
            if (!cart[index]) return;

            cart[index].qty += delta;

            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }

            saveAndRenderCart();
        }

        function removeItem(index) {
            if (!cart[index]) return;

            const name = cart[index].name_km;

            cart.splice(index, 1);
            saveAndRenderCart();

            showToast('បានលុប ' + name + ' ចេញពីកន្ត្រក។');
        }

        function renderCart() {
            const container = document.getElementById('cart-items-container');
            const badge = document.getElementById('cart-badge');
            const totalCupsEl = document.getElementById('cart-total-cups');
            const totalPriceEl = document.getElementById('cart-total-price');
            const confirmBtn = document.getElementById('btn-confirm-cart');

            const totals = getCartTotals();

            badge.textContent = totals.cups;
            totalCupsEl.textContent = totals.cups + ' កែវ';
            totalPriceEl.textContent = money(totals.price);
            confirmBtn.disabled = cart.length === 0;

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="flex h-full min-h-64 flex-col items-center justify-center text-center">
                        <span class="flex h-20 w-20 items-center justify-center rounded-full bg-coffee-100 text-3xl text-coffee-700">
                            <i class="fa-solid fa-basket-shopping"></i>
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-coffee-900">
                            កន្ត្រករបស់អ្នកនៅទទេ
                        </h3>
                        <p class="mt-2 text-sm text-stone-500">
                            សូមជ្រើសរើសភេសជ្ជៈដែលអ្នកចូលចិត្ត។
                        </p>
                        <button type="button"
                                onclick="closeCart()"
                                class="mt-5 rounded-full bg-gold-500 px-5 py-3 font-bold text-coffee-950">
                            ជ្រើសរើសភេសជ្ជៈ
                        </button>
                    </div>
                `;

                return;
            }

            container.innerHTML = cart.map((item, index) => `
                <article class="mb-3 flex items-center justify-between gap-3 rounded-2xl border border-coffee-100 bg-white p-3 shadow-sm">

                    <!-- ម្ខាង៖ រូបភាព ឈ្មោះភេសជ្ជៈ និងតម្លៃ -->
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <img src="${escapeHTML(item.image)}"
                             alt="${escapeHTML(item.name_en)}"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=200';"
                             class="h-16 w-16 shrink-0 rounded-xl object-cover">

                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-bold text-coffee-950">
                                ${escapeHTML(item.name_km)}
                            </h3>

                            <p class="truncate text-xs text-stone-500">
                                ${escapeHTML(item.name_en)}
                            </p>

                            <p class="mt-1 font-bold text-red-600">
                                ${money(item.price * item.qty)}
                            </p>
                        </div>
                    </div>

                    <!-- ម្ខាងទៀត៖ ប៊ូតុងបូកដកនៅខាងលើ ខ្សែរឡាញវែងមកដល់រូបភាព និងប៊ូតុងលុបនៅខាងក្រោម -->
                    <div class="relative flex shrink-0 flex-col items-end gap-2">
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    onclick="updateQty(${index}, -1)"
                                    aria-label="Decrease quantity"
                                    class="flex h-7 w-7 items-center justify-center rounded-full border border-coffee-100 text-coffee-900 transition hover:bg-gold-500">
                                <i class="fa-solid fa-minus text-xs"></i>
                            </button>

                            <span class="min-w-5 text-center text-sm font-bold">
                                ${item.qty}
                            </span>

                            <button type="button"
                                    onclick="updateQty(${index}, 1)"
                                    aria-label="Increase quantity"
                                    class="flex h-7 w-7 items-center justify-center rounded-full border border-coffee-100 text-coffee-900 transition hover:bg-gold-500">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </button>
                        </div>

                        <div class="w-[calc(100%+5rem)] border-t border-coffee-100"></div>

                        <button type="button"
                                onclick="removeItem(${index})"
                                class="inline-flex items-center gap-1 rounded-full bg-red-600 px-6 py-1 text-xs font-bold text-white transition hover:bg-red-700">
                            <i class="fa-solid fa-trash"></i>
                            លុប
                        </button>
                    </div>
                </article>
            `).join('');
        }

        // current location no google maps
        async function useCurrentGoogleMapLocation() {
            const btn = document.getElementById('btn-current-location');
            const addressInput = document.getElementById('location_address');
            const mapIframe = document.getElementById('delivery-google-map');

            if (!navigator.geolocation) {
                showToast('Browser របស់អ្នកមិនគាំទ្រការស្វែងរកទីតាំងទេ។');
                return;
            }

            const originalBtnHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> <span>កំពុងស្វែងរកទីតាំង...</span>`;

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);

                    mapIframe.src = `https://maps.google.com/maps?q=${lat},${lng}&z=16&output=embed`;

                    let resolvedAddress = `ទីតាំងបច្ចុប្បន្ន (${lat}, ${lng})`;

                    try {
                        const res = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`,
                            { headers: { 'Accept-Language': 'km,en' } }
                        );
                        if (res.ok) {
                            const geoData = await res.json();
                            if (geoData && geoData.display_name) {
                                resolvedAddress = `${geoData.display_name} (${lat}, ${lng})`;
                            }
                        }
                    } catch (e) {
                        // រក្សាទុកកូអរដោនេបើ reverse geocode មិនបាន
                    }

                    addressInput.value = resolvedAddress;
                    addressInput.dispatchEvent(new Event('input', { bubbles: true }));

                    btn.disabled = false;
                    btn.innerHTML = originalBtnHTML;
                    showToast('បានយកទីតាំងបច្ចុប្បន្ននៅ Google Map រួចរាល់!');
                },
                (error) => {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHTML;

                    let msg = 'មិនអាចទាញយកទីតាំងបច្ចុប្បន្នបានទេ។';
                    if (error.code === error.PERMISSION_DENIED) {
                        msg = 'សូមអនុញ្ញាត Location Permission នៅលើ Browser។';
                    } else if (error.code === error.TIMEOUT) {
                        msg = 'ការស្វែងរកទីតាំងលើសពេលកំណត់ សូមព្យាយាមម្ដងទៀត។';
                    }
                    showToast(msg);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }

        // ================= CART DRAWER =================

        function openCart() {
            const drawer = document.getElementById('cartDrawer');
            const overlay = document.getElementById('cart-overlay');

            overlay.classList.remove('hidden');

            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
                drawer.classList.remove('translate-x-full');
            });

            drawer.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function closeCart() {
            const drawer = document.getElementById('cartDrawer');
            const overlay = document.getElementById('cart-overlay');

            drawer.classList.add('translate-x-full');
            overlay.classList.add('opacity-0');

            drawer.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');

            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        // checkout
        function openCheckoutModal() {
            if (cart.length === 0) {
                showToast('សូមដាក់ភេសជ្ជៈចូលកន្ត្រកជាមុនសិន។');
                return;
            }

            const totals = getCartTotals();

            document.getElementById('modal-total-cups').textContent =
                totals.cups + ' កែវ';

            document.getElementById('modal-total-price').textContent =
                money(totals.price);

            closeCart();

            const modal = document.getElementById('checkoutModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        }

        function closeCheckoutModal() {
            const modal = document.getElementById('checkoutModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        }

        function toggleQR(show) {
            document.getElementById('qr-preview').classList.toggle('hidden', !show);
        }

        document.getElementById('checkoutModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeCheckoutModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeCart();
                closeCheckoutModal();
            }
        });

        // submit order to laravel
        document.getElementById('orderForm').addEventListener('submit', async function(event) {
            event.preventDefault();

            if (orderSubmitting) return;

            if (cart.length === 0) {
                showToast('កន្ត្រកទំនិញរបស់អ្នកនៅទទេ។');
                closeCheckoutModal();
                return;
            }

            const submitButton = document.getElementById('btn-submit-order');
            const originalButtonHTML = submitButton.innerHTML;

            orderSubmitting = true;
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>
                កំពុងបញ្ជូនការកម្ម៉ង់...
            `;

            const totals = getCartTotals();
            const paymentInput = document.querySelector('input[name="payment_method"]:checked');

            const payload = {
                customer_name: document.getElementById('customer_name').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                location_address: document.getElementById('location_address').value.trim(),
                payment_method: paymentInput ? paymentInput.value : '',
                total_cups: totals.cups,
                total_price: totals.price,
                items: cart.map(item => ({
                    id: item.id,
                    name_km: item.name_km,
                    name_en: item.name_en,
                    price: item.price,
                    image: item.image,
                    qty: item.qty
                }))
            };

            try {
                const response = await fetch("{{ route('order.submit') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok || !data.success) {
                    let message = data.message || 'មិនអាចបញ្ជូនការកម្ម៉ង់បានទេ។';

                    if (data.errors) {
                        message = Object.values(data.errors).flat().join('\n');
                    }

                    throw new Error(message);
                }

                cart = [];
                saveAndRenderCart();

                document.getElementById('orderForm').reset();
                document.getElementById('delivery-google-map').src =
                    'https://maps.google.com/maps?q=Phnom%20Penh%2C%20Cambodia&z=13&output=embed';
                toggleQR(true);
                closeCheckoutModal();

                if (window.Swal) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'កម្ម៉ង់បានជោគជ័យ!',
                        text: 'ការកម្ម៉ង់របស់អ្នកត្រូវបានទទួលដោយប្រព័ន្ធ MORNING COFFEE។',
                        confirmButtonText: 'យល់ព្រម',
                        confirmButtonColor: '#2C1A12'
                    });
                } else {
                    alert('ការកម្ម៉ង់ទទួលបានជោគជ័យ!');
                }

            } catch (error) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'មិនអាចកម្ម៉ង់បាន',
                        text: error.message || 'សូមពិនិត្យ Internet និង Laravel Route របស់អ្នក។',
                        confirmButtonColor: '#2C1A12'
                    });
                } else {
                    alert(error.message || 'មិនអាចបញ្ជូនការកម្ម៉ង់បានទេ។');
                }

            } finally {
                orderSubmitting = false;
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonHTML;
            }
        });

        renderCart();
    </script>

</body>
</html>