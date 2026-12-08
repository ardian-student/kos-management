<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $kos = Kos::query()->firstOrCreate(
            ['owner_id' => Auth::id()],
            ['nama' => ''],
        );

        return view('settings.edit', compact('kos'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'whatsapp_number' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s().-]+$/'],
            'aturan_kos' => ['nullable', 'string', 'max:2000'],
            'peta_url' => ['nullable', 'url', 'max:500'],
        ]);

        $normalized = normalize_whatsapp($validated['whatsapp_number'] ?? null);

        if (($validated['whatsapp_number'] ?? '') !== '' && $normalized === null) {
            return back()
                ->withInput()
                ->withErrors(['whatsapp_number' => 'Nomor WhatsApp tidak valid.']);
        }

        $validated['whatsapp_number'] = $normalized;

        $kos = Kos::query()->firstOrCreate(
            ['owner_id' => Auth::id()],
            ['nama' => ''],
        );

        $kos->update($validated);

        return redirect()
            ->route('pengaturan.edit')
            ->with('status', 'Profil kos disimpan.');
    }
}
