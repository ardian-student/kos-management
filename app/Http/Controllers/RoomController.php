<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Http\Requests\RoomRequest;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::query()
            ->withCount(['activeOccupancy'])
            ->orderBy('nama')
            ->paginate(15);

        return view('rooms.index', compact('rooms'));
    }

    public function create(): View|RedirectResponse
    {
        if (! Kos::query()->exists()) {
            return redirect()
                ->route('pengaturan.edit')
                ->with('warning', 'Isi profil kos dulu sebelum menambah kamar.');
        }

        return view('rooms.create');
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $kos = Kos::query()->firstOrFail();

        $kos->rooms()->create($request->validated());

        return redirect()
            ->route('kamar.index')
            ->with('status', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('rooms.edit', compact('room'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()
            ->route('kamar.index')
            ->with('status', 'Perubahan kamar disimpan.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->hasActiveOccupancy()) {
            return back()->with('warning', 'Kamar masih ditempati dan tidak bisa dihapus.');
        }

        $room->delete();

        return redirect()
            ->route('kamar.index')
            ->with('status', 'Kamar dihapus.');
    }

    public function updateStatus(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(RoomStatus::class)],
        ]);

        $status = RoomStatus::from($validated['status']);

        if ($status === RoomStatus::Tersedia && $room->hasActiveOccupancy()) {
            return back()->with('warning', 'Kamar masih ditempati. Selesaikan check-out dulu.');
        }

        $room->update(['status' => $status]);

        return back()->with('status', 'Status kamar diubah menjadi '.$status->label().'.');
    }
}
