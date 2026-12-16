<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function uploadReservationImages(Request $request, User $customer, Reservation $reservation)
    {
        $user = Auth::user();
        if ($user->hasRole('user')) {
            $request->request->remove('after_image');

            if ($request->hasFile('after_image')) {
                abort(403);
            }
        }
        $reservation = Reservation::where('id', $reservation->id)
            ->where('user_id', $customer->id)
            ->where(function ($query) use ($user) {
                $this->applyReservationAccess($query, $user);
            })
            ->firstOrFail();

        $request->validate([
            'before_image' => 'nullable',
            'after_image' => 'nullable',
        ]);

        foreach (['before_image', 'after_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($reservation->$field && file_exists(($reservation->$field))) {
                    unlink(($reservation->$field));
                }
                $directory = ('uploads/reservations');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                $filename = uniqid() . '.' . $request->file($field)->getClientOriginalExtension();
                $request->file($field)->move($directory, $filename);
                $reservation->$field = 'uploads/reservations/' . $filename;
            }
        }
        $reservation->save();

        return back()->with('success', 'تصاویر با موفقیت بارگذاری شدند.');
    }
    public function index()
    {
        $user = Auth::user();

        $this->checkReservationAccess($user);

        $customers = User::query()
            ->whereHas('reservations', function ($query) use ($user) {
                $this->applyReservationAccess($query, $user);
            })
            ->withCount([
                'reservations as reservations_count' => function ($query) use ($user) {
                    $this->applyReservationAccess($query, $user);
                }
            ])
            ->withMax([
                'reservations as last_reservation_at' => function ($query) use ($user) {
                    $this->applyReservationAccess($query, $user);
                }
            ], 'start_at')
            ->orderByDesc('last_reservation_at')
            ->get();

        return view('dashboard.customers.index', compact('customers'));
    }


    public function show(User $customer)
    {
        $user = Auth::user();

        $this->checkReservationAccess($user);

        $reservations = Reservation::with([
            'costumer',
            'operator',
            'organ',
            'services.organService.service',
            'financial',
        ])
            ->where('user_id', $customer->id)
            ->where(function ($query) use ($user) {
                $this->applyReservationAccess($query, $user);
            })
            ->orderByDesc('start_at')
            ->get();

        if ($reservations->isEmpty()) {
            abort(404);
        }

        return view('dashboard.customers.show', compact(
            'customer',
            'reservations'
        ));
    }
    public function reservationDetailsP(User $customer, Reservation $reservation)
    {
        $user = Auth::user();

        $this->checkReservationAccess($user);

        $reservation = Reservation::with([
            'costumer',
            'operator',
            'organ',
            'services.organService.service',
            'financial',
        ])
            ->where('id', $reservation->id)
            ->where('user_id', $customer->id)
            ->where(function ($query) use ($user) {
                $this->applyReservationAccess($query, $user);
            })
            ->firstOrFail();

        return view('dashboard.customers.reservation-details', compact(
            'customer',
            'reservation'
        ));
    }

    private function checkReservationAccess($user)
    {
        if (
            !$user->hasRole('admin') &&
            !$user->hasRole('manager') &&
            !$user->hasRole('operator')
        ) {
            abort(403);
        }
    }


    private function applyReservationAccess($query, $user)
    {
        if ($user->hasRole('manager')) {
            $organ = $user->organSelected;

            if (!$organ) {
                abort(403, 'صنف معتبر نمی‌باشد');
            }

            $query->where('organ_id', $organ->id);
        } elseif ($user->hasRole('operator')) {
            $query->where('operator_id', $user->id);
        }

        // ادمین محدودیتی ندارد.
    }
    // نمایش صفحه جزئیات نوبت
    private function reservationDetails($id)
    {
        $reservation = Reservation::with([
            'costumer',
            'operator',
            'organ',
            'services.organService.service',
            'financial',
        ])->findOrFail($id);

        return view('dashboard.customers.reservation', compact('reservation'));
    }

    // ویرایش نوبت
    public function updateReservation(Request $request, $id)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $reservation = Reservation::findOrFail($id);

        $validated = $request->validate([
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'status' => 'required|in:pending,paid,canceled,done',
            'total_price' => 'required|numeric|min:0',
            'oprator_price' => 'nullable|numeric|min:0',
        ]);

        $start = Carbon::parse($validated['start_at']);
        $end = Carbon::parse($validated['end_at']);

        // بررسی تداخل زمانی آرایشگر
        $conflict = Reservation::where('operator_id', $reservation->operator_id)
            ->where('id', '!=', $reservation->id)
            ->where('status', '!=', 'canceled')
            ->where('start_at', '<', $end)
            ->where('end_at', '>', $start)
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->with('fail', 'این آرایشگر در این بازه زمانی نوبت دیگری دارد.');
        }

        DB::transaction(function () use ($reservation, $validated, $start, $end) {
            $reservation->update([
                'start_at' => $start,
                'end_at' => $end,
                'status' => $validated['status'],
                'total_price' => $validated['total_price'],
                'oprator_price' => $validated['oprator_price'] ?? 0,
            ]);
        });

        return redirect()
            ->route('customers.index', ['reservation' => $reservation->id])
            ->with('success', 'نوبت با موفقیت ویرایش شد.');
    }

    // حذف نوبت
    public function deleteReservation($id)
    {
        if (!Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $reservation = Reservation::findOrFail($id);

        $reservation->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'نوبت با موفقیت حذف شد.');
    }
}
