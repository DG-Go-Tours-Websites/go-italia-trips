<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Newsletter sign-up (separate from enquiries: only an email address). */
class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $back = redirect()->to(url()->previous().'#newsletter');
        if (filled($request->input('contact_url'))) {   // honeypot: pretend success
            return $back->with('subscribed', true);
        }
        $data = $request->validateWithBag('newsletter', ['email' => ['required', 'email', 'max:190']]);
        DB::table('newsletter_subscribers')->insertOrIgnore([
            'email' => mb_strtolower($data['email']), 'page_url' => mb_substr((string) url()->previous(), 0, 500),
            'ip_address' => $request->ip(), 'created_at' => now(), 'updated_at' => now(),
        ]);

        return $back->with('subscribed', true);
    }

    /** Admin only: download the list. */
    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'signed_up', 'page']);
            foreach (DB::table('newsletter_subscribers')->orderBy('id')->cursor() as $r) {
                fputcsv($out, [ltrim($r->email, '=+-@'), $r->created_at, $r->page_url]);
            }
            fclose($out);
        }, 'subscribers.csv', ['Content-Type' => 'text/csv']);
    }
}
