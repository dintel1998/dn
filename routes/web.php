<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ClinicalCaseController;
use App\Http\Controllers\VirtualLabController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LiveSessionController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InstructorDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - DentalEduPro
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

//Routes المصادقة
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// الصفحات العامة
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/pricing', [SubscriptionController::class, 'pricing'])->name('pricing');

// المكتبة التعليمية
Route::get('/library', [CategoryController::class, 'index'])->name('library.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
Route::get('/lesson/{slug}', [LessonController::class, 'show'])->name('lessons.show');

// الفيديوهات
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/video/{id}', [VideoController::class, 'show'])->name('videos.show');

// الحالات السريرية
Route::get('/clinical-cases', [ClinicalCaseController::class, 'index'])->name('cases.index');
Route::get('/clinical-case/{id}', [ClinicalCaseController::class, 'show'])->name('cases.show');
Route::post('/clinical-case/{id}/discuss', [ClinicalCaseController::class, 'addDiscussion'])
    ->name('cases.discuss')->middleware('auth');

// معمل المحاكاة الافتراضي
Route::get('/virtual-lab', [VirtualLabController::class, 'index'])->name('lab.index');
Route::get('/simulation/{id}', [VirtualLabController::class, 'show'])->name('lab.show');
Route::post('/simulation/{id}/progress', [VirtualLabController::class, 'saveProgress'])
    ->name('lab.progress')->middleware('auth');

// الاختبارات
Route::get('/quiz/{id}', [QuizController::class, 'show'])->name('quiz.show')->middleware('auth');
Route::post('/quiz/{id}/submit', [QuizController::class, 'submit'])->name('quiz.submit')->middleware('auth');
Route::get('/quiz/{id}/results', [QuizController::class, 'results'])->name('quiz.results')->middleware('auth');

// الجلسات المباشرة
Route::get('/live-sessions', [LiveSessionController::class, 'index'])->name('sessions.index');
Route::get('/live-session/{id}', [LiveSessionController::class, 'show'])->name('sessions.show');
Route::post('/live-session/{id}/register', [LiveSessionController::class, 'register'])
    ->name('sessions.register')->middleware('auth');

// المتجر الإلكتروني
Route::get('/store', [ProductController::class, 'index'])->name('store.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/cart/add', [OrderController::class, 'addToCart'])->name('cart.add')->middleware('auth');
Route::get('/cart', [OrderController::class, 'viewCart'])->name('cart.view')->middleware('auth');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout')->middleware('auth');

// منصة التوظيف
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/job/{id}', [JobController::class, 'show'])->name('jobs.show');
Route::post('/job/{id}/apply', [JobController::class, 'apply'])->name('jobs.apply')->middleware('auth');

// المدربين
Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructor/{id}', [InstructorController::class, 'show'])->name('instructors.show');

// الشهادات
Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index')->middleware('auth');
Route::get('/certificate/{id}', [CertificateController::class, 'show'])->name('certificates.show')->middleware('auth');

// الاشتراكات والمدفوعات
Route::get('/subscribe/{id}', [SubscriptionController::class, 'show'])->name('subscriptions.show')->middleware('auth');
Route::post('/subscribe/{id}', [PaymentController::class, 'processPayment'])->name('payments.process')->middleware('auth');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payments.success')->middleware('auth');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payments.cancel')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Student Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-lessons', [StudentController::class, 'myLessons'])->name('my-lessons');
    Route::get('/my-progress', [StudentController::class, 'myProgress'])->name('my-progress');
    Route::get('/my-quizzes', [StudentController::class, 'myQuizzes'])->name('my-quizzes');
    Route::get('/my-simulations', [StudentController::class, 'mySimulations'])->name('my-simulations');
    Route::get('/my-cases', [StudentController::class, 'myCases'])->name('my-cases');
    Route::get('/my-sessions', [StudentController::class, 'mySessions'])->name('my-sessions');
    Route::get('/subscription', [StudentController::class, 'subscription'])->name('subscription');
    Route::get('/orders', [StudentController::class, 'orders'])->name('orders');
    Route::get('/applications', [StudentController::class, 'applications'])->name('applications');
    Route::get('/settings', [StudentController::class, 'settings'])->name('settings');
    Route::put('/settings', [StudentController::class, 'updateSettings'])->name('settings.update');
});

/*
|--------------------------------------------------------------------------
| Instructor Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'role:instructor'])->group(function () {
    Route::get('/dashboard', [InstructorDashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('lessons', LessonController::class);
    Route::resource('videos', VideoController::class);
    Route::resource('cases', ClinicalCaseController::class);
    Route::resource('quizzes', QuizController::class);
    Route::resource('sessions', LiveSessionController::class);
    Route::get('/analytics', [InstructorDashboardController::class, 'analytics'])->name('analytics');
    Route::get('/earnings', [InstructorDashboardController::class, 'earnings'])->name('earnings');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // إدارة المستخدمين
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::post('/users/{id}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    
    // إدارة المحتوى
    Route::resource('categories', CategoryController::class);
    Route::resource('lessons', LessonController::class);
    Route::resource('videos', VideoController::class);
    Route::resource('cases', ClinicalCaseController::class);
    Route::resource('quizzes', QuizController::class);
    Route::resource('simulations', VirtualLabController::class);
    
    // إدارة الاشتراكات
    Route::resource('subscriptions', SubscriptionController::class);
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments.index');
    
    // إدارة المتجر
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class);
    
    // إدارة التوظيف
    Route::resource('jobs', JobController::class);
    Route::post('/jobs/{id}/status', [AdminController::class, 'updateJobStatus'])->name('jobs.status');
    
    // إدارة الإعلانات
    Route::resource('advertisements', App\Http\Controllers\AdvertisementController::class);
    
    // إدارة الجلسات
    Route::get('/live-sessions', [LiveSessionController::class, 'adminIndex'])->name('sessions.admin-index');
    
    // الإعدادات
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    // التقارير
    Route::get('/reports/users', [AdminController::class, 'userReports'])->name('reports.users');
    Route::get('/reports/financial', [AdminController::class, 'financialReports'])->name('reports.financial');
    Route::get('/reports/content', [AdminController::class, 'contentReports'])->name('reports.content');
    
    // سجل النشاطات
    Route::get('/activity-log', [AdminController::class, 'activityLog'])->name('activity-log');
});

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('super-admin')->name('superadmin.')->middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'superAdminDashboard'])->name('dashboard');
    Route::resource('admins', App\Http\Controllers\AdminUserController::class);
    Route::get('/system-settings', [AdminController::class, 'systemSettings'])->name('system-settings');
    Route::get('/performance', [AdminController::class, 'performance'])->name('performance');
});
