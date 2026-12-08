<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::query()
            ->with(['activeOccupancy.room'])
            ->orderBy('nama')
            ->paginate(15);

        return view('tenants.index', compact('tenants'));
    }
}
