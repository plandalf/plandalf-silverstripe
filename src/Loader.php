<?php

namespace Plandalf\Silverstripe;

use SilverStripe\Control\HTTPRequest;
use SilverStripe\Control\Middleware\HTTPMiddleware;
use SilverStripe\SiteConfig\SiteConfig;

class Loader implements HTTPMiddleware
{
    public function process(HTTPRequest $request, callable $delegate)
    {
        $response = $delegate($request);
        $body = (string)$response->getBody();
        // Inspect the completed page so cached fragments need no side effects.
        if ($response->getStatusCode() !== 200 || !str_contains($body, '</body>')
            || !str_starts_with((string)$response->getHeader('Content-Type'), 'text/html')
            || preg_match('~^admin(/|$)~', $request->getURL())
        ) {
            return $response;
        }
        // Remove empty paragraph wrappers around standalone rich-text shortcodes.
        if (str_contains($body, 'data-plandalf-')) {
            $body = preg_replace(
                '~<p>\s*(<div (?:style="text-align: \w+"><button [^>]*data-plandalf-present="[^"]+"'
                . '[^>]*>[^<]*</button>|[^>]*data-plandalf-(?:promo|mount)="[^"]+"[^>]*>)</div>)\s*</p>~',
                '$1',
                $body
            ) ?? $body;
            $response->setBody($body);
        }
        $config = SiteConfig::current_site_config();
        $host = $config->PlandalfHost;
        if (Markup::host($host) && !str_contains($body, '/js/plandalf-sdk.js')
            && ($config->PlandalfAll || preg_match('/<(button|div)\s[^>]*data-plandalf-(present|mount|promo)=/', $body))
        ) {
            $script = "<script async src=\"https://$host/js/plandalf-sdk.js\"></script>";
            $response->setBody(substr_replace($body, $script, strrpos($body, '</body>'), 0));
        }
        return $response;
    }
}
