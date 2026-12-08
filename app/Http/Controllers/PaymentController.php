<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::query()
            ->with(['occupancy.tenant', 'occupancy.room'])
            ->latest('jatuh_tempo')
            ->paginate(15);

        return view('payments.index', compact('invoices'));
    }
}
