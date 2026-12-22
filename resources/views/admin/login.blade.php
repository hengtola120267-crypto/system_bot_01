<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MORNING COFFEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --espresso-dark: #1B0F0A;
            --roast-brown: #2C1A12;
            --mocha-mid: #4B2E21;
            --latte-cream: #FAF5EE;
            --card-surface: #FFFDF9;
            --border-soft: #E7DAC6;
            --gold-bright: #E8C766;
            --gold-main: #D4AF37;
            --gold-deep: #A98417;
            --text-muted-coffee: #6D5243;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 85% 15%, rgba(212, 175, 55, 0.18), transparent 42%),
                radial-gradient(circle at 15% 85%, rgba(75, 46, 33, 0.14), transparent 45%),
                var(--latte-cream);
            font-family: 'Kantumruy Pro', sans-serif;
            color: var(--roast-brown);
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .login-card {
            background: var(--card-surface);
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 24px;
            box-shadow: 0 24px 55px rgba(27, 15, 10, 0.14);
            overflow: hidden;
        }

        .login-hero {
            background: linear-gradient(145deg, var(--espresso-dark) 0%, var(--roast-brown) 55%, var(--mocha-mid) 100%);
            padding: 2rem 1.75rem 1.75rem;
            text-align: center;
            position: relative;
            border-bottom: 3px solid var(--gold-main);
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: var(--gold-bright);
            background: rgba(212, 175, 55, 0.14);
            border: 1px solid rgba(212, 175, 55, 0.35);
            margin-bottom: 0.85rem;
        }

        .logo-ring {
            width: 90px;          
            height: 90px;
            border-radius: 50%;   
            overflow: hidden;    
            margin: 0 auto 15px;  
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #F5C358; 
        }

        .logo-ring img {
            width: 100%;
            height: 100%;
            object-fit: cover;    
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.55rem;
            letter-spacing: 0.06em;
            color: var(--gold-bright);
            margin-bottom: 0.2rem;
        }

        .brand-subtitle {
            font-size: 0.85rem;
            color: rgba(250, 245, 238, 0.82);
        }

        .login-body {
            padding: 1.85rem 1.75rem 1.65rem;
        }

        .field-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--roast-brown);
            margin-bottom: 0.45rem;
        }

        .custom-input-group {
            display: flex;
            align-items: stretch;
            border: 1.5px solid var(--border-soft);
            border-radius: 14px;
            background: var(--latte-cream);
            overflow: hidden;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .custom-input-group:focus-within {
            background: #FFFFFF;
            border-color: var(--gold-main);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.18);
        }

        .input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            color: var(--text-muted-coffee);
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .custom-input {
            flex: 1;
            border: 0;
            background: transparent;
            padding: 0.78rem 0.5rem;
            font-size: 0.95rem;
            color: var(--roast-brown);
            outline: none;
        }

        .custom-input::placeholder {
            color: #A28E80;
        }

        .btn-eye {
            border: 0;
            background: transparent;
            color: var(--text-muted-coffee);
            padding: 0 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .btn-eye:hover {
            color: var(--espresso-dark);
        }

        .btn-login-gold {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
            font-size: 1rem;
            color: var(--espresso-dark);
            background: linear-gradient(135deg, var(--gold-bright) 0%, var(--gold-main) 55%, var(--gold-deep) 100%);
            box-shadow: 0 12px 24px rgba(169, 132, 23, 0.28);
            transition: transform 0.18s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-login-gold:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 28px rgba(169, 132, 23, 0.36);
            filter: brightness(1.03);
            color: var(--espresso-dark);
        }

        .btn-login-gold:active {
            transform: translateY(0);
        }

        .alert-custom {
            border-radius: 14px;
            font-size: 0.86rem;
            border: 1px solid transparent;
        }

        .footer-divider {
            margin-top: 1.5rem;
            padding-top: 1.1rem;
            border-top: 1px solid #EFE4D4;
            text-align: center;
        }

        .back-store-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-muted-coffee);
            text-decoration: none;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .back-store-link:hover {
            color: var(--espresso-dark);
            transform: translateX(-2px);
        }

        @media (max-width: 480px) {
            .login-hero {
                padding: 1.65rem 1.25rem 1.45rem;
            }
            .login-body {
                padding: 1.45rem 1.25rem 1.35rem;
            }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Header -->
            <div class="login-hero">
                <div class="brand-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>ADMINISTRATION</span>
                </div>
                <div class="logo-ring">
                    <img src="{{ asset('images/logo.png') }}" 
                            alt="Morning Coffee Logo">
                </div>
                <h1 class="brand-name">MORNING COFFEE</h1>
                <p class="brand-subtitle mb-0">ប្រព័ន្ធគ្រប់គ្រងហាងកាហ្វេ — ចូលប្រើប្រាស់ផ្ទាំងគ្រប់គ្រង</p>
            </div>

            <!-- Form Body -->
            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-custom py-2.5 px-3 d-flex align-items-center gap-2 mb-3">
                        <i class="fa-solid fa-circle-exclamation flex-shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-custom py-2.5 px-3 mb-3">
                        <div class="fw-semibold mb-1">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> សូមពិនិត្យព័ត៌មានឡើងវិញ៖
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-custom py-2.5 px-3 d-flex align-items-center gap-2 mb-3">
                        <i class="fa-solid fa-circle-check flex-shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="adminEmailInput" class="field-label">អ៊ីមែល (Email)</label>
                        <div class="custom-input-group">
                            <span class="input-icon">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email"
                                   id="adminEmailInput"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="custom-input"
                                   placeholder="admin@cgcoffee.com"
                                   autocomplete="email"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="adminPasswordInput" class="field-label">ពាក្យសម្ងាត់ (Password)</label>
                        <div class="custom-input-group">
                            <span class="input-icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="adminPasswordInput"
                                   name="password"
                                   class="custom-input"
                                   placeholder="បញ្ចូលពាក្យសម្ងាត់របស់អ្នក"
                                   autocomplete="current-password"
                                   required>
                            <button type="button"
                                    class="btn-eye"
                                    onclick="toggleAdminPassword()"
                                    aria-label="បិទ ឬបើកពាក្យសម្ងាត់">
                                <i id="togglePasswordIcon" class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login-gold">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> ចូលប្រើប្រាស់
                    </button>
                </form>

                <div class="footer-divider">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}" class="back-store-link">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>ត្រឡប់ទៅទំព័រដើមហាង</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAdminPassword() {
            const input = document.getElementById('adminPasswordInput');
            const icon = document.getElementById('togglePasswordIcon');
            if (!input || !icon) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        }
    </script>
</body>
</html>