<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    private function u(string $id, int $w = 900): string
    {
        return "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=75";
    }

    public function run(): void
    {
        foreach ([Slider::class, Service::class, Block::class, Destination::class, Package::class, GalleryItem::class, GalleryCategory::class, Testimonial::class, Faq::class, Post::class, Page::class] as $m) {
            $m::query()->delete();
        }

        /* ---------------- Settings ---------------- */
        Setting::put([
            'site_name' => 'Surendra Events',
            'tagline' => 'Plan • Decorate • Celebrate',
            'logo_text' => 'SE',
            'topbar_text' => 'Orchha, Jhansi • Weddings & Events Across India',
            'footer_about' => 'Creating royal, joyful and stress-free weddings & events across India. Your celebration, our passion.',
            'copyright' => 'Surendra Events, Orchha. All rights reserved.',
            'phone' => '919981655068',
            'phone_display' => '+91 99816 55068',
            'whatsapp' => '919981655068',
            'whatsapp_message' => "Hello, I'm interested in your wedding & event planning services.",
            'email' => 'surendrayadav3585@gmail.com',
            'address' => 'Serving Pan India',
            'hours' => 'Mon – Sun, 9:00 AM – 9:00 PM',
            'map_embed' => '',
            'instagram' => '#', 'facebook' => '#', 'youtube' => '#', 'pinterest' => '#',
            'hero_kicker' => 'Shubh Vivah • Shubh Aarambh',
            'hero_title' => 'We Craft',
            'hero_typed_words' => "Royal Weddings\nDestination Weddings\nDreamy Sangeets\nGrand Receptions\nMemorable Events",
            'hero_text' => "From the first Roka to the final Vidaai – India's trusted wedding & event planners creating unforgettable celebrations full of colour, tradition and luxury.",
            'services_title' => 'Our Premium Services',
            'services_text' => 'Everything you need for a perfect celebration – planned, designed and executed by experts.',
            'destinations_title' => 'Say "I Do" at India\'s Dreamiest Venues',
            'destinations_text' => 'Palaces, beaches, backwaters and the Himalayas – we take care of venues, travel, stay and every ritual so your family simply arrives and celebrates.',
            'packages_note' => 'Indicative starting prices – final quote depends on guests, city & venue.',
            'cta_kicker' => 'Ready to Celebrate?',
            'cta_title' => "Let's Plan Your Dream Wedding Together",
            'cta_text' => 'Get a free consultation and a customised quotation within 24 hours. Limited dates available for the upcoming wedding season!',
            'about_kicker' => 'About Us',
            'about_title' => 'Turning Your Dreams into Timeless Celebrations',
            'about_text' => "Surendra Events is a full-service wedding & event planning company that blends Indian traditions with modern luxury. Whether it's an intimate Haldi at home or a 1,000-guest royal wedding in Udaipur, our team handles every detail so you can simply enjoy the moment.\nFrom venue scouting, décor and catering to artist management, guest hospitality and photography – one team, one call, zero stress.",
            'experience_years' => '10+',
            'about_hero_text' => 'A passionate team of planners, designers and hospitality experts who have spent a decade turning family dreams into celebrations people remember for a lifetime.',
            'mission' => 'To make every family feel like a guest at their own celebration by handling every detail with care, creativity and complete transparency.',
            'vision' => "To be India's most loved wedding & event brand – known for flawless execution, honest pricing and celebrations rooted in tradition.",
            'values' => 'Respect for rituals, obsession with detail, honesty in pricing and warmth in hospitality – in every event, big or small.',
            'about_image_1' => $this->u('1722952934708-749c22eb2e58'),
            'about_image_2' => $this->u('1621801306185-8c0ccf9c8eb8', 700),
            'cta_image' => $this->u('1560117531-02eeab8e3593', 1600),
            'faq_image' => $this->u('1610173827043-9db50e0d8ef9', 800),
            'page_hero_image' => $this->u('1587271636175-90d58cdad458', 1920),
            'about_hero_image' => $this->u('1630526720753-aa4e71acf67d', 1920),
            'services_hero_image' => $this->u('1757589227072-0dd17af42433', 1920),
            'destinations_hero_image' => $this->u('1772127822514-682aeffcc0d3', 1920),
            'packages_hero_image' => $this->u('1772127822525-7eda37383b9f', 1920),
            'gallery_hero_image' => $this->u('1587271315307-eaebc181c749', 1920),
            'blog_hero_image' => $this->u('1769812343353-ae6ca1250bc2', 1920),
            'contact_hero_image' => $this->u('1587271407850-8d438ca9fdf2', 1920),
            'event_types' => "Wedding\nDestination Wedding\nEngagement / Roka\nHaldi / Mehndi / Sangeet\nBirthday / Anniversary\nCorporate Event\nOther",
            'budget_options' => "Under ₹3 Lakh\n₹3 – 8 Lakh\n₹8 – 20 Lakh\n₹20 Lakh+",
            'meta_title' => 'Surendra Events Orchha | Wedding & Event Planners – Plan • Decorate • Celebrate',
            'meta_description' => "Surendra Events – India's premium wedding & event planners. Destination weddings, decor, Haldi, Mehndi, Sangeet, catering, corporate events & more. Call +91 99816 55068.",
            'about_meta' => 'Meet the team behind Surendra Events – a decade of royal, joyful and stress-free weddings & events across India.',
        ]);

        /* ---------------- Hero slides ---------------- */
        foreach ([
            ['1587271407850-8d438ca9fdf2', 'Royal Indian wedding mandap at a fort'],
            ['1587271636175-90d58cdad458', 'Indian wedding stage decor'],
            ['1772127822525-7eda37383b9f', 'Illuminated floral arch at night'],
            ['1630526720753-aa4e71acf67d', 'Indian couple in traditional attire'],
        ] as $i => [$id, $alt]) {
            Slider::create(['image' => $this->u($id, 1920), 'title' => $alt, 'sort_order' => $i + 1]);
        }

        /* ---------------- Blocks ---------------- */
        $blocks = [
            'badge' => [
                ['10+ Years Experience', 'fa-solid fa-award'], ['1200+ Happy Couples', 'fa-solid fa-heart'], ['50+ Cities', 'fa-solid fa-map-location-dot'],
            ],
            'stat' => [
                ['Weddings Planned', 'fa-solid fa-ring', null, '1200+'], ['Events & Parties', 'fa-solid fa-champagne-glasses', null, '850+'],
                ['Cities Covered', 'fa-solid fa-city', null, '50+'], ['Client Satisfaction', 'fa-solid fa-star', null, '98%'],
            ],
            'check' => [
                ['Personal Wedding Manager'], ['Budget-Friendly Packages'], ['500+ Verified Vendors'], ['Destination Specialists'], ['Custom Theme Décor'], ['24×7 On-Ground Team'],
            ],
            'ritual' => [
                ['Roka & Sagai', 'fa-solid fa-handshake', 'Elegant engagement ceremonies with ring platforms & décor.'],
                ['Haldi', 'fa-solid fa-sun', 'Marigold-filled yellow setups, flower showers & fun props.'],
                ['Mehndi', 'fa-solid fa-hand-holding-heart', 'Boho lounges, expert artists, live music & chaat counters.'],
                ['Sangeet', 'fa-solid fa-microphone-lines', 'Stage, lights, sound, choreography & performances.'],
                ['Baraat', 'fa-solid fa-horse', 'Ghodi, vintage car, dhol, band baaja & fireworks entry.'],
                ['Pheras', 'fa-solid fa-fire', 'Traditional mandap, pandit ji arrangements & varmala.'],
                ['Reception', 'fa-solid fa-champagne-glasses', 'Grand stage, gourmet dinner & glamorous couple entry.'],
            ],
            'feature' => [
                ['Dedicated Planner', 'fa-solid fa-user-tie', 'One single point of contact who knows every detail of your event.'],
                ['Transparent Pricing', 'fa-solid fa-indian-rupee-sign', 'Clear quotations, no hidden charges, packages for every budget.'],
                ['Creative Themes', 'fa-solid fa-wand-magic-sparkles', 'Royal, floral, pastel, boho or traditional – décor designed just for you.'],
                ['Expert Team', 'fa-solid fa-people-group', 'Experienced planners, decorators, chefs & on-ground coordinators.'],
                ['On-Time Execution', 'fa-solid fa-clock', 'Detailed run-sheets so every function starts and ends on time.'],
                ['Stress-Free Family', 'fa-solid fa-shield-heart', 'We handle guests, vendors & logistics – your family enjoys the wedding.'],
            ],
            'step' => [
                ['Free Consultation', 'fa-solid fa-comments', 'Share your dates, city, guest count & dream vision.'],
                ['Plan & Design', 'fa-solid fa-pen-ruler', 'We create themes, budgets, moodboards & timelines.'],
                ['Book & Prepare', 'fa-solid fa-handshake-angle', 'Venue, vendors, artists & guest logistics locked in.'],
                ['Celebrate!', 'fa-solid fa-champagne-glasses', 'Our on-ground team executes while you enjoy every moment.'],
            ],
        ];
        foreach ($blocks as $type => $rows) {
            foreach ($rows as $i => $r) {
                Block::create(['type' => $type, 'title' => $r[0], 'icon' => $r[1] ?? null, 'description' => $r[2] ?? null, 'value' => $r[3] ?? null, 'sort_order' => $i + 1]);
            }
        }

        /* ---------------- Services ---------------- */
        $services = [
            ['Wedding Planning', 'fa-solid fa-ring', '1738225734899-30852be7e396', 'End-to-end planning from Roka to Vidaai with a dedicated wedding manager.',
                ['Budget planning & cost tracking', 'Venue scouting and booking', 'Vendor selection & negotiation', 'Function-wise run-sheets & timelines', 'RSVP & guest management', 'On-ground coordination on every day']],
            ['Destination Weddings', 'fa-solid fa-plane-departure', '1772127822562-a898d9f5733c', 'Palaces, beaches & hills – Udaipur, Jaipur, Goa, Kerala and beyond.',
                ['Palace, resort & beach venue booking', 'Guest travel – flights, trains & transfers', 'Hotel room blocks & welcome hampers', 'Local permissions & logistics', 'Curated experiences for guests', 'Complete décor & entertainment']],
            ['Décor & Theme Design', 'fa-solid fa-spa', '1757589227072-0dd17af42433', 'Mandap, stage, floral, lighting & entrance décor crafted around your theme.',
                ['Custom moodboards & 3D previews', 'Mandap & stage design', 'Fresh floral installations', 'Lighting, chandeliers & fairy-light canopies', 'Entrance, pathway & photo-booth décor', 'Table settings & centrepieces']],
            ['Haldi & Mehndi', 'fa-solid fa-hand-sparkles', '1681717166573-f71589207785', 'Vibrant pre-wedding setups, mehndi artists, dhol, photo booths & games.',
                ['Marigold & genda phool setups', 'Professional mehndi artists', 'Phoolon ki holi & flower showers', 'Dhol, folk singers & live music', 'Chaat counters & mocktail bars', 'Fun props, games & photo booths']],
            ['Sangeet & Entertainment', 'fa-solid fa-music', '1655459765544-39065b741a9e', 'Choreographers, DJs, live bands, anchors, celebrity & artist management.',
                ['Family dance choreography', 'Stage, LED wall, sound & lights', 'Top DJs and live bands', 'Anchors & emcees', 'Celebrity & artist bookings', 'Special effects – cold pyro, CO2, confetti']],
            ['Catering & Hospitality', 'fa-solid fa-utensils', '1525441273400-056e9c7517b3', 'Multi-cuisine menus, live counters, guest RSVP, hotel & travel management.',
                ['Custom multi-cuisine menus & tastings', 'Live counters & regional specialities', 'Welcome desk & hospitality team', 'Guest room allocation', 'Airport & station pick-ups', 'Bar & beverage management']],
            ['Corporate Events', 'fa-solid fa-briefcase', '1516450360452-9312f5e86fc7', 'Conferences, product launches, annual days, award nights & dealer meets.',
                ['Conferences & seminars', 'Product launches & brand activations', 'Annual days & award nights', 'Dealer meets & incentive trips', 'AV, staging & production', 'Delegate registration & management']],
            ['Birthdays & Anniversaries', 'fa-solid fa-cake-candles', '1569930784237-ea65a2f40a83', 'Theme birthdays, baby showers, anniversaries, engagements & kitty parties.',
                ['Theme birthday parties for kids & adults', 'Milestone anniversaries', 'Baby showers & godh bharai', 'Surprise proposals', 'Entertainers, magicians & games', 'Cakes, return gifts & décor']],
        ];
        foreach ($services as $i => [$title, $icon, $img, $short, $points]) {
            $list = '<ul>'.implode('', array_map(fn ($p) => "<li>{$p}</li>", $points)).'</ul>';
            Service::create([
                'title' => $title, 'slug' => Str::slug($title), 'icon' => $icon, 'image' => $this->u($img, 1200),
                'short_description' => $short,
                'meta_description' => "{$title} by Surendra Events – {$short}",
                'description' => "<h2>{$title} by Surendra Events</h2><p>{$short} Our experienced team brings together creativity, tradition and flawless coordination so that every moment feels effortless for you and your family.</p>"
                    ."<p>Every celebration is unique, so we begin with a detailed consultation to understand your vision, guest list, budget and the rituals that matter most. From there, we design a personalised plan and handle every detail end-to-end.</p>"
                    ."<h3>What's Included</h3>{$list}"
                    .'<h3>Why Families Trust Us</h3><p>With 10+ years of experience, 500+ verified vendors and a dedicated on-ground team, we make sure everything starts on time, looks stunning and stays within budget.</p>'
                    .'<blockquote>"Your celebration, our passion – we plan, you celebrate."</blockquote>',
                'sort_order' => $i + 1,
            ]);
        }

        /* ---------------- Destinations ---------------- */
        $destinations = [
            ['Udaipur & Jaipur', 'Royal Palaces • Forts', '1772127822514-682aeffcc0d3', 'big', 'Live a fairy tale in the City of Lakes and the Pink City – heritage palaces, lake-side mandaps and grand fort receptions.',
                ['Lake-side palace mandaps', 'Heritage havelis for pre-wedding functions', 'Royal elephant & horse baraat', 'Rajasthani folk performers & puppet shows']],
            ['Goa', 'Beach Weddings', '1523438885200-e635ba2c371e', 'normal', 'Sun, sand and sunset pheras – relaxed beach weddings with chic décor and unforgettable after-parties.',
                ['Sunset beach pheras', 'Beach-side Sangeet & cocktail nights', 'Boutique villas & 5-star resorts', 'Pool parties & brunches for guests']],
            ['Kerala', 'Backwaters', '1469371670807-013ccf25f16a', 'normal', 'Lush backwaters, coconut groves and serene resorts for a calm, nature-filled celebration.',
                ['Backwater resort venues', 'Houseboat experiences for guests', 'Traditional Kerala sadya', 'Kathakali & classical performances']],
            ['Rishikesh • Mussoorie • Jim Corbett', 'Hills & Resorts', '1735052712464-9d24b69be5f5', 'wide', 'Mountain views, Ganga aarti and luxury jungle resorts – perfect for intimate, soulful weddings close to Delhi NCR.',
                ['Riverside & hill-top venues', 'Ganga aarti blessings', 'Jungle safari for guests', 'Bonfire Sangeet nights']],
        ];
        foreach ($destinations as $i => [$name, $tag, $img, $layout, $short, $points]) {
            $list = '<ul>'.implode('', array_map(fn ($p) => "<li>{$p}</li>", $points)).'</ul>';
            Destination::create([
                'name' => $name, 'slug' => Str::slug($name), 'tagline' => $tag, 'image' => $this->u($img, 1200), 'layout' => $layout,
                'short_description' => $short,
                'description' => "<h2>Destination Weddings in {$name}</h2><p>{$short}</p><p>We take care of everything – venue selection, guest travel and stay, local vendors, permissions, décor and entertainment – so your family arrives as guests and leaves with memories for a lifetime.</p><h3>Highlights</h3>{$list}<h3>Best Season</h3><p>October to March offers the most pleasant weather. Popular dates sell out 8–12 months in advance, so we recommend booking early.</p>",
                'sort_order' => $i + 1,
            ]);
        }

        /* ---------------- Packages ---------------- */
        Package::create(['name' => 'Silver', 'subtitle' => 'Intimate weddings & functions', 'price' => '₹2.5 L', 'price_note' => '+ onwards', 'guests' => 'Up to 150 guests', 'sort_order' => 1,
            'features' => "Wedding planning & coordination\nStage & mandap décor\nHaldi & Mehndi setup\nDJ & sound system\nVendor management"]);
        Package::create(['name' => 'Gold', 'subtitle' => 'Complete wedding experience', 'price' => '₹7.5 L', 'price_note' => '+ onwards', 'guests' => 'Up to 400 guests', 'is_popular' => true, 'sort_order' => 2,
            'features' => "Everything in Silver\nTheme décor for all functions\nSangeet with choreographer\nCatering & guest hospitality\nPhotography & cinematography\nBaraat with dhol & ghodi"]);
        Package::create(['name' => 'Platinum', 'subtitle' => 'Royal & destination weddings', 'price' => '₹20 L', 'price_note' => '+ onwards', 'guests' => 'Unlimited scale', 'sort_order' => 3,
            'features' => "Everything in Gold\nPalace / resort venue booking\nCelebrity artist & anchor\nGuest travel, stay & welcome kits\nGrand fireworks & couple entry"]);

        /* ---------------- Gallery ---------------- */
        $cats = [];
        foreach (['wedding' => 'Wedding', 'haldi' => 'Haldi & Mehndi', 'decor' => 'Décor', 'party' => 'Parties'] as $i => $name) {
            $cats[$i] = GalleryCategory::create(['name' => $name, 'slug' => $i, 'sort_order' => count($cats) + 1])->id;
        }
        $gallery = [
            ['wedding', '1610173827043-9db50e0d8ef9', 'Newlywed couple'], ['haldi', '1681717075175-19feb7a6f664', 'Haldi ceremony'],
            ['decor', '1783188223242-07c15cabbf18', 'Wedding stage décor'], ['wedding', '1727430256509-0f897d6f4765', 'Ring exchange'],
            ['haldi', '1698460918119-7359a8a945a0', 'Mehndi ceremony'], ['party', '1492684223066-81342ee5ff30', 'Party with sparklers'],
            ['wedding', '1587271315307-eaebc181c749', 'Bride with jewellery'], ['decor', '1769812343353-ae6ca1250bc2', 'Candlelit reception table'],
            ['haldi', '1703044412297-166a93480d1f', 'Bride enjoying Haldi'], ['wedding', '1630526720753-aa4e71acf67d', 'Bride and groom'],
            ['decor', '1529636798458-92182e662485', 'Floral decoration'], ['party', '1699730185428-d11054059c7f', 'Birthday celebration'],
            ['wedding', '1722952934708-749c22eb2e58', 'Groom with garlands'], ['haldi', '1621801306185-8c0ccf9c8eb8', 'Bridal henna'],
            ['decor', '1772127822552-ce9ef537bdcf', 'Haldi décor'], ['party', '1527529482837-4698179dc6ce', 'DJ night'],
        ];
        foreach ($gallery as $i => [$c, $id, $title]) {
            GalleryItem::create(['gallery_category_id' => $cats[$c], 'image' => $this->u($id, 600), 'title' => $title, 'sort_order' => $i + 1]);
        }

        /* ---------------- Testimonials ---------------- */
        foreach ([
            ['Priya & Rohan', 'Udaipur Destination Wedding', "From Haldi to Reception, every function looked like a movie set. Our families didn't have to worry about a single thing. Truly the best decision we made!"],
            ['Ananya & Siddharth', 'Wedding in Delhi NCR', 'The Sangeet night was electric – choreography, lights, DJ, everything was perfect. Guests are still talking about the décor and food!'],
            ['Vikas Kumar', 'HR Head, Corporate Event', "They managed our company's annual meet for 600 people flawlessly. Professional team, on-time execution and great value for money."],
            ['Meera & Nikhil', 'Goa Beach Wedding', 'Our Goa beach wedding was a dream. Guest travel, hotel rooms, welcome hampers – everything was handled with so much care.'],
        ] as $i => [$name, $event, $msg]) {
            Testimonial::create(['name' => $name, 'event' => $event, 'message' => $msg, 'rating' => 5, 'sort_order' => $i + 1]);
        }

        /* ---------------- FAQs ---------------- */
        foreach ([
            ['How early should we book a wedding planner?', 'Ideally 6–12 months before the wedding, especially for peak season (Nov–Feb) and destination weddings. We also handle last-minute weddings in 4–8 weeks.'],
            ['Do you plan weddings outside our city?', 'Yes! We plan weddings and events across India – Udaipur, Jaipur, Goa, Kerala, Rishikesh, Delhi NCR, Mumbai, Lucknow and 50+ other cities.'],
            ['Can you work within our budget?', 'Absolutely. We customise every package based on your budget, guest count and priorities, with a transparent cost breakdown.'],
            ['Can we choose only décor or only one function?', 'Yes. You can book us for complete planning or for individual services like décor, Haldi/Mehndi, Sangeet, catering or a single event.'],
            ['What is the payment process?', 'A booking advance confirms your dates, and the balance is paid in milestones before the event. All payments come with proper invoices.'],
            ['Do you provide photography and videography?', 'Yes. We work with experienced candid photographers and cinematographers, including drone shoots, pre-wedding shoots and same-day edits.'],
            ['Will someone from your team be present on the wedding day?', 'Always. A dedicated wedding manager and an on-ground coordination team are present at every function to manage vendors, timings and guests.'],
        ] as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort_order' => $i + 1]);
        }

        /* ---------------- Blog ---------------- */
        $posts = [
            ['10 Haldi Décor Ideas That Will Make Your Ceremony Glow', 'Décor', '1772127822552-ce9ef537bdcf',
                'From marigold canopies to floral swings – fresh Haldi décor ideas for a bright, joyful and photo-perfect ceremony.',
                '<p>The Haldi ceremony is all about colour, laughter and blessings. Here are our favourite décor ideas to make it unforgettable.</p><h2>1. Marigold Canopy</h2><p>A ceiling of hanging genda phool strings creates a warm, golden glow and frames every photo beautifully.</p><h2>2. Floral Swing (Jhoola)</h2><p>A swing decorated with fresh flowers makes the perfect seat for the bride or groom.</p><h2>3. Urli Bowls with Floating Flowers</h2><p>Brass urlis filled with water, petals and diyas add a traditional touch at entrances.</p><h2>More Quick Ideas</h2><ul><li>Yellow & white drapes with pom-pom garlands</li><li>Phoolon ki holi with fresh petals</li><li>Bicycle or rickshaw props for photos</li><li>Custom neon signs with your hashtag</li><li>Low seating with colourful cushions</li><li>Mocktail and chaat counters in matching colours</li><li>Hand-painted welcome boards</li></ul><blockquote>Tip: Choose a morning slot – natural light makes Haldi photos look magical.</blockquote>'],
            ['The Ultimate Destination Wedding Checklist', 'Planning', '1772127822562-a898d9f5733c',
                'Planning a palace or beach wedding? Use this month-by-month checklist to stay stress-free from booking to bidaai.',
                '<p>Destination weddings need a little more planning – but the results are worth it. Here is the checklist our planners use.</p><h2>12 Months Before</h2><ol><li>Fix your budget and guest list</li><li>Shortlist destinations and visit venues</li><li>Book your venue and hotel room blocks</li></ol><h2>6–9 Months Before</h2><ol><li>Send save-the-dates</li><li>Lock photographers, décor and entertainment</li><li>Plan guest travel and transfers</li></ol><h2>1–3 Months Before</h2><ol><li>Finalise menus after tasting</li><li>Prepare welcome hampers and itineraries</li><li>Share run-sheets with all vendors</li></ol><blockquote>Our team handles every item on this list for you – you just say yes to the dress!</blockquote>'],
            ['How to Plan a Sangeet Night Your Guests Will Never Forget', 'Entertainment', '1655459765544-39065b741a9e',
                'Choreography, stage, lighting and surprise acts – everything you need for a show-stopping Sangeet.',
                '<p>The Sangeet is the most fun night of the wedding. Here is how to make it spectacular.</p><h2>Start Choreography Early</h2><p>Begin rehearsals 4–6 weeks in advance so that family members feel confident on stage.</p><h2>Invest in Stage & Lighting</h2><p>An LED wall, moving-head lights and good sound turn family performances into a real show.</p><h2>Plan a Flow</h2><ul><li>Open with a grand couple entry</li><li>Alternate family dances with DJ breaks</li><li>Keep a surprise act for the end</li><li>Close with an open dance floor</li></ul><p>And do not forget the food – live counters keep the energy high all night.</p>'],
        ];
        foreach ($posts as $i => [$title, $cat, $img, $excerpt, $body]) {
            Post::create(['title' => $title, 'slug' => Str::slug($title), 'category' => $cat, 'image' => $this->u($img, 1200), 'excerpt' => $excerpt,
                'body' => $body, 'author' => 'Team Surendra Events', 'published_at' => now()->subDays(($i + 1) * 9)->toDateString(), 'meta_description' => $excerpt]);
        }

        /* ---------------- Custom pages ---------------- */
        Page::create(['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'subtitle' => 'How we collect, use and protect your information.', 'sort_order' => 1,
            'content' => '<h2>Information We Collect</h2><p>When you submit an enquiry we collect your name, phone number, email address and event details so that we can contact you and prepare a quotation.</p><h2>How We Use It</h2><ul><li>To respond to your enquiry and plan your event</li><li>To share quotations, updates and invoices</li><li>To improve our services</li></ul><h2>Sharing</h2><p>We never sell your data. Details are shared only with vendors directly involved in your event, with your consent.</p><h2>Contact</h2><p>For any privacy questions, write to us at surendrayadav3585@gmail.com.</p>']);
        Page::create(['title' => 'Terms & Conditions', 'slug' => 'terms-and-conditions', 'subtitle' => 'Please read these terms before booking our services.', 'sort_order' => 2,
            'content' => '<h2>Bookings</h2><p>Dates are confirmed only after receipt of the booking advance and a signed agreement.</p><h2>Payments</h2><p>The balance amount is payable in milestones as per the agreed schedule, before the event date.</p><h2>Cancellations</h2><p>Cancellation charges depend on the notice period and vendor commitments already made. Details are shared in your agreement.</p><h2>Changes</h2><p>Changes in guest count, venue or scope may change the final quotation.</p>']);
    }
}
