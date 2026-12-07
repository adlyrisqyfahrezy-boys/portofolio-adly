<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact', [
            'formRenderedAt' => now()->timestamp,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Anti-spam honeypot: bots fill hidden 'website' field
        if (filled($request->input('website'))) {
            return redirect()
                ->route('contact.index')
                ->with('contact_success', 'Terima kasih, pesan Anda telah diterima.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter agar dapat kami tindak lanjuti.',
        ]);

        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        $admins = User::all();
        if ($admins->isNotEmpty()) {
            Notification::make()
                ->title('Pesan kontak baru dari '.$contactMessage->name)
                ->body($contactMessage->subject ? 'Subjek: '.$contactMessage->subject : str($contactMessage->message)->limit(100))
                ->info()
                ->sendToDatabase($admins);
        }

        return redirect()
            ->route('contact.index')
            ->with('contact_success', 'Pesan Anda telah tersimpan dan diteruskan ke admin sekolah. Terima kasih telah menghubungi kami.');
    }
}
