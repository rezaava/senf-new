<?php

namespace App\Http\Controllers;

use App\Models\SalonEquipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalonEquipmentController extends Controller
{
    private function currentOrgan()
    {
        $user = Auth::user();

        abort_unless($user->hasRole('manager'), 403);

        $organ = $user->organSelected;

        abort_unless($organ, 403, 'سالن معتبری انتخاب نشده است.');

        return $organ;
    }

    private function getOperators($organ)
    {
        return User::where('organ_id', $organ->id)
            ->get()
            ->filter(fn($user) => $user->hasRole('operator'));
    }

    public function index()
    {
        $organ = $this->currentOrgan();

        $equipments = SalonEquipment::where('organ_id', $organ->id)
            ->with('users')
            ->latest()
            ->get();

        $operators = $this->getOperators($organ);

        return view('dashboard.equipments.index', compact(
            'organ',
            'equipments',
            'operators'
        ));
    }

    public function store(Request $request)
    {
        $organ = $this->currentOrgan();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'users' => 'nullable|array',
            'users.*' => 'required|integer|distinct|exists:users,id',
        ]);

        $users = $this->getOperators($organ);

        $selectedUsers = $users->whereIn(
            'id',
            $validated['users'] ?? []
        );

        if ($selectedUsers->count() !== count($validated['users'] ?? [])) {
            return back()
                ->withErrors(['users' => 'یکی از آرایشگرهای انتخاب‌شده معتبر نیست.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $organ, $selectedUsers) {
            $equipment = SalonEquipment::create([
                'organ_id' => $organ->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $equipment->users()->sync($selectedUsers->pluck('id'));
        });

        return back()->with('success', 'تجهیز با موفقیت ثبت شد.');
    }

    public function update(Request $request, $id)
    {
        $organ = $this->currentOrgan();

        $equipment = SalonEquipment::where('organ_id', $organ->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'users' => 'nullable|array',
            'users.*' => 'required|integer|distinct|exists:users,id',
        ]);

        $operators = $this->getOperators($organ);

        $selectedUsers = $operators->whereIn(
            'id',
            $validated['users'] ?? []
        );

        if ($selectedUsers->count() !== count($validated['users'] ?? [])) {
            return back()
                ->withErrors(['users' => 'یکی از آرایشگرهای انتخاب‌شده معتبر نیست.'])
                ->withInput();
        }

        DB::transaction(function () use ($equipment, $validated, $selectedUsers) {
            $equipment->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            $equipment->users()->sync($selectedUsers->pluck('id'));
        });

        return back()->with('success', 'اطلاعات تجهیز با موفقیت ویرایش شد.');
    }

    public function destroy($id)
    {
        $organ = $this->currentOrgan();

        $equipment = SalonEquipment::where('organ_id', $organ->id)
            ->findOrFail($id);

        $equipment->delete();

        return back()->with('success', 'تجهیز با موفقیت حذف شد.');
    }
}