<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\OrganUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrganRequestController extends Controller
{
    /**
     * نمایش درخواست‌های همکاری دریافت‌شده
     */
    public function index()
    {
        $requests = OrganUserRequest::with([
            'organ',
            'manager',
            'sourceRequest',
        ])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view(
            'web.organ-requests',
            compact('requests')
        );
    }

    /**
     * تأیید یا رد درخواست همکاری
     */
    public function respond(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|in:approved,rejected',
        ]);

        DB::transaction(function () use ($request, $id) {

            $organRequest = OrganUserRequest::where('id', $id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($organRequest->status !== 'pending_user') {
                abort(403, 'این درخواست قبلاً تعیین تکلیف شده است.');
            }

            $response = $request->response;

            $organRequest->update([
                'user_status' => $response,
                'status' => $response,
                'user_responded_at' => now(),
            ]);

            if ($response === 'approved') {

                $existingMembership = DB::table('organ_users')
                    ->where('organ_id', $organRequest->organ_id)
                    ->where('user_id', $organRequest->user_id)
                    ->first();

                if ($existingMembership) {
                    DB::table('organ_users')
                        ->where('organ_id', $organRequest->organ_id)
                        ->where('user_id', $organRequest->user_id)
                        ->update([
                            'status' => 1,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('organ_users')->insert([
                        'organ_id' => $organRequest->organ_id,
                        'user_id' => $organRequest->user_id,
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            $organRequest->user->syncRoles(['operator']);
            $user = $organRequest->user;
            $user->organ_id = $organRequest->organ_id;
            $user->save();
        });


        return redirect()
            ->route('operator.organ-requests')
            ->with(
                'success',
                $request->response === 'approved'
                ? 'درخواست همکاری تأیید شد و عضویت شما در سالن فعال شد.'
                : 'درخواست همکاری رد شد.'
            );
    }
}
