<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings');
    }

    public function update(Request $request, Site $site)
    {
        $data = $request->validate([
            // International format: tel: and WhatsApp links are built from the digits.
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+[\d\s()-]{8,}$/'],
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^\+[\d\s()-]{8,}$/'],
            'email' => ['required', 'email', 'max:190'],
            'notify_email' => ['required', 'email', 'max:190'],
            'office_address' => ['required', 'string', 'max:190'],
            'factory_address' => ['required', 'string', 'max:190'],
            'catalogue' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'phone.regex' => 'Start with the country code, for example +94 75 083 2859.',
            'whatsapp.regex' => 'Start with the country code, for example +94 71 694 3886.',
        ]);
        unset($data['catalogue']);
        $data['send_acknowledgement'] = $request->boolean('send_acknowledgement') ? '1' : '0';

        if ($request->hasFile('catalogue')) {
            $old = $site->get('catalogue_path');
            $name = 'Supra-Product-Catalogue-'.Str::lower(Str::random(6)).'.pdf';
            $request->file('catalogue')->move(public_path('uploads/docs'), $name);
            $data['catalogue_path'] = 'uploads/docs/'.$name;
            if (str_starts_with($old, 'uploads/docs/')) {
                File::delete(public_path($old));
            }
        }
        $site->save($data);

        return back()->with('status', 'Settings saved.');
    }

    public function testMail(Site $site)
    {
        try {
            Mail::raw('This is a test from the Supra admin panel. Quote notifications will arrive at this address.', function ($m) use ($site) {
                $m->to($site->get('notify_email'))->subject('Supra website: test email');
            });
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors(['mail' => 'The test email failed: '.Str::limit($e->getMessage(), 300)]);
        }

        return back()->with('status', 'Test email sent to '.$site->get('notify_email').'.');
    }
}
