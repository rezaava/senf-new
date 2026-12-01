<?php

namespace App\Http\Controllers;

use App\Models\Organ;
use App\Models\Request as ModelsRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

class JoinRequestController extends Controller
{
    private function managerOrgan(): Organ
    {
        $user = User::find(Auth::id());
        abort_unless($user->hasRole('manager'), 403);

        $organ = $user->organSelected;
        abort_unless($organ && (int) $organ->manager_id === (int) $user->id, 403);

        return $organ;
    }

    public function index()
    {
        if (Auth::user()->hasRole('admin')) {
            $requests = ModelsRequest::where('organ_id', null)->with('user')
                ->latest()
                ->get();
        } else {
            $organ = $this->managerOrgan();

            $requests = ModelsRequest::pendingOperatorJoin($organ->id)
                ->with('user')
                ->latest()
                ->get();
        }

        // گرفتن همه‌ی IDهای مهارت یک‌جا (جلوگیری از N+1)
        $allSkillIds = $requests->flatMap(fn($r) => $r->skills ?? [])->unique()->values();

        // نگاشت ID → نام خدمت
        $serviceNames = \App\Models\Service::whereIn('id', $allSkillIds)
            ->pluck('name', 'id');

        return response()->json([
            'count' => $requests->count(),
            'items' => $requests->map(function ($r) use ($serviceNames) {
                $d = $r->details ?? [];

                // تبدیل IDهای مهارت به نام
                $skillIds = $d['skills'] ?? $r->skills ?? [];
                $skillNames = collect($skillIds)
                    ->map(fn($id) => $serviceNames[$id] ?? null)
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'id' => $r->id,
                    'title' => $r->title,
                    'name' => $r->user?->name ?: 'بدون نام',
                    'mobile' => $d['mobile'] ?? $r->user?->mobile,
                    'phone' => $d['phone'] ?? null,
                    'email' => $d['email'] ?? null,
                    'address' => trim(($d['address'] ?? '') . ' ' . ($d['address_details'] ?? '')),
                    'description' => $d['description'] ?? $r->description,
                    'skills' => $skillNames, // ← حالا نام‌ها هستند نه ID
                    'image' => isset($d['image']) ? asset($d['image']) : null,
                    'details' => $d,
                    'created_at' => Jalalian::fromCarbon($r->created_at)->ago(),
                ];
            })->values(),
        ]);
    }

    public function approve(ModelsRequest $joinRequest)
    {
        $organ = $this->managerOrgan();

        $joinRequest = ModelsRequest::pendingOperatorJoin($organ->id)
            ->whereKey($joinRequest->id)
            ->firstOrFail();

        DB::transaction(function () use ($joinRequest, $organ) {
            $user = User::findOrFail($joinRequest->user_id);

            $organ->users()->syncWithoutDetaching([$user->id]);
            $organ->users()->updateExistingPivot($user->id, ['status' => 1]);

            if (! $user->hasRole('operator')) {
                $user->addRole('operator');
            }

            if (! $user->organ_id) {
                $user->organ_id = $organ->id;
                $user->save();
            }

            $joinRequest->status = ModelsRequest::STATUS_APPROVED;
            $joinRequest->save();
        });

        return response()->json([
            'success' => true,
            'redirect' => '/dashboard/contract-templates/create',
        ]);
    }

    public function reject(Request $request, ModelsRequest $joinRequest)
    {
        $request->validate(['reason' => 'nullable|string|max:255']);

        $organ = $this->managerOrgan();

        $joinRequest = ModelsRequest::pendingOperatorJoin($organ->id)
            ->whereKey($joinRequest->id)
            ->firstOrFail();

        $joinRequest->status = ModelsRequest::STATUS_REJECTED;
        $joinRequest->reject = $request->reason;
        $joinRequest->save();

        return response()->json(['success' => true]);
    }
}
