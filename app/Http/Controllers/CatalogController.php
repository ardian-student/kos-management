<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Room;
use Illuminate\View\View;
use Throwable;

class CatalogController extends Controller
{
    public function index(): View
    {
        $kos = null;
        $rooms = collect();
        $loadError = false;

        try {
            $kos = Kos::query()->first();
            $rooms = Room::query()
                ->tampilPublik()
                ->with(['photos', 'facilities'])
                ->orderBy('nama')
                ->get();
        } catch (Throwable) {
            $loadError = true;
        }

        return view('public.catalog', compact('kos', 'rooms', 'loadError'));
    }

    public function show(Room $room): View
    {
        if (! $room->tampil_publik) {
            abort(404);
        }

        $room->load(['photos', 'facilities']);
        $kos = Kos::query()->first();

        return view('public.room', compact('room', 'kos'));
    }
}
