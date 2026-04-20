@php
    $countries = [
        '' => 'Country (optional)',
        'DE' => 'Germany', 'FR' => 'France', 'IT' => 'Italy', 'ES' => 'Spain',
        'NL' => 'Netherlands', 'BE' => 'Belgium', 'AT' => 'Austria', 'PL' => 'Poland',
        'SE' => 'Sweden', 'DK' => 'Denmark', 'FI' => 'Finland', 'IE' => 'Ireland',
        'PT' => 'Portugal', 'GB' => 'United Kingdom', 'US' => 'United States',
        'CA' => 'Canada', 'AU' => 'Australia', 'PK' => 'Pakistan', 'IN' => 'India',
        'AE' => 'UAE', 'OTHER' => 'Other',
    ];
    $storeTypes = [
        '' => 'What will you sell?',
        'electronics' => 'Refurbished electronics (phones, laptops)',
        'fashion' => 'Pre-owned fashion / luxury',
        'furniture' => 'Refurbished furniture / appliances',
        'cameras' => 'Pre-owned cameras / instruments',
        'bikes' => 'Refurbished bikes / e-bikes',
        'other' => 'Something else circular',
        'agency' => "I'm an agency / developer",
    ];
    $roles = [
        '' => 'Your role (optional)',
        'founder' => 'Founder / owner',
        'operator' => 'Operations / store manager',
        'dev' => 'Developer',
        'agency' => 'Agency / freelancer',
        'other' => 'Other',
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ReCircle — the first Shopify theme built for refurbished, pre-owned and circular commerce. EU Digital Product Passport ready. Join the waitlist.">
    <meta name="theme-color" content="#0F4D3A">
    <title>ReCircle — The Shopify theme for refurbished & circular commerce</title>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: { 50:'#EEF7F2',100:'#D6ECDF',200:'#A8D6BA',300:'#78BE96',400:'#4DA478',500:'#2E8659',600:'#1E6B46',700:'#0F4D3A',800:'#0B3A2C',900:'#07261D' },
                        amber: { 500:'#F5A623' }
                    },
                    fontFamily: {
                        display: ['Inter', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', system-ui, sans-serif; }
        .bg-grid { background-image: radial-gradient(circle at 1px 1px, rgba(15,77,58,0.08) 1px, transparent 0); background-size: 24px 24px; }
        .fade-in { animation: fadeIn 0.4s ease-out both; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    </style>
</head>
<body class="bg-white text-forest-900 antialiased">

<header class="border-b border-forest-100 bg-white/90 backdrop-blur sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between">
        <a href="#" class="flex items-center gap-2 font-bold text-forest-700 text-lg">
            <span class="inline-flex w-8 h-8 rounded-full bg-forest-700 text-white items-center justify-center text-sm">↺</span>
            ReCircle
        </a>
        <nav class="hidden md:flex items-center gap-7 text-sm text-forest-800">
            <a href="#features" class="hover:text-forest-600">Features</a>
            <a href="#compliance" class="hover:text-forest-600">EU compliance</a>
            <a href="#market" class="hover:text-forest-600">Market</a>
            <a href="#faq" class="hover:text-forest-600">FAQ</a>
        </nav>
        <a href="#waitlist" class="inline-flex items-center rounded-full bg-forest-700 hover:bg-forest-600 text-white text-sm font-semibold px-4 py-2">
            Join waitlist
        </a>
    </div>
</header>

<!-- HERO -->
<section class="relative overflow-hidden bg-grid">
    <div class="max-w-6xl mx-auto px-5 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <div class="inline-flex items-center gap-2 bg-forest-50 text-forest-700 rounded-full px-3 py-1 text-xs font-semibold mb-5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                Launching 2026 · Join early, lock lifetime pricing
            </div>
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">
                The first Shopify theme built for
                <span class="text-forest-700">refurbished &amp; circular commerce.</span>
            </h1>
            <p class="mt-5 text-lg text-forest-800/80 max-w-xl">
                Condition grading, trade-in calculator, EU Digital Product Passport,
                repairability score, CO₂ saved counter — out of the box. No 6 apps. No compliance panic.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="#waitlist" class="inline-flex justify-center items-center rounded-lg bg-forest-700 hover:bg-forest-600 text-white font-semibold px-6 py-3">
                    Get early access
                </a>
                <a href="#features" class="inline-flex justify-center items-center rounded-lg border border-forest-200 hover:border-forest-400 text-forest-800 font-semibold px-6 py-3">
                    See what's inside →
                </a>
            </div>

            <div class="mt-8 flex items-center gap-6 text-sm text-forest-700/80">
                <div class="flex items-center gap-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-forest-500"></span>
                    <strong class="text-forest-900">{{ number_format($waitlistCount) }}</strong>
                    merchants &amp; developers on the waitlist
                </div>
            </div>
        </div>

        <!-- Product mockup -->
        <div class="relative">
            <div class="absolute -inset-6 bg-forest-100/50 rounded-3xl blur-2xl"></div>
            <div class="relative rounded-2xl bg-white shadow-xl border border-forest-100 overflow-hidden">
                <div class="flex items-center gap-1.5 px-4 py-3 border-b border-forest-100 bg-forest-50/60">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-300"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-300"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-forest-300"></span>
                    <span class="ml-3 text-xs text-forest-700/70 font-mono">recircle-store.myshopify.com</span>
                </div>
                <div class="p-5">
                    <div class="grid grid-cols-5 gap-4">
                        <div class="col-span-2 rounded-xl bg-forest-50 aspect-[3/4] flex items-center justify-center text-5xl">📱</div>
                        <div class="col-span-3">
                            <div class="text-xs font-semibold tracking-widest text-forest-600 uppercase">Apple · Refurbished</div>
                            <h3 class="text-lg font-bold mt-1">iPhone 14 Pro — 128 GB</h3>
                            <div class="mt-2 flex items-center gap-2">
                                <span class="inline-flex items-center text-xs font-bold bg-forest-700 text-white rounded-full px-2.5 py-1">Grade A · Like new</span>
                                <span class="inline-flex items-center text-xs font-semibold bg-amber-500/15 text-amber-500 rounded-full px-2.5 py-1">Repair score 8.5/10</span>
                            </div>
                            <div class="mt-4 flex items-end gap-3">
                                <div class="text-2xl font-extrabold">€ 649</div>
                                <div class="text-sm text-forest-700/60 line-through">€ 1,199 new</div>
                            </div>
                            <div class="text-xs text-forest-700/70 mt-0.5">Lowest price in 30 days: €659 · 14-day returns · 12-month warranty</div>
                            <div class="mt-4 rounded-lg border border-forest-100 p-3 text-xs">
                                <div class="flex items-center gap-2 text-forest-700 font-semibold">
                                    <span>🌱</span> Saves 58&nbsp;kg CO₂e vs buying new
                                </div>
                                <div class="text-forest-700/60 mt-1">Digital Product Passport attached · materials, origin, repair history</div>
                            </div>
                            <button class="mt-4 w-full bg-forest-700 hover:bg-forest-600 text-white rounded-lg py-2.5 text-sm font-semibold">Add to cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MARKET PROOF -->
<section id="market" class="border-y border-forest-100 bg-forest-50/40">
    <div class="max-w-6xl mx-auto px-5 py-14">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-forest-700">$3.5B</div>
                <div class="text-sm text-forest-800/80 mt-1">Back Market 2025 GMV · +32% YoY</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-forest-700">€10.8B</div>
                <div class="text-sm text-forest-800/80 mt-1">Vinted 2025 GMV · +47% YoY</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-forest-700">0</div>
                <div class="text-sm text-forest-800/80 mt-1">Shopify themes purpose-built for refurbished</div>
            </div>
            <div>
                <div class="text-3xl md:text-4xl font-extrabold text-forest-700">2026</div>
                <div class="text-sm text-forest-800/80 mt-1">EU Digital Product Passport mandate begins</div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" class="max-w-6xl mx-auto px-5 py-20">
    <div class="max-w-2xl mb-12">
        <div class="text-sm font-semibold text-forest-600 uppercase tracking-widest">Built-in, not bolted-on</div>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-2">8 features no other Shopify theme ships with.</h2>
        <p class="mt-4 text-forest-800/80">Everything a refurbished merchant needs to build trust and convert — without stitching together 6 apps.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ([
            ['🏷️','Condition grading','A / B / C / Like-new badges across PDP, cards, and filters — with per-grade photo galleries.'],
            ['🔄','Trade-in calculator','3-step wizard: brand → model → condition → instant quote. Creates a draft order or store credit.'],
            ['🪪','Digital Product Passport','QR-linked data block on every product: materials, CO₂, recycled %, origin. ESPR-ready.'],
            ['🛠️','Repairability score','0–10 ring with spare-parts availability badge. French Repairability Index compatible.'],
            ['🌱','CO₂ saved counter','Per-product impact + site-wide "together we saved X tonnes" counter.'],
            ['🖼️','Before/after gallery','Show the reconditioning process. Builds trust, which is the #1 blocker in refurbished.'],
            ['🛡️','Warranty &amp; returns bar','Country-aware trust bar: 14-day EU vs 30-day US, 12-month warranty, free repair.'],
            ['€','Dual-price display','EU Price Indication Directive compliant — current price + lowest-in-30-days + original-new.'],
        ] as $f)
            <div class="rounded-xl border border-forest-100 p-6 bg-white hover:border-forest-300 transition">
                <div class="text-2xl">{!! $f[0] !!}</div>
                <h3 class="font-bold mt-3">{!! $f[1] !!}</h3>
                <p class="text-sm text-forest-800/75 mt-2 leading-relaxed">{!! $f[2] !!}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- COMPLIANCE -->
<section id="compliance" class="bg-forest-700 text-white">
    <div class="max-w-6xl mx-auto px-5 py-20 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <div class="text-sm font-semibold text-forest-200 uppercase tracking-widest">EU compliance, day one</div>
            <h2 class="text-3xl md:text-4xl font-extrabold mt-2 text-white">Five regulations. One theme. Zero panic.</h2>
            <p class="mt-4 text-forest-100/90">
                In 2026–2027 every EU seller will be legally required to show product passports, repairability, and honest pricing. Dawn and off-the-shelf themes can't do any of this. ReCircle is built for it.
            </p>
        </div>
        <div class="space-y-3">
            @foreach ([
                ['ESPR · Digital Product Passport','Central registry live July 2026 · batteries mandatory Feb 2027, textiles &amp; electronics next.'],
                ['Right to Repair Directive','Repairability info &amp; spare-parts badges must be shown to EU consumers.'],
                ['European Accessibility Act','WCAG 2.2 AA mandatory for e-commerce since June 28, 2025.'],
                ['Price Indication Directive','30-day low price must be shown next to every discount.'],
                ['Green Claims Directive','Sustainability claims must be evidence-linked — generic "eco" labels banned.'],
            ] as $c)
                <div class="rounded-lg bg-forest-800/60 border border-forest-600/40 p-4">
                    <div class="font-semibold text-white">{!! $c[0] !!}</div>
                    <div class="text-sm text-forest-100/80 mt-1">{!! $c[1] !!}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- WAITLIST FORM -->
<section id="waitlist" class="max-w-3xl mx-auto px-5 py-20">
    <div class="rounded-2xl border border-forest-200 bg-white shadow-sm p-6 md:p-10">
        @if (session('status') === 'success')
            <div class="mb-6 rounded-lg bg-forest-50 border border-forest-200 p-4 fade-in">
                <div class="font-semibold text-forest-700">You're in. 🌱</div>
                <div class="text-sm text-forest-800/80 mt-1">
                    We'll email <strong>{{ session('email') }}</strong> before public launch with early-access pricing.
                </div>
            </div>
        @endif

        <div class="text-sm font-semibold text-forest-600 uppercase tracking-widest">Early access</div>
        <h2 class="text-3xl md:text-4xl font-extrabold mt-2">Join the ReCircle waitlist.</h2>
        <p class="mt-3 text-forest-800/80">Get the launch price (up to 50% off), early demo access, and priority onboarding for your refurbished store.</p>

        <form method="POST" action="{{ route('waitlist.store') }}" class="mt-6 space-y-4" novalidate>
            @csrf
            <input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div>
                <label class="block text-sm font-semibold text-forest-800" for="email">Email</label>
                <input required type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="you@store.com"
                    class="mt-1 w-full rounded-lg border border-forest-200 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 px-4 py-3 outline-none">
                @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-forest-800" for="store_type">I'm interested for</label>
                    <select id="store_type" name="store_type"
                        class="mt-1 w-full rounded-lg border border-forest-200 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 px-4 py-3 outline-none bg-white">
                        @foreach ($storeTypes as $v => $label)
                            <option value="{{ $v }}" @selected(old('store_type') === $v)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-forest-800" for="country">Country</label>
                    <select id="country" name="country"
                        class="mt-1 w-full rounded-lg border border-forest-200 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 px-4 py-3 outline-none bg-white">
                        @foreach ($countries as $v => $label)
                            <option value="{{ $v }}" @selected(old('country') === $v)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-forest-800" for="role">Role</label>
                <select id="role" name="role"
                    class="mt-1 w-full rounded-lg border border-forest-200 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/20 px-4 py-3 outline-none bg-white">
                    @foreach ($roles as $v => $label)
                        <option value="{{ $v }}" @selected(old('role') === $v)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full md:w-auto rounded-lg bg-forest-700 hover:bg-forest-600 text-white font-semibold px-8 py-3">
                Claim my early access →
            </button>

            <p class="text-xs text-forest-700/60">
                We'll only email you about ReCircle launch &amp; early-access pricing. Unsubscribe any time. No spam, ever.
            </p>
        </form>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="max-w-3xl mx-auto px-5 py-16">
    <h2 class="text-3xl md:text-4xl font-extrabold">Questions</h2>
    <div class="mt-8 space-y-3">
        @foreach ([
            ['When does ReCircle launch?', 'Target: Q3 2026 public launch. Waitlist members get demo access 6–8 weeks before, and a permanent 30–50% launch discount.'],
            ['Is this a real Shopify theme or an app?', 'A full Shopify Online Store 2.0 theme — sections, blocks, JSON templates. No monthly app fees for the core features.'],
            ['Does it support multiple languages and currencies?', 'Yes — ships with EN, DE, FR, IT, ES, NL translations and full Shopify Markets multi-currency compatibility.'],
            ['What makes it different from Dawn, Impulse, or Prestige?', 'Those are generic themes. ReCircle has condition grading, trade-in, Digital Product Passport, repairability score, and CO₂ tracking built in — features you currently need 5+ apps to cobble together.'],
            ['Will it pass the EU Accessibility Act (June 2025)?', 'Yes — WCAG 2.2 AA compliance is a first-class requirement, not an afterthought.'],
            ['What about the Digital Product Passport — is this future-proof?', 'The DPP block is metafield-driven and schema-versioned, so as the EU publishes delegated acts per product category, we update the schema without forcing a theme re-install.'],
        ] as $i => $qa)
            <details class="rounded-lg border border-forest-100 bg-white p-4 group">
                <summary class="cursor-pointer font-semibold text-forest-800 flex items-center justify-between">
                    {{ $qa[0] }}
                    <span class="text-forest-500 group-open:rotate-45 transition">+</span>
                </summary>
                <p class="mt-3 text-sm text-forest-800/80 leading-relaxed">{{ $qa[1] }}</p>
            </details>
        @endforeach
    </div>
</section>

<footer class="border-t border-forest-100 mt-10">
    <div class="max-w-6xl mx-auto px-5 py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 text-sm text-forest-700/70">
        <div class="flex items-center gap-2 font-bold text-forest-700">
            <span class="inline-flex w-7 h-7 rounded-full bg-forest-700 text-white items-center justify-center text-xs">↺</span>
            ReCircle
        </div>
        <div>© {{ date('Y') }} ReCircle. Built for circular commerce.</div>
        <div class="flex gap-5">
            <a href="#features" class="hover:text-forest-600">Features</a>
            <a href="#compliance" class="hover:text-forest-600">Compliance</a>
            <a href="#waitlist" class="hover:text-forest-600">Waitlist</a>
        </div>
    </div>
</footer>

</body>
</html>
