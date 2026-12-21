<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /** Tab => [icon, fields[key => [label, type, help?]]] */
    public static function groups(): array
    {
        return [
            'General' => ['fa-solid fa-sliders', [
                'site_name' => ['Site Name', 'text'],
                'tagline' => ['Tagline (under logo)', 'text'],
                'logo_text' => ['Logo Initials', 'text', 'Two letters shown in the round logo, e.g. SU'],
                'topbar_text' => ['Top Bar Text', 'text'],
                'footer_about' => ['Footer About Text', 'textarea'],
                'copyright' => ['Copyright Line', 'text'],
            ]],
            'Contact & Social' => ['fa-solid fa-address-book', [
                'phone' => ['Phone (digits with country code)', 'text', 'Used for call links, e.g. 919981655068'],
                'phone_display' => ['Phone (display format)', 'text', 'e.g. +91 99816 55068'],
                'whatsapp' => ['WhatsApp Number', 'text', 'Digits with country code, e.g. 919981655068'],
                'whatsapp_message' => ['Default WhatsApp Message', 'text'],
                'email' => ['Email', 'text'],
                'address' => ['Address', 'text'],
                'hours' => ['Working Hours', 'text'],
                'map_embed' => ['Google Map Embed URL', 'text', 'Only the src="..." URL from Google Maps → Share → Embed'],
                'instagram' => ['Instagram URL', 'text'],
                'facebook' => ['Facebook URL', 'text'],
                'youtube' => ['YouTube URL', 'text'],
                'pinterest' => ['Pinterest URL', 'text'],
            ]],
            'Home Page' => ['fa-solid fa-house', [
                'hero_kicker' => ['Hero Small Heading', 'text'],
                'hero_title' => ['Hero Title (before typed words)', 'text'],
                'hero_typed_words' => ['Hero Typed Words', 'lines', 'One phrase per line – they rotate with a typing effect.'],
                'hero_text' => ['Hero Paragraph', 'textarea'],
                'services_title' => ['Services Section Title', 'text'],
                'services_text' => ['Services Section Text', 'textarea'],
                'destinations_title' => ['Destinations Section Title', 'text'],
                'destinations_text' => ['Destinations Page Intro', 'textarea'],
                'packages_note' => ['Packages Note', 'text'],
                'videos_kicker' => ['Videos Small Heading', 'text'],
                'videos_title' => ['Videos Section Title', 'text'],
                'videos_text' => ['Videos Section Text', 'textarea'],
                'cta_kicker' => ['CTA Small Heading', 'text'],
                'cta_title' => ['CTA Title', 'text'],
                'cta_text' => ['CTA Text', 'textarea'],
            ]],
            'About' => ['fa-solid fa-circle-info', [
                'about_kicker' => ['About Small Heading', 'text'],
                'about_title' => ['About Title', 'text'],
                'about_text' => ['About Text', 'lines', 'Each line becomes a paragraph.'],
                'experience_years' => ['Experience Badge', 'text', 'e.g. 10+'],
                'about_hero_text' => ['About Page Banner Text', 'textarea'],
                'mission' => ['Our Mission', 'textarea'],
                'vision' => ['Our Vision', 'textarea'],
                'values' => ['Our Values', 'textarea'],
            ]],
            'Images' => ['fa-solid fa-image', [
                'about_image_1' => ['About Image (large arch)', 'image'],
                'about_image_2' => ['About Image (small)', 'image'],
                'cta_image' => ['CTA Band Background', 'image'],
                'faq_image' => ['FAQ Image', 'image'],
                'page_hero_image' => ['Default Page Banner', 'image'],
                'about_hero_image' => ['About Page Banner', 'image'],
                'services_hero_image' => ['Services Page Banner', 'image'],
                'destinations_hero_image' => ['Destinations Page Banner', 'image'],
                'packages_hero_image' => ['Packages Page Banner', 'image'],
                'gallery_hero_image' => ['Gallery Page Banner', 'image'],
                'blog_hero_image' => ['Blog Page Banner', 'image'],
                'contact_hero_image' => ['Contact Page Banner', 'image'],
            ]],
            'Enquiry Form' => ['fa-solid fa-envelope-open-text', [
                'event_types' => ['Event Type Options', 'lines', 'One option per line.'],
                'budget_options' => ['Budget Options', 'lines', 'One option per line.'],
            ]],
            'SEO' => ['fa-solid fa-magnifying-glass-chart', [
                'meta_title' => ['Home Page Title', 'text'],
                'meta_description' => ['Default Meta Description', 'textarea'],
                'about_meta' => ['About Page Meta Description', 'textarea'],
            ]],
        ];
    }

    public function edit()
    {
        return view('admin.settings', ['groups' => self::groups(), 'values' => Setting::all_cached()]);
    }

    public function update(Request $request)
    {
        $values = [];
        $current = Setting::all_cached();
        foreach (self::groups() as [$icon, $fields]) {
            foreach ($fields as $key => [$label, $type]) {
                if ($type === 'image') {
                    $request->validate([$key.'_file' => 'nullable|image|max:5120']);
                    $old = $current[$key] ?? null;
                    if ($request->hasFile($key.'_file')) {
                        $this->deleteFile($old);
                        $values[$key] = $request->file($key.'_file')->store('uploads/settings', 'public');
                    } elseif ($request->has($key.'_url')) {
                        $new = trim((string) $request->input($key.'_url'));
                        if ($new !== (string) $old) {
                            $this->deleteFile($old);
                        }
                        $values[$key] = $new;
                    }
                } elseif ($request->has($key)) {
                    $values[$key] = trim((string) $request->input($key));
                }
            }
        }
        Setting::put($values);

        return back()->with('success', 'Settings saved.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path && ! preg_match('#^(https?:)?//#', $path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
