<?php

namespace App\Http\Controllers;

use App\Models\Organ;
use App\Models\Request as ModelsRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
        Log::info('Operator Join Approval: Started', [
            'request_id' => $joinRequest->id,
        ]);

        $organ = $this->managerOrgan();

        Log::info('Operator Join Approval: Organ identified', [
            'organ_id' => $organ->id,
        ]);

        $joinRequest = ModelsRequest::pendingOperatorJoin($organ->id)
            ->whereKey($joinRequest->id)
            ->firstOrFail();

        DB::transaction(function () use ($joinRequest, $organ) {

            Log::info('Operator Join Approval: Transaction started', [
                'request_id' => $joinRequest->id,
            ]);

            $user = User::findOrFail($joinRequest->user_id);

            Log::info('Operator Join Approval: User found', [
                'user_id' => $user->id,
                'organ_id' => $user->organ_id,
            ]);

            $organ->users()->syncWithoutDetaching([$user->id]);

            Log::info('Operator Join Approval: User attached to organ', [
                'user_id' => $user->id,
                'organ_id' => $organ->id,
            ]);

            $organ->users()->updateExistingPivot($user->id, [
                'status' => 1
            ]);

            Log::info('Operator Join Approval: Pivot status updated', [
                'user_id' => $user->id,
                'organ_id' => $organ->id,
                'status' => 1,
            ]);

            if (!$user->hasRole('operator')) {
                $user->addRole('operator');

                Log::info('Operator Join Approval: Operator role added', [
                    'user_id' => $user->id,
                ]);
            } else {
                Log::info('Operator Join Approval: User already has operator role', [
                    'user_id' => $user->id,
                ]);
            }

            if (!$user->organ_id) {
                $user->organ_id = $organ->id;
                $user->save();

                Log::info('Operator Join Approval: User organ_id updated', [
                    'user_id' => $user->id,
                    'organ_id' => $organ->id,
                ]);
            }

            $joinRequest->status = ModelsRequest::STATUS_APPROVED;
            $joinRequest->save();

            Log::info('Operator Join Approval: Request approved', [
                'request_id' => $joinRequest->id,
                'status' => $joinRequest->status,
            ]);

        });

        Log::info('Operator Join Approval: Transaction completed', [
            'request_id' => $joinRequest->id,
        ]);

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
