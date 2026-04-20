<?php

namespace App\Http\Controllers;

use App\Models\WaitlistEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WaitlistController extends Controller
{
    public function landing()
    {
        return view('landing', [
            'waitlistCount' => WaitlistEntry::count(),
        ]);
    }

    public function store(Request $request)
    {
        // Simple rate limit: 5 submissions per minute per IP
        $key = 'waitlist:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()
                ->withErrors(['email' => 'Too many attempts. Please try again in a minute.'])
                ->withInput();
        }
        RateLimiter::hit($key, 60);

        // Honeypot
        if ($request->filled('website')) {
            return back()->with('status', 'success');
        }

        $data = $request->validate([
            'email'      => ['required', 'email:rfc', 'max:200'],
            'store_type' => ['nullable', 'string', 'max:80'],
            'country'    => ['nullable', 'string', 'max:80'],
            'role'       => ['nullable', 'string', 'max:80'],
        ]);

        $email = strtolower(trim($data['email']));

        WaitlistEntry::firstOrCreate(
            ['email' => $email],
            [
                'store_type' => $data['store_type'] ?? null,
                'country'    => $data['country'] ?? null,
                'role'       => $data['role'] ?? null,
                'referrer'   => substr((string) $request->headers->get('referer'), 0, 500) ?: null,
                'user_agent' => substr((string) $request->userAgent(), 0, 500) ?: null,
                'ip'         => $request->ip(),
            ]
        );

        return redirect()
            ->route('landing')
            ->with('status', 'success')
            ->with('email', $email);
    }

    public function adminIndex(Request $request)
    {
        $this->checkAdmin($request);

        $entries = WaitlistEntry::orderByDesc('id')->paginate(100);

        return view('admin', [
            'entries' => $entries,
            'total'   => WaitlistEntry::count(),
            'key'     => $request->query('key', ''),
        ]);
    }

    public function adminCsv(Request $request): StreamedResponse
    {
        $this->checkAdmin($request);

        $filename = 'recircle-waitlist-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['id', 'email', 'store_type', 'country', 'role', 'referrer', 'ip', 'created_at']);
            WaitlistEntry::orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->id,
                        $r->email,
                        $r->store_type,
                        $r->country,
                        $r->role,
                        $r->referrer,
                        $r->ip,
                        optional($r->created_at)->toIso8601String(),
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function checkAdmin(Request $request): void
    {
        $expected = (string) config('recircle.admin_key');
        $provided = (string) $request->query('key', $request->header('X-Admin-Key', ''));
        if ($expected === '' || !hash_equals($expected, $provided)) {
            abort(401, 'Invalid admin key');
        }
    }
}
