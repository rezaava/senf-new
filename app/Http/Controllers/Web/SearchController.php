<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Organ;
use App\Models\OrganService;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return view('web.search', compact('categories'));
    }

    /**
     * دریافت دسته‌بندی‌های خدمات
     */
    public function getCategories(Request $request)
    {
        $categories = Category::orderBy('name')
            ->get(['id', 'name']);

        return response()->json([
            'success' => true,
            'categories' => $categories,
        ]);
    }

    /**
     * دریافت شهرها
     */
    public function getCities(Request $request)
    {
        $cities = City::where('active', 1)
            ->orderBy('title')
            ->get(['id', 'title', 'parent']);

        return response()->json([
            'success' => true,
            'cities' => $cities,
        ]);
    }

    /**
     * جستجوی آرایشگاه‌ها
     */
    public function searchSalons(Request $request)
    {
        $city = session('user_city', 'تهران');
        $cityId = City::where('title', $city)->first();

        $query = Organ::with(['organServices.service'])
            ->where('status', 1)
            ->where('city_id', $cityId?->id ?? 8);

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('operator_name')) {
            $query->whereHas('users', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->operator_name . '%')
                    ->whereHasRole('operator');
            });
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        $salons = $query->paginate(12);

        return response()->json([
            'success' => true,
            'salons' => $salons,
            'total' => $salons->total(),
        ]);
    }

    /**
     * جستجوی خدمات
     */
    public function searchServices(Request $request)
    {
        $city = session('user_city', 'تهران');
        $cityId = City::where('title', $city)->first();

        $query = OrganService::query()
            ->with(['service.category', 'organ'])
            ->whereHas('organ', function ($q) use ($cityId) {
                $q->where('city_id', $cityId?->id ?? 8);
            });

        // فیلتر بر اساس دسته‌بندی
        if ($request->filled('category_id')) {
            $query->whereHas('service', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('city_id')) {
            $query->whereHas('organ', function ($q) use ($request) {
                $q->where('city_id', $request->city_id);
            });
        }

        $sortBy = $request->get('sort_by', 'rating');

        switch ($sortBy) {
            case 'rating':
                $query->orderBy('score', 'desc');
                break;

            case 'cheapest':
                $query->orderBy('price', 'asc');
                break;

            case 'expensive':
                $query->orderBy('price', 'desc');
                break;
        }

        $services = $query->paginate(12);

        return response()->json([
            'success' => true,
            'services' => $services,
            'total' => $services->total(),
        ]);
    }

    /**
     * جستجوی مستقل آرایشگرها
     */
    public function searchOperators(Request $request)
    {
        $city = session('user_city', 'تهران');
        $cityId = City::where('title', $city)->value('id') ?? 8;

        $query = User::query()
            ->whereHasRole('operator')
            ->whereHas('organs', function ($q) use ($cityId) {
                $q->where('city_id', $cityId);
            })
            ->with([
                'services:id,name,category_id',
                'organs:id,name,city_id',
            ])
            ->withAvg([
                'comments as rating' => function ($q) {
                    $q->where('is_approved', 1);
                },
            ], 'score')
            ->withCount([
                'comments as reviews_count' => function ($q) {
                    $q->where('is_approved', 1);
                },
            ]);

        // جستجو بر اساس نام آرایشگر
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // فیلتر بر اساس دسته‌بندی خدمات
        if ($request->filled('category_id')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        // مرتب‌سازی نتایج
        $sortBy = $request->get('sort_by', 'rating');

        switch ($sortBy) {
            case 'reviews':
                $query->orderByDesc('reviews_count')
                    ->orderByDesc('rating');
                break;

            case 'rating':
            default:
                $query->orderByDesc('rating')
                    ->orderByDesc('reviews_count');
                break;
        }

        $operators = $query->paginate(12);

        return response()->json([
            'success' => true,
            'operators' => $operators,
            'total' => $operators->total(),
        ]);
    }

    /**
     * دریافت جزئیات آرایشگاه
     */
    public function getSalonDetail($id)
    {
        $salon = Organ::with(['organServices.service'])
            ->where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$salon) {
            return response()->json([
                'success' => false,
                'message' => 'آرایشگاه یافت نشد',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'salon' => $salon,
        ]);
    }
}