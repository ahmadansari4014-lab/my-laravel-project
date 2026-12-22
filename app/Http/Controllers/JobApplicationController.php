<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/** "Join our team" page and its application form. */
class JobApplicationController extends Controller
{
    private const EXPERIENCE = ['Just starting', 'Under 1 year', '1 to 3 years', 'More than 3 years'];

    public function show()
    {
        return view('join', ['roles' => $this->roles(), 'experience' => self::EXPERIENCE]);
    }

    public function send(Request $request)
    {
        $thanks = 'Thank you. We have your application and will email you if there is a role that fits.';

        // Hidden field that only bots fill in.
        if ($request->filled('website')) {
            return back()->with('success', $thanks);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'location' => 'required|string|max:255',
            'role' => ['required', Rule::in($this->roles())],
            'experience' => ['required', Rule::in(self::EXPERIENCE)],
            'link' => 'nullable|url:http,https|max:500',
            'about' => 'required|string|max:3000',
        ]);

        $details = implode("\n", [
            'Location: ' . $data['location'],
            'Best at: ' . $data['role'],
            'Experience: ' . $data['experience'],
            'Link: ' . ($data['link'] ?? 'Not provided'),
            '',
            $data['about'],
        ]);

        ContactSubmission::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'service' => 'Job application',
            'message' => $details,
        ]);

        // The application is already saved, so a mail problem must not look like a failure.
        try {
            Mail::raw("Name: {$data['name']}\nEmail: {$data['email']}\nPhone: " . ($data['phone'] ?? 'Not provided') . "\n{$details}", function ($mail) use ($data) {
                $mail->to(config('company.email'))
                    ->subject('Job application: ' . $data['role'])
                    ->replyTo($data['email']);
            });
        } catch (\Exception $e) {
            Log::error('Job application email failed after database save.', ['exception' => $e]);
        }

        return back()->with('success', $thanks);
    }

    private function roles(): array
    {
        return [...array_column(config('real-estate-services'), 'title'), 'Bookkeeping', 'Something else'];
    }
}
