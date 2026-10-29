<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class SeoController extends Controller
{
    public function sitemap()
    {
        $xml = \Illuminate\Support\Facades\Cache::remember('seo.sitemap.xml', 3600, function () {
            $base = rtrim((string) config('app.url'), '/');
            $urls = [];
            $add = function (string $path, $lastmod = null) use (&$urls, $base) {
                $urls[] = ['loc' => $base . $path, 'lastmod' => $lastmod ? $lastmod->toAtomString() : null];
            };

            foreach (['home', 'about', 'doctors.index', 'specialties.index', 'jobs.index', 'faq', 'contact.index'] as $name) {
                $add(route($name, [], false));
            }

            foreach (\App\Models\Doctor::query()->active()->doctors()->get() as $d) {
                $add(route('doctors.show', $d->id, false), $d->updated_at ?? $d->created_at);
            }

            $specialties = \App\Models\Specialties::query()
                ->whereNotNull('slug')->where('slug', '!=', '')
                ->whereHas('doctors', fn ($q) => $q->active()->doctors())
                ->get();
            foreach ($specialties as $s) {
                $add(route('specialties.show', $s->slug, false), $s->updated_at);
            }

            foreach (\App\Models\Job::query()->active()->get() as $j) {
                $add(route('jobs.show', $j->id, false), $j->updated_at);
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            foreach ($urls as $u) {
                $out .= "  <url>\n    <loc>" . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
                if ($u['lastmod']) {
                    $out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
                }
                $out .= "  </url>\n";
            }

            return $out . "</urlset>\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
    public function robots()
    {
        $base = rtrim((string) config('app.url'), '/');

        $lines = [
            'User-agent: *',
            'Content-Signal: search=yes, ai-input=yes, ai-train=no',
            'Disallow: /admin/',
            'Disallow: /clinic/',
            'Disallow: /doctor/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /forgot-password',
            'Disallow: /reset-password',
            'Disallow: /confirm-password',
            'Disallow: /verify-email',
            'Disallow: /profile',
            '',
            'Sitemap: ' . $base . '/sitemap.xml',
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
