<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\DiscountCode;
use App\Models\Gallery;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SiteController extends Controller
{
    public function home()
    {
        $sliders = Slider::where('status', 1)
            ->where('type', 1)
            ->get();

        $categories = Category::whereNull('parent_id')->get();

        $cities = City::whereNull('parent')->get();

        /*
    |--------------------------------------------------------------------------
    | تنظیمات سالن ها
    |--------------------------------------------------------------------------
    */

        $organSetting = SiteSetting::where('section', 'organs')->first();

        $organType = $organSetting->selection_type ?? 'latest';
        $organIds = $organSetting->selected_ids ?? [];

        $organQuery = Organ::where('status', 1);

        if ($organType === 'manual') {

            if (count($organIds)) {
                $ids = implode(',', array_map('intval', $organIds));

                $organQuery->whereIn('id', $organIds)
                    ->orderByRaw("FIELD(id, $ids)");
            } else {
                $organQuery->whereRaw('1 = 0');
            }
        } elseif ($organType === 'most_booked') {

            $bookingCounts = DB::table('reservations')
                ->selectRaw('organ_id, COUNT(*) as bookings_count')
                ->whereIn('status', ['paid', 'done'])
                ->groupBy('organ_id');

            $organQuery
                ->leftJoinSub($bookingCounts, 'booking_counts', function ($join) {
                    $join->on('organs.id', '=', 'booking_counts.organ_id');
                })
                ->select('organs.*')
                ->orderByDesc('booking_counts.bookings_count')
                ->orderByDesc('organs.created_at');
        } elseif ($organType === 'random') {

            $organQuery->inRandomOrder();
        } else {

            $organQuery->latest();
        }

        $top_organs = $organQuery->take(5)->get();


        /*
    |--------------------------------------------------------------------------
    | تنظیمات آرایشگرها
    |--------------------------------------------------------------------------
    */

        $operatorSetting = SiteSetting::where('section', 'operators')->first();

        $operatorType = $operatorSetting->selection_type ?? 'latest';
        $operatorIds = $operatorSetting->selected_ids ?? [];

        $operatorQuery = User::whereHasRole('operator');

        if ($operatorType === 'manual') {

            if (count($operatorIds)) {
                $ids = implode(',', array_map('intval', $operatorIds));

                $operatorQuery->whereIn('users.id', $operatorIds)
                    ->orderByRaw("FIELD(users.id, $ids)");
            } else {
                $operatorQuery->whereRaw('1 = 0');
            }
        } elseif ($operatorType === 'most_booked') {

            $bookingCounts = DB::table('reservations')
                ->selectRaw('operator_id, COUNT(*) as bookings_count')
                ->whereIn('status', ['paid', 'done'])
                ->groupBy('operator_id');

            $operatorQuery
                ->leftJoinSub($bookingCounts, 'booking_counts', function ($join) {
                    $join->on('users.id', '=', 'booking_counts.operator_id');
                })
                ->select('users.*')
                ->orderByDesc('booking_counts.bookings_count')
                ->orderByDesc('users.created_at');
        } elseif ($operatorType === 'random') {

            $operatorQuery->inRandomOrder();
        } else {

            $operatorQuery->latest();
        }

        $top_operators = $operatorQuery->take(5)->get();

        return view('web.index', compact(
            'sliders',
            'categories',
            'top_operators',
            'top_organs',
            'cities'
        ));
    }
    public function salon(Organ $salon)
    {
        $mediaItems = Gallery::forSalon($salon->id)->latest()->get();

        $images = $mediaItems->where('type', '!=', 'video');
        $salonPhotos = $images->where('gallery_type', 'salon_photo')->values();
        $gallery = $images->where('gallery_type', 'portfolio')->values();

        $services = OrganService::where('organ_id', $salon->id)
            ->with('service')
            ->get();

        $serviceImages = Gallery::where('organ_id', $salon->id)
            ->where('usable_type', OrganService::class)
            ->whereIn('usable_id', $services->pluck('id'))
            ->where('type', 'image')
            ->latest()
            ->get();

        $serviceNames = $services->keyBy('id');

        $serviceImages = $serviceImages->map(function ($image) use ($serviceNames) {
            $organService = $serviceNames->get($image->usable_id);

            $image->service_name = $organService?->service?->name ?? 'خدمت';
            $image->service_filter = 'service-' . $image->usable_id;

            return $image;
        });

        $galleryItems = $mediaItems->concat($serviceImages)->unique('id')->values();

        $stats = OrganService::where('organ_id', $salon->id)
            ->selectRaw('COUNT(*) as services_count, MIN(price) as min_price')
            ->first();

        $comments = $salon->comments()
            ->with('user')
            ->where('is_approved', true)
            ->latest()
            ->get();

        $now = now();

        $discountCodes = DiscountCode::where('is_active', true)
            ->where('starts_at', '<=', $now)
            ->where('expires_at', '>=', $now)
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereColumn('usage_count', '<', 'usage_limit');
            })
            ->whereNull('operator_id')
            ->where('organ_id', $salon->id)
            ->latest()
            ->get();

        return view('web.salon', compact(
            'salon',
            'salonPhotos',
            'gallery',
            'mediaItems',
            'galleryItems',
            'services',
            'stats',
            'comments',
            'discountCodes'
        ));
    }

    public function salonServices(Organ $salon)
    {
        $organServices = OrganService::with(['service.category', 'gallery'])
            ->where('organ_id', $salon->id)
            ->get();

        $grouped = $organServices->groupBy(fn($os) => $os->service->category->name ?? 'سایر');

        // آرایشگرهای هر خدمت، یک‌بار برای کل صفحه (به‌جای کوئری داخل حلقه)
        $operatorsByService = [];
        User::whereHasRole('operator')
            ->where('organ_id', $salon->id)
            ->with('services')
            ->get()
            ->each(function ($operator) use (&$operatorsByService) {
                foreach ($operator->services as $service) {
                    $operatorsByService[$service->id][] = $operator->name ?: $operator->mobile;
                }
            });

        $favoriteIds = auth()->user()->favorites()->pluck('organ_services.id')->all();

        return view('web.salon-services', compact('salon', 'grouped', 'operatorsByService', 'favoriteIds'));
    }

    public function service(OrganService $organService)
    {
        $comments = $organService->comments()->where('is_approved', true)->latest()->get();

        return view('web.service', compact('organService', 'comments'));
    }

    public function category(Category $category, Request $request)
    {
        // اول بررسی می‌کنیم این دسته‌بندی فرزند دارد یا نه
        $children = Category::where('parent_id', $category->id)->get();

        // اگر فرزند داشت، فقط صفحه فرزندها را نمایش بده
        if ($children->count() > 0) {
            return view('web.category-children', compact('category', 'children'));
        }

        // -----------------------------------------
        // اگر فرزند نداشت، کد فعلی نمایش خدمات
        // -----------------------------------------

        $city = session('user_city', 'تهران');
        $cityId = City::where('title', $city)->first();

        $query = OrganService::query()
            ->with(['service.category', 'organ']);

        // $query = OrganService::query()
        //     ->with(['service.category', 'organ'])
        //     ->whereHas('organ', function ($q) use ($cityId) {
        //         $q->where('city_id', $cityId?->id ?? 8);
        //     });

        // Category
        if ($category) {
            $query->whereHas('service', function ($q) use ($category) {
                $q->where('category_id', $category->id);
            });
        }

        // Categories
        if ($request->filled('categories')) {
            $query->whereHas('service', function ($q) use ($request) {
                $q->whereIn('category_id', $request->categories);
            });
        }

        // Price range
        if ($request->filled('price_from')) {
            $query->where('price', '>=', $request->price_from);
        }

        if ($request->filled('price_to')) {
            $query->where('price', '<=', $request->price_to);
        }

        // Today only
        if ($request->today) {
            $query->whereHas('reservations', function ($q) {
                $q->whereDate('date', now()->toDateString());
            });
        }

        match ($request->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderBy('score', 'desc'),
            default => $query->latest(),
        };

        $organServices = $query->paginate(10)->withQueryString();

        $categories = Category::where('parent_id', $category->id)->get();

        $sliders = Slider::where('status', 1)
            ->where('type', 2)
            ->get();

        return view('web.services', compact(
            'category',
            'organServices',
            'categories',
            'sliders'
        ));
    }

    public function set_location(Request $request)
    {
        // پیش‌فرض: تهران
        $city = 'تهران';
        $lat = 35.6892;
        $lng = 51.3890;

        if ($request->filled(['lat', 'lng'])) {
            $lat = $request->lat;
            $lng = $request->lng;

            // Reverse Geocoding (تشخیص شهر)
            $city = $this->getCityFromCoordinates($lat, $lng) ?? 'تهران';
        }

        session([
            'user_city' => $city,
            'user_lat' => $lat,
            'user_lng' => $lng,
        ]);

        return response()->json(['status' => 'ok']);
    }

    private function getCityFromCoordinates($lat, $lng)
    {
        $url = 'https://nominatim.openstreetmap.org/reverse';

        $response = Http::withHeaders([
            'User-Agent' => 'YourAppName',
        ])->get($url, [
                    'format' => 'json',
                    'lat' => $lat,
                    'lon' => $lng,
                    'accept-language' => 'fa',
                ]);

        if (!$response->successful()) {
            return null;
        }

        $address = $response->json('address');

        // اولویت: شهرستان ← استان
        $rawCity =
            $address['county']
            ?? $address['state']
            ?? null;

        if (!$rawCity) {
            return null;
        }

        if (!City::where('title', $rawCity)->first()) {
            return null;
        }

        return $this->normalizeCityName($rawCity);
    }

    private function normalizeCityName(string $name): string
    {
        $removeWords = [
            'استان',
            'شهرستان',
            'بخش',
            'دهستان',
            'شهر',
        ];

        $cleanName = str_replace($removeWords, '', $name);

        return trim($cleanName);
    }

    public function setCity(Request $request)
    {
        $request->validate([
            'city' => 'required|string',
        ]);

        session(['user_city' => $request->city]);

        return response()->json(['success' => true]);
    }
}
