<?php

namespace App\Http\Controllers;

class SitemapController extends Controller
{
    /** XML sitemap listing every public page, for Google Search Console. */
    public function index()
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('services'), 'priority' => '0.9'],
            ['loc' => route('how-we-grow'), 'priority' => '0.8'],
            ['loc' => route('blog'), 'priority' => '0.7'],
            ['loc' => route('es.home'), 'priority' => '0.6'],
            ['loc' => route('es.contact'), 'priority' => '0.5'],
            ['loc' => route('free-plan'), 'priority' => '0.7'],
            ['loc' => route('pricing'), 'priority' => '0.8'],
            ['loc' => route('inside'), 'priority' => '0.7'],
            ['loc' => route('case-studies'), 'priority' => '0.7'],
            ['loc' => route('video-portfolio'), 'priority' => '0.8'],
        ];

        foreach (array_keys(config('real-estate-services')) as $slug) {
            $urls[] = ['loc' => route('services.show', $slug), 'priority' => '0.8'];
        }

        foreach (array_keys(config('client-types')) as $slug) {
            $urls[] = ['loc' => route('for', $slug), 'priority' => '0.8'];
        }

        $urls[] = ['loc' => route('all-states'), 'priority' => '0.9'];
        foreach (array_keys(config('states')) as $slug) {
            $urls[] = ['loc' => route('city', $slug), 'priority' => '0.8'];
        }

        foreach (array_keys(config('cities')) as $slug) {
            $urls[] = ['loc' => route('city', $slug), 'priority' => '0.7'];
        }

        foreach (array_filter(['sample-work', 'join', config('site.referral.reward') ? 'referral' : null]) as $name) {
            $urls[] = ['loc' => route($name), 'priority' => '0.7'];
        }

        foreach (config('blog') as $slug => $post) {
            $urls[] = ['loc' => route('blog.show', $slug), 'priority' => '0.6', 'lastmod' => $post['date']];
        }

        foreach (['about', 'contact', 'reviews', 'security'] as $name) {
            $urls[] = ['loc' => route($name), 'priority' => '0.6'];
        }

        foreach (['privacy', 'terms', 'sms-terms'] as $name) {
            $urls[] = ['loc' => route($name), 'priority' => '0.3'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= '  <url><loc>' . e($url['loc']) . '</loc>'
                . (isset($url['lastmod']) ? '<lastmod>' . $url['lastmod'] . '</lastmod>' : '') . '<priority>' . $url['priority'] . '</priority></url>' . "\n";
        }
        $xml .= '</urlset>' . "\n";

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
