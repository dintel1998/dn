<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DentalEduPro - منصتك المتكاملة لتعلم طب الأسنان')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="DentalEduPro" height="40">
                <span class="ms-2 fw-bold text-primary">DentalEduPro</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('library*') ? 'active' : '' }}" href="{{ url('/library') }}">المكتبة التعليمية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('cases*') ? 'active' : '' }}" href="{{ url('/cases') }}">الحالات السريرية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('virtual-lab*') ? 'active' : '' }}" href="{{ url('/virtual-lab') }}>معمل المحاكاة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('encyclopedia*') ? 'active' : '' }}" href="{{ url('/encyclopedia') }}">الموسوعة السنية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('community*') ? 'active' : '' }}" href="{{ url('/community') }}">المجتمع</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('store*') ? 'active' : '' }}" href="{{ url('/store') }}">المتجر</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('careers*') ? 'active' : '' }}" href="{{ url('/careers') }}">الوظائف</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="{{ route('register') }}">اشتراك جديد</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ auth()->user()->full_name ?? auth()->user()->username }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">لوحة التحكم</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">الملف الشخصي</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">تسجيل الخروج</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-globe"></i> EN</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">DentalEduPro</h5>
                    <p class="text-muted">منصتك المتكاملة لتعلم طب الأسنان. نوفر محتوى تعليمي عالي الجودة لطلاب طب الأسنان والممارسين.</p>
                    <div class="social-icons mt-3">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">روابط سريعة</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/') }}" class="text-muted text-decoration-none">الرئيسية</a></li>
                        <li><a href="{{ url('/about') }}" class="text-muted text-decoration-none">من نحن</a></li>
                        <li><a href="{{ url('/pricing') }}" class="text-muted text-decoration-none">الأسعار</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-muted text-decoration-none">اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">المحتوى</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/library') }}" class="text-muted text-decoration-none">المكتبة</a></li>
                        <li><a href="{{ url('/cases') }}" class="text-muted text-decoration-none">الحالات السريرية</a></li>
                        <li><a href="{{ url('/virtual-lab') }}" class="text-muted text-decoration-none">معمل المحاكاة</a></li>
                        <li><a href="{{ url('/quizzes') }}" class="text-muted text-decoration-none">الاختبارات</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">الدعم</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/faq') }}" class="text-muted text-decoration-none">الأسئلة الشائعة</a></li>
                        <li><a href="{{ url('/help') }}" class="text-muted text-decoration-none">مركز المساعدة</a></li>
                        <li><a href="{{ url('/terms') }}" class="text-muted text-decoration-none">الشروط والأحكام</a></li>
                        <li><a href="{{ url('/privacy') }}" class="text-muted text-decoration-none">الخصوصية</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">تواصل معنا</h6>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fas fa-envelope me-2"></i> info@dentaledupro.com</li>
                        <li><i class="fas fa-phone me-2"></i> +966 XX XXX XXXX</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> الرياض، السعودية</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-secondary">
            <div class="text-center text-muted">
                <p>&copy; {{ date('Y') }} DentalEduPro. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery (Optional) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
