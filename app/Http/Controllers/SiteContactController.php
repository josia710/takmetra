<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SiteContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        if (filled($request->input('company_website'))) {
            return back()->with('status', 'Thank you — your message has been received. We will reply within two working days.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organisation' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'interest' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'consent' => ['accepted'],
        ]);

        Log::info('Takmetra contact enquiry', $data);

        try {
            Mail::raw(
                "Name: {$data['name']}\nOrganisation: ".($data['organisation'] ?? '—')."\nEmail: {$data['email']}\nPhone: ".($data['phone'] ?? '—')."\nInterest: {$data['interest']}\n\n{$data['message']}",
                function ($message) use ($data): void {
                    $message->to('info@takmetra.com')
                        ->replyTo($data['email'], $data['name'])
                        ->subject('Takmetra contact: '.$data['interest']);
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Takmetra contact mail failed: '.$e->getMessage());
        }

        return back()->with('status', 'Thank you — your message has been received. We will reply within two working days.');
    }
}
