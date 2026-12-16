<?php

use App\Http\Controllers\API\AvailableSlotController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\OtpAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DiscountCodeController;
use App\Http\Controllers\Operator\OrganRequestController;
use App\Http\Controllers\SalonEquipmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\SalonExpenseController;
use App\Http\Controllers\ConsultationDashboardController;
use App\Http\Controllers\ContractTemplateController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationalVideoController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\OperatorProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrganController;
use App\Http\Controllers\OrganGalleryController;
use App\Http\Controllers\OrganServiceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SalonCalendarController;
use App\Http\Controllers\ServiceCatalogController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SiteRuleController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SlotRequestController;
use App\Http\Controllers\SpecialOfferController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Controllers\Web\SiteController;
use App\Http\Controllers\Web\UserController as WebUserController;
use App\Http\Controllers\WorkHourController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// otp authentication ==================================================================================================================
Route::middleware('guest')->group(function () {
    // Step 1: Phone
    Route::get('/login', [OtpAuthController::class, 'showPhoneForm'])
        ->name('login');

    Route::post('/auth/phone', [OtpAuthController::class, 'sendOtp'])
        ->name('auth.phone.send');
    // Route::post('/auth/phone', [OtpAuthController::class, 'sendOtp'])
    //     ->name('auth.phone.send')->middleware('throttle:otp');

    // Step 2: OTP
    Route::post('/auth/verify', [OtpAuthController::class, 'verifyOtp'])
        ->name('auth.otp.verify');

    Route::post('/auth/resend', [OtpAuthController::class, 'resendOtp'])
        ->name('auth.otp.resend');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// روت‌های پس از لاگین
Route::middleware('auth')->group(function () {
    Route::get('/api/cities/by-province/{province}', [WebUserController::class, 'getCitiesByProvince']);
    // ذخیره جنسیت (برای کاربران جدید)
    Route::post('/auth/save-gender', [OtpAuthController::class, 'saveGender'])
        ->name('auth.save.gender');

    // دریافت نقش‌های کاربر
    Route::post('/auth/get-roles', [OtpAuthController::class, 'getUserRoles'])
        ->name('auth.get.roles');

    // انتخاب نقش (برای کاربرانی که چند نقش دارند)
    Route::post('/auth/select-role', [OtpAuthController::class, 'selectRole'])
        ->name('auth.select.role');

    // دریافت لیست سالن‌های آرایشگر
    Route::post('/auth/get-operator-salons', [OtpAuthController::class, 'getOperatorSalons'])
        ->name('auth.get.operator.salons');

    // انتخاب سالن (برای آرایشگران چند سالنه)
    Route::post('/auth/select-salon', [OtpAuthController::class, 'selectSalon'])
        ->name('auth.select.salon');
});

// web pages ========================================================================================================================

Route::get('/', [SiteController::class, 'home'])->name('home');

// داخل گروه پنل
Route::get('/dashboard/my-profile', [OperatorProfileController::class, 'edit'])->name('operator.profile.edit');
Route::post('/dashboard/my-profile', [OperatorProfileController::class, 'update'])->name('operator.profile.update');
Route::delete('/dashboard/my-profile/media/{id}', [OperatorProfileController::class, 'destroyMedia'])
    ->whereNumber('id')->name('operator.profile.media.destroy');

Route::get('/operator/{operator}', [OperatorProfileController::class, 'show'])
    ->whereNumber('operator')->name('operator.show');

Route::middleware('auth')->group(function () {

    Route::get('/salon/{salon}', [SiteController::class, 'salon'])->name('salon');
    Route::get('/salon/{salon}/services', [SiteController::class, 'salonServices'])->name('salon.services');
    Route::get('/service/{organService}', [SiteController::class, 'service'])->name('service');
    Route::post('/slot-requests', [SlotRequestController::class, 'store'])->middleware(['auth', 'throttle:10,1']);
    Route::get('/dashboard/slot-requests', [SlotRequestController::class, 'index'])
        ->name('slot-requests.index');

    Route::get('/category/{category}', [SiteController::class, 'category'])->name('category');

    // گرفتن لوکیشن کاربر
    Route::post('/set-location', [SiteController::class, 'set_location']);
    Route::post('/set-city', [SiteController::class, 'setCity'])->name('set.city');

    // user profile
    Route::get('/profile', [WebUserController::class, 'profile'])->name('profile');

    Route::get('/beauty-history', [WebUserController::class, 'beautyHistory'])->name('beauty-history');
    Route::get('/beauty-history/{reservation}', [WebUserController::class, 'beautyHistoryShow'])->whereNumber('reservation')->name('beauty-history.show');

    Route::post('/profile/update', [WebUserController::class, 'update'])->name('profile.update');
    // تغییر سالن فعال از داخل پروفایل (برای کاربرانی که در چند سالن عضو هستند)
    Route::post('/profile/switch-salon', [WebUserController::class, 'switchSalon'])->name('profile.switch-salon');

    // comment store
    Route::post('/comments/store', [CommentController::class, 'store'])->middleware('auth');

    // search page
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::prefix('api')->group(function () {
        Route::get('/search/categories', [SearchController::class, 'getCategories'])->name('api.search.categories');
        Route::get('/search/cities', [SearchController::class, 'getCities'])->name('api.search.cities');
        Route::post('/search/operators', [SearchController::class, 'searchOperators'])->name('api.search.operators');
        Route::post('/search/salons', [SearchController::class, 'searchSalons'])->name('api.search.salons');
        Route::post('/search/services', [SearchController::class, 'searchServices'])->name('api.search.services');
        Route::get('/salon/{id}', [SearchController::class, 'getSalonDetail'])->name('api.salon.detail');
    });

    Route::get('/consultation/{organService}', [ConsultationController::class, 'create'])->name('consultation.create');
    Route::post('/consultation/{organService}', [ConsultationController::class, 'store'])->name('consultation.store');

    // reservation ======================================================================================================================
    Route::post('/reservations/store', [ReservationController::class, 'store']);
    Route::get('/api/reservations/available-slots', [AvailableSlotController::class, 'index']);
    Route::get('/api/operators/{operator}/available-days', [AvailableSlotController::class, 'days']);
    Route::get('/api/available-days', [AvailableSlotController::class, 'days']);
    Route::get('/api/operators', [AvailableSlotController::class, 'operators']);

    // favorites =====================================================================================================================
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']);

    // cart ==========================================================================================================================
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::delete('/cart/remove/{reservation}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/pay/wallet', [CartController::class, 'payWithWallet'])->name('cart.pay.wallet');
});

Route::prefix('dashboard/gallery')->name('organ.gallery.')->group(function () {
    Route::get('/', [OrganGalleryController::class, 'index'])->name('index');
    Route::post('/', [OrganGalleryController::class, 'store'])->name('store');
    Route::delete('/{galleryId}', [OrganGalleryController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'role:admin|manager|operator'])->group(function () {

    // لیست مشتریان
    Route::get('/dashboard/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    // جزئیات مشتری و نوبت‌های او
    Route::get('/dashboard/customers/{customer}', [CustomerController::class, 'show'])
        ->whereNumber('customer')
        ->name('customers.show');

    Route::get('/dashboard/customers/{customer}/reservations/{reservation}', [CustomerController::class, 'reservationDetailsP'])->name('customers.reservations.show');
});
Route::post('/dashboard/customers/{customer}/reservations/{reservation}/images', [CustomerController::class, 'uploadReservationImages'])->whereNumber('customer')->whereNumber('reservation')->name('customers.reservations.images.upload');
Route::put('/dashboard/customers/{reservation}', [CustomerController::class, 'updateReservation'])->name('customers.reservation.update');

Route::delete('/dashboard/customers/{reservation}', [CustomerController::class, 'deleteReservation'])->name('customers.reservation.delete');

Route::get('/dashboard/consultations', [ConsultationDashboardController::class, 'index'])->name('consultations.index');

Route::middleware('auth')->group(function () {
    Route::get('/my-requests', [RequestController::class, 'myRequests'])
        ->name('my.requests');

    Route::delete('/my-requests/{request}', [RequestController::class, 'deleteMyRequest'])
        ->name('my.requests.delete');

    Route::get('/cooperation', [RequestController::class, 'cooperation'])
        ->name('cooperation');
});

Route::get('/organ/lookup', [RequestController::class, 'lookup2'])->name('organ.lookup');
Route::get('/contract/{contract}/preview', [RequestController::class, 'show_c'])->name('contract.preview');
Route::get('/api/organs/{id}/lookup', [RequestController::class, 'lookup']);

Route::middleware(['auth', 'role:admin|manager|operator|user'])->group(function () {
    // dashboard pages ==================================================================================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
    Route::post('/organStore', [RequestController::class, 'organStore'])->name('organStore');
    Route::get('/operatorRequest', [RequestController::class, 'operatorRequest'])->name('operatorRequest');
    Route::post('/operatorStore', [RequestController::class, 'operatorStore'])->name('operatorStore');
    Route::get('/search-organ', [OrganController::class, 'search'])->name('organ.search');
    Route::post('/dashboard/organ/update/{organ}', [OrganController::class, 'updateOwnOrgan'])->name('dashboard.organ.update');

    // user profile
    Route::prefix('/user')->group(function () {
        Route::get('/{id?}', [UserController::class, 'profile'])->name('user.profile');
        Route::post('/edit/{id}', [UserController::class, 'update'])->name('user.profile.update');
    });
    // user requests
    Route::prefix('/myRequest')->group(function () {
        Route::get('/', [RequestController::class, 'list'])->name('myRequest.list');
        // Route::get('/edit', [OrgFanController::class,'edit'])->name('request.edit');
        // Route::post('/update', [OrganController::class,'update'])->name('request.update');
        Route::post('/send/{id}', [RequestController::class, 'status'])->name('myRequest.status');
        Route::get('/{id}', [RequestController::class, 'show'])->name('myRequest.show');
    });

    Route::prefix('/dashboard')->group(function () {
        Route::get('/discount-codes', [DiscountCodeController::class, 'index'])->name('discount-codes.index');
        Route::post('/discount-codes', [DiscountCodeController::class, 'store'])->name('discount-codes.store');
        Route::post('/discount-codes/{discountCode}/update', [DiscountCodeController::class, 'update'])->name('discount-codes.update');
        Route::post('/discount-codes/{discountCode}/delete', [DiscountCodeController::class, 'destroy'])->name('discount-codes.destroy');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        // FAQs
        Route::prefix('/faqs')->name('faqs.')->group(function () {
            Route::get('/', [FAQController::class, 'index'])->name('index');
            Route::post('/', [FAQController::class, 'store'])->name('store');
            Route::post('/{id}', [FAQController::class, 'update'])->name('update');
            Route::get('/{id}', [FAQController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('/course')->group(function () {
            Route::get('/new', [CourseController::class, 'new'])->name('course.new');
            Route::post('/new', [CourseController::class, 'newPost'])->name('course.newPost');

            Route::get('/delete/{id}', [CourseController::class, 'delete'])->name('course.delete');

            Route::get('/edit/{id}', [CourseController::class, 'edit'])->name('course.edit');
            Route::post('/edit/{id}', [CourseController::class, 'editPost'])->name('course.editPost');

            Route::get('/{id?}', [CourseController::class, 'list'])->name('course.list');
        });
        Route::get('/join-requests', [JoinRequestController::class, 'index']);
        Route::post('/join-requests/{joinRequest}/approve', [JoinRequestController::class, 'approve']);
        Route::post('/join-requests/{joinRequest}/reject', [JoinRequestController::class, 'reject']);
        // operators
        Route::prefix('/users')->group(function () {
            Route::get('/new', [UserController::class, 'new'])->name('user.create');
            Route::post('/new', [UserController::class, 'newPost'])->name('user.store');
            Route::get('/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
            Route::post('/edit/{id}', [UserController::class, 'editPost'])->name('user.editPost');
            Route::get('/{id?}', [UserController::class, 'list'])->name('user.list');
        });
        Route::prefix('/oporatorNoOrgan')->group(function () {
            Route::get('/{id?}', [UserController::class, 'oporatorNoOrganList'])->name('oporatorNoOrgan.list');
        });
        Route::get('/dashboard/independent-operators', [RequestController::class, 'independentOperators'])->name('request.independent-operators');
        Route::post('/dashboard/independent-operators/{id}/continue', [RequestController::class, 'continueIndependentOperator'])->whereNumber('id')->name('request.independent-operators.continue');
        // categories
        Route::prefix('/categories')->group(function () {
            Route::get('/', [CategoryController::class, 'list'])->name('category.list');
            Route::get('/parent/{id}', [CategoryController::class, 'listParent']);
            Route::get('/new', [CategoryController::class, 'new'])->name('category.new');
            Route::post('/new', [CategoryController::class, 'newPost'])->name('category.newPost');
            Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
            Route::post('/edit/{id}', [CategoryController::class, 'editPost'])->name('category.editPost');
            Route::get('/delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');
        });
        // organs
        Route::prefix('/organs')->group(function () {
            Route::get('/', [OrganController::class, 'list'])->name('organ.list');
            Route::get('/create', [OrganController::class, 'create'])->name('organ.create');
            Route::post('/store', [OrganController::class, 'store'])->name('organ.store');
            Route::post('/admin-store', [OrganController::class, 'adminStore'])->name('organ.admin.store');
            Route::get('/edit', [OrganController::class, 'edit'])->name('organ.edit');
            Route::post('/update', [OrganController::class, 'update'])->name('organ.update');
            Route::post('/status/{organ}', [OrganController::class, 'status'])->name('organ.status');
            Route::get('/profile/{organ}', [OrganController::class, 'profile'])->name('organ.profile');
        });
        // requests
        Route::prefix('/request')->group(function () {
            Route::get('/', [RequestController::class, 'list'])->name('request.list');
            // Route::get('/edit', [OrganController::class,'edit'])->name('request.edit');
            // Route::post('/update', [OrganController::class,'update'])->name('request.update');
            Route::post('/status/{id}', [RequestController::class, 'status'])->name('request.status');
            Route::get('/{id}', [RequestController::class, 'show'])->name('request.show');
        });
        // services
        Route::prefix('/services')->name('service.')->group(function () {
            Route::get('/', [OrganServiceController::class, 'index'])->name('list');
            Route::get('/create', [OrganServiceController::class, 'create'])->name('create');
            Route::post('/', [OrganServiceController::class, 'store'])->name('store');
            Route::get('/{organService}/edit', [OrganServiceController::class, 'edit'])->name('edit');
            Route::post('/{organService}/update', [OrganServiceController::class, 'update'])->name('update');
            Route::delete('/{organService}', [OrganServiceController::class, 'destroy'])->name('destroy');
            Route::delete('/image/{galleryId}', [OrganServiceController::class, 'deleteImage'])->name('image.delete');
        });
        Route::prefix('/service-catalog')->name('service-catalog.')->group(function () {
            Route::get('/', [ServiceCatalogController::class, 'index'])->name('index');
            Route::get('/create', [ServiceCatalogController::class, 'create'])->name('create');
            Route::post('/', [ServiceCatalogController::class, 'store'])->name('store');
            Route::get('/{service}/edit', [ServiceCatalogController::class, 'edit'])->name('edit');
            Route::post('/{service}/update', [ServiceCatalogController::class, 'update'])->name('update');
            Route::delete('/{service}', [ServiceCatalogController::class, 'destroy'])->name('destroy');
        });
        // my services (operators)
        Route::prefix('/Myservices')->group(function () {
            Route::get('/', [ServiceController::class, 'myServices'])->name('Myservices.list');
            Route::post('/add/service', [ServiceController::class, 'addMyService']);
            // Route::get('/create', [ServiceController::class, 'create'])->name('service.create');
            // Route::post('/store', [ServiceController::class, 'store'])->name('service.store');
            // Route::get('/edit/{id}', [ServiceController::class, 'edit'])->name('service.edit');
            // Route::post('/update/{id}', [ServiceController::class, 'update'])->name('service.update');
            Route::get('/delete/{id}', [ServiceController::class, 'destroy'])->name('service.delete');
            // appointments
            Route::get('/{service}/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
            Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
            Route::get('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.delete');
        });

        // contracts templates
        Route::resource('contract-templates', ContractTemplateController::class);
        // slider
        Route::resource('sliders', SliderController::class);
        // banners
        Route::resource('/banners', BannerController::class)->except(['show']);
        // special offers
        Route::get('/special-offers', [SpecialOfferController::class, 'edit'])->name('special-offers.edit');
        Route::post('/special-offers', [SpecialOfferController::class, 'update'])->name('special-offers.update');
        // coupons
        Route::resource('/coupons', CouponController::class)->except(['show']);
        // gllery
        Route::resource('galleries', GalleryController::class);
        // educational videos
        Route::resource('educational-videos', EducationalVideoController::class);
        // site rules
        Route::get('/site-rules/edit', [SiteRuleController::class, 'edit'])->name('site-rules.edit');
        Route::put('/site-rules/update', [SiteRuleController::class, 'update'])->name('site-rules.update');
        // appointments
        Route::get('/appointments', [AppointmentController::class, 'appointments'])->name('appointments');
        Route::get('/appointments/show', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('/appointments/update-status', [AppointmentController::class, 'update_status'])->name('appointments.update-status');
        // orders
        Route::prefix('/orders')->group(function () {
            Route::get('/', [OrderController::class, 'index'])->name('orders.index');
            Route::get('/show/{reservation}', [OrderController::class, 'show'])->name('orders.show');
            Route::get('/status/{order}', [OrderController::class, 'status'])->name('orders.status');
            Route::get('/price-offer/{id}', [OrderController::class, 'price_offer'])->name('orders.price-offer');
            Route::post('/{reservation}/suggest-price', [OrderController::class, 'suggestPrice'])->name('appointments.suggest_price');
            Route::post('/{reservation}/finalize-price', [OrderController::class, 'finalizePrice'])->name('appointments.finalize_price');
        });
        // wallet
        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/charge', [WalletController::class, 'charge'])->name('wallet.charge');
        // transactions
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transaction.index');
        // ticket
        Route::prefix('/tickets')->group(function () {
            Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
            Route::get('/create', [TicketController::class, 'create'])->name('tickets.create');
            Route::post('/store', [TicketController::class, 'store'])->name('tickets.store');
            Route::get('/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
            Route::post('/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
        });
        // reports
        Route::prefix('admin/reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index'); // لیست کلی درآمد سالن‌ها
            Route::get('/{organ}', [ReportController::class, 'show'])->name('show'); // جزئیات هر سالن
        });
        Route::prefix('/comments')->name('comments.')->group(function () {
            Route::get('/', [CommentController::class, 'index'])->name('index');
            Route::get('/organs', [CommentController::class, 'organs'])->name('organs');
            Route::get('/services', [CommentController::class, 'services'])->name('services');
            Route::get('/approve/{comment}', [CommentController::class, 'approve'])->name('approve');
            Route::get('/delete/{comment}', [CommentController::class, 'destroy'])->name('delete');
        });

        // reservation =============================================================================================================
        // work hour
        Route::get('/work-hour/{user?}', [WorkHourController::class, 'index'])->name('work-hour.index');
        Route::post('/work-hour/store', [WorkHourController::class, 'store'])->name('work-hour.store');

        // operator calender =============================
        Route::get('/calendar/{operator}', [CalendarController::class, 'index'])->name('calende.operator');
        Route::get('/calendar-data', [CalendarController::class, 'data']);
        Route::post('/operator/time-off', [CalendarController::class, 'time_off'])->name('time_off');

        // organ calender ================================
        Route::get('/calendar/organ/{organ}', [CalendarController::class, 'organ_index'])->name('calende.organ');
        Route::get('/salon-calendar/data', [SalonCalendarController::class, 'data']);
        Route::post('/salon-calendar/store', [SalonCalendarController::class, 'store']);
        Route::get('/salon-calendar/user-lookup/{id}', [SalonCalendarController::class, 'userLookup'])
            ->whereNumber('id')
            ->middleware('throttle:40,1');
        Route::post('/salon-calendar/update/{reservation}', [SalonCalendarController::class, 'update']);
        Route::delete('/salon-calendar/{reservation}', [SalonCalendarController::class, 'destroy']);
        Route::post('/salon-calendar/transfer', [SalonCalendarController::class, 'transfer']);
        Route::post('/salon-calendar/slot-request/{id}/approve', [SalonCalendarController::class, 'approveRequest'])->name('salon-calendar.request.approve');
        Route::delete('/salon-calendar/slot-request/{id}/reject', [SalonCalendarController::class, 'rejectRequest'])->name('salon-calendar.request.reject');
    });
});

Route::get('/admin/ajax/operator-services/{id}', function ($id) {
    $user = User::findOrFail($id);
    $services = $user->services()->get();

    return response()->json($services);
});
// captcha
Route::get('/refresh-captcha', function () {
    return captcha_img('default');
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/dashboard/expenses', [SalonExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/dashboard/expenses', [SalonExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/dashboard/expenses/{id}', [SalonExpenseController::class, 'destroy'])->whereNumber('id')->name('expenses.destroy');

    Route::get('/dashboard/equipments', [SalonEquipmentController::class, 'index'])->name('equipments.index');
    Route::post('/dashboard/equipments', [SalonEquipmentController::class, 'store'])->name('equipments.store');
    Route::put('/dashboard/equipments/{id}', [SalonEquipmentController::class, 'update'])->whereNumber('id')->name('equipments.update');
    Route::delete('/dashboard/equipments/{id}', [SalonEquipmentController::class, 'destroy'])->whereNumber('id')->name('equipments.destroy');
    Route::get('/dashboard/independent-operators', [RequestController::class, 'availableIndependentOperators'])->name('manager.independent-operators');
    Route::get(
        '/dashboard/independent-operators/{request}',
        [RequestController::class, 'showIndependentOperator']
    )->name('manager.independent-operators.show');

    Route::post(
        '/dashboard/independent-operators/{id}/send',
        [RequestController::class, 'sendRequest']
    )->whereNumber('id')->name('manager.send-request');

});

use App\Http\Controllers\SiteSettingController;

Route::middleware(['auth', 'role:admin'])->prefix('dashboard')->group(function () {
    Route::get('/site-setting', [SiteSettingController::class, 'index'])->name('site-setting.index');
    Route::put('/site-setting/{section}', [SiteSettingController::class, 'update'])->name('site-setting.update');
});

Route::middleware(['auth'])->name('operator.')->group(function () {

    Route::get(
        '/organ-requests',
        [OrganRequestController::class, 'index']
    )->name('organ-requests');

    Route::post(
        '/organ-requests/{id}/respond',
        [OrganRequestController::class, 'respond']
    )->whereNumber('id')->name('organ-requests.respond');

});