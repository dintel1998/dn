<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DentalEduPro') - منصة تعليم طب الأسنان</title>
    
    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #00b894;
            --secondary-color: #0984e3;
            --accent-color: #fdcb6e;
            --dark-color: #2d3436;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f5f6fa;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #00a383;
            border-color: #00a383;
        }
        
        .hero-section {
            background: linear-gradient(135deg, rgba(0,184,148,0.9), rgba(9,132,227,0.9)), url('/images/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .stat-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 50px 0 20px;
            margin-top: 80px;
        }
        
        .footer a {
            color: #b2bec3;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-tooth me-2"></i>
                DentalEduPro
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('library') ? 'active' : '' }}" href="{{ route('library') }}">المكتبة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('instructors') ? 'active' : '' }}" href="{{ route('instructors') }}">المدربون</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}" href="{{ route('pricing') }}">الأسعار</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cases.index') ? 'active' : '' }}" href="{{ route('cases.index') }}">الحالات السريرية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('virtual-lab.index') ? 'active' : '' }}" href="{{ route('virtual-lab.index') }}>معمل المحاكاة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jobs.index') ? 'active' : '' }}" href="{{ route('jobs.index') }}">الوظائف</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">اتصل بنا</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Search -->
                    <form action="{{ route('search') }}" method="GET" class="d-none d-md-flex">
                        <input type="text" name="q" class="form-control form-control-sm" placeholder="بحث..." value="{{ request('q') }}">
                        <button type="submit" class="btn btn-light btn-sm ms-1">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    
                    @auth
                        <!-- Notifications -->
                        <a href="{{ route('notifications.index') }}" class="text-white position-relative">
                            <i class="fas fa-bell fa-lg"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ auth()->user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </a>
                        
                        <!-- User Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <img src="{{ auth()->user()->profile_image ? asset('storage/' . auth()->user()->profile_image) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->full_name) }}" 
                                     class="rounded-circle me-1" width="30" height="30" alt="">
                                {{ auth()->user()->full_name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->user_type === 'student')
                                    <li><a class="dropdown-item" href="{{ route('student.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم</a></li>
                                @elseif(auth()->user()->user_type === 'instructor')
                                    <li><a class="dropdown-item" href="{{ route('instructor.dashboard') }}"><i class="fas fa-chalkboard-teacher me-2"></i>لوحة التحكم</a></li>
                                @elseif(in_array(auth()->user()->user_type, ['admin', 'super_admin']))
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-user-shield me-2"></i>لوحة التحكم</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i>الملف الشخصي</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">تسجيل الدخول</a>
                        <a href="{{ route('register') }}" class="btn btn-light">اشتراك جديد</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-tooth me-2"></i>DentalEduPro</h5>
                    <p class="text-muted">منصتك المتكاملة لتعلم طب الأسنان بأحدث التقنيات والأساليب التعليمية.</p>
                    <div class="social-links mt-3">
                        <a href="#" class="me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-youtube fa-2x"></i></a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6>روابط سريعة</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li><a href="{{ route('library') }}">المكتبة</a></li>
                        <li><a href="{{ route('pricing') }}">الأسعار</a></li>
                        <li><a href="{{ route('instructors') }}">المدربون</a></li>
                    </ul>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6>الدعم</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('faq') }}">الأسئلة الشائعة</a></li>
                        <li><a href="{{ route('contact') }}">اتصل بنا</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                        <li><a href="#">شروط الاستخدام</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h6>النشرة البريدية</h6>
                    <p class="text-muted">اشترك في نشرتنا البريدية للحصول على آخر التحديثات.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="بريدك الإلكتروني">
                            <button class="btn btn-primary" type="submit">اشتراك</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            
            <div class="row">
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">&copy; {{ date('Y') }} DentalEduPro. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">تم التطوير بواسطة <strong>فريق DentalEduPro</strong></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (Optional) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JS -->
    @stack('scripts')
</body>
</html>
