<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Read a site setting (cached). */
    function setting(string $key, $default = null)
    {
        return Setting::val($key, $default);
    }
}

if (! function_exists('img_url')) {
    /** Resolve an image value that may be a full URL or a path on the public disk. */
    function img_url(?string $path, ?int $width = null): ?string
    {
        if (! $path) {
            return null;
        }
        if (preg_match('#^(https?:)?//#', $path)) {
            if ($width && str_contains($path, 'images.unsplash.com')) {
                $path = preg_replace('/([?&])w=\d+/', '${1}w='.$width, $path);
            }

            return $path;
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('wa_link')) {
    /** WhatsApp click-to-chat link with optional prefilled text. */
    function wa_link(?string $text = null): string
    {
        $num = preg_replace('/\D/', '', setting('whatsapp', '916393737192'));

        return 'https://wa.me/'.$num.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('tel_link')) {
    function tel_link(): string
    {
        return 'tel:+'.preg_replace('/\D/', '', setting('phone', '916393737192'));
    }
}

if (! function_exists('lines')) {
    /** Split a multi-line setting into a clean array. */
    function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));
    }
}
