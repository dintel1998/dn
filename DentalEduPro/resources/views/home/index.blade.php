@extends('layouts.app')

@section('title', 'DentalEduPro - الصفحة الرئيسية')

@section('content')
<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">منصتك المتكاملة لتعلم طب الأسنان</h1>
                <p class="lead mb-4">اكتشف محتوى تعليمي عالي الجودة يشمل دروساً نظرية، فيديوهات تعليمية، حالات سريرية، ومحاكاة افتراضية لتطوير مهاراتك في طب الأسنان.</p>
                <div class="d-flex gap-3">
                    <a href="{{ url('/library') }}" class="btn btn-light btn-lg px-4">ابدأ التعلم مجاناً</a>
                    <a href="{{ url('/pricing') }}" class="btn btn-outline-light btn-lg px-4">شاهد خطط الاشتراك</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <img src="{{ asset('images/hero-dental.png') }}" alt="Dental Education" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-card p-4">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">+10,000</h3>
                    <p class="text-muted">طالب مسجل</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-card p-4">
                    <i class="fas fa-book-open fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">+500</h3>
                    <p class="text-muted">درس متاح</p>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-md-0">
                <div class="stat-card p-4">
                    <i class="fas fa-video fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">+1,000</h3>
                    <p class="text-muted">فيديو تعليمي</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4">
                    <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">+50</h3>
                    <p class="text-muted">مدرب معتمد</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Learning Paths Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">المستويات التعليمية</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="level-icon bg-success bg-opacity-10 rounded-circle p-4 mb-3 d-inline-block">
                            <i class="fas fa-seedling fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title fw-bold">مبتدئ</h4>
                        <p class="card-text text-muted">للطلاب في السنوات الأولى. أساسيات تشريح الأسنان والمصطلحات الطبية.</p>
                        <a href="{{ url('/library?level=beginner') }}" class="btn btn-outline-success">استكشف المحتوى</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="level-icon bg-warning bg-opacity-10 rounded-circle p-4 mb-3 d-inline-block">
                            <i class="fas fa-layer-group fa-3x text-warning"></i>
                        </div>
                        <h4 class="card-title fw-bold">متوسط</h4>
                        <p class="card-text text-muted">للطلاب المتقدمين. تقنيات العلاج والإجراءات السريرية الأساسية.</p>
                        <a href="{{ url('/library?level=intermediate') }}" class="btn btn-outline-warning">استكشف المحتوى</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow">
                    <div class="card-body text-center p-4">
                        <div class="level-icon bg-danger bg-opacity-10 rounded-circle p-4 mb-3 d-inline-block">
                            <i class="fas fa-graduation-cap fa-3x text-danger"></i>
                        </div>
                        <h4 class="card-title fw-bold">متقدم</h4>
                        <p class="card-text text-muted">للممارسين. إجراءات متقدمة وحالات سريرية معقدة.</p>
                        <a href="{{ url('/library?level=advanced') }}" class="btn btn-outline-danger">استكشف المحتوى</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Lessons Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">أحدث الدروس</h2>
            <a href="{{ url('/library') }}" class="btn btn-primary">عرض الكل</a>
        </div>
        <div class="row">
            @foreach($latestLessons ?? [] as $lesson)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="{{ asset('storage/' . $lesson->thumbnail) }}" class="card-img-top" alt="{{ $lesson->title }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $lesson->category->name ?? 'عام' }}</span>
                        <h5 class="card-title fw-bold">{{ $lesson->title }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($lesson->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i> {{ $lesson->duration }} دقيقة
                            </small>
                            <span class="badge bg-{{ $lesson->required_level === 'beginner' ? 'success' : ($lesson->required_level === 'intermediate' ? 'warning' : 'danger') }}">
                                {{ $lesson->required_level === 'beginner' ? 'مبتدئ' : ($lesson->required_level === 'intermediate' ? 'متوسط' : 'متقدم') }}
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <a href="{{ url('/lessons/' . $lesson->slug) }}" class="btn btn-outline-primary w-100">مشاهدة الدرس</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Subscription Plans Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">باقات الاشتراك</h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">مجاني</h4>
                        <h2 class="display-6 fw-bold text-primary mb-4">$0<span class="fs-6 text-muted">/شهرياً</span></h2>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> وصول محدود للدروس</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> فيديوهات أساسية</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i> بدون محاكاة افتراضية</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i> بدون شهادات</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary w-100">ابدأ الآن</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm border-primary">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <span class="fw-bold">الأكثر شعبية</span>
                    </div>
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">أساسي</h4>
                        <h2 class="display-6 fw-bold text-primary mb-4">$29<span class="fs-6 text-muted">/شهرياً</span></h2>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> وصول لجميع الدروس</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> فيديوهات غير محدودة</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> 10 محاكيات شهرياً</li>
                            <li class="mb-2"><i class="fas fa-times text-danger me-2"></i> بدون شهادات</li>
                        </ul>
                        <a href="{{ url('/pricing') }}" class="btn btn-primary w-100">اشترك الآن</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">احترافي</h4>
                        <h2 class="display-6 fw-bold text-primary mb-4">$59<span class="fs-6 text-muted">/شهرياً</span></h2>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> كل ميزات الأساسي</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> محاكيات غير محدودة</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> شهادات إتمام</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> 4 جلسات مباشرة شهرياً</li>
                        </ul>
                        <a href="{{ url('/pricing') }}" class="btn btn-outline-primary w-100">اشترك الآن</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">مؤسسي</h4>
                        <h2 class="display-6 fw-bold text-primary mb-4">$199<span class="fs-6 text-muted">/شهرياً</span></h2>
                        <ul class="list-unstyled text-start mb-4">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> كل ميزات الاحترافي</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> حتى 50 مستخدم</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> تقارير مفصلة</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i> دعم فني مخصص</li>
                        </ul>
                        <a href="{{ url('/contact') }}" class="btn btn-outline-primary w-100">تواصل معنا</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">آراء الطلاب</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text text-muted">"منصة رائعة ساعدتني كثيراً في فهم أساسيات طب الأسنان. المحتوى منظم والفيديوهات واضحة جداً."</p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="{{ asset('images/student1.jpg') }}" class="rounded-circle me-3" width="50" height="50" alt="Student">
                            <div>
                                <h6 class="fw-bold mb-0">أحمد محمد</h6>
                                <small class="text-muted">طالب سنة ثالثة</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text text-muted">"معمل المحاكاة الافتراضي أداة ممتازة للتدريب قبل الممارسة على المرضى الحقيقيين. أنصح بها بشدة!"</p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="{{ asset('images/student2.jpg') }}" class="rounded-circle me-3" width="50" height="50" alt="Student">
                            <div>
                                <h6 class="fw-bold mb-0">سارة أحمد</h6>
                                <small class="text-muted">طبيبة أسنان</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="card-text text-muted">"الحالات السريرية التفاعلية ساعدتني في تطوير مهاراتي التشخيصية بشكل ملحوظ. شكراً DentalEduPro!"</p>
                        <div class="d-flex align-items-center mt-4">
                            <img src="{{ asset('images/student3.jpg') }}" class="rounded-circle me-3" width="50" height="50" alt="Student">
                            <div>
                                <h6 class="fw-bold mb-0">خالد العتيبي</h6>
                                <small class="text-muted">طالب سنة رابعة</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h2 class="fw-bold mb-3">اشترك في نشرتنا البريدية</h2>
                <p class="mb-4">احصل على آخر التحديثات والدروس الجديدة مباشرة في بريدك الإلكتروني</p>
                <form class="d-flex gap-2 justify-content-center">
                    <input type="email" class="form-control form-control-lg" placeholder="بريدك الإلكتروني" style="max-width: 400px;">
                    <button type="submit" class="btn btn-light btn-lg px-4">اشتراك</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
        transition: all 0.3s ease;
    }
    .hero-section {
        min-height: 500px;
    }
</style>
@endpush
