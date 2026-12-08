<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Models\Invoice;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kos = Kos::query()->first();

        $totalRooms = Room::query()->count();
        $occupiedRooms = Room::query()->where('status', RoomStatus::Terisi->value)->count();
        $availableRooms = Room::query()->where('status', RoomStatus::Tersedia->value)->count();
        $unpaidInvoices = Invoice::query()
            ->whereIn('status', ['belum_bayar', 'sebagian', 'menunggak'])
            ->where('periode', now()->format('Y-m'))
            ->count();

        return view('dashboard', compact('kos', 'totalRooms', 'occupiedRooms', 'availableRooms', 'unpaidInvoices'));
    }
}
