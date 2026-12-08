<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $industry['meta_title'] }}</title>
    <meta name="description" content="{{ $industry['meta_description'] }}" />
    <!-- ================= SEO META KEYWORDS (250 MASTER KEYWORDS) ================= -->
    <meta name="keywords" content="industrial sourcing, procurement services, oil and gas suppliers, petrochemical equipment, MRO spare parts, UK procurement company, global supply chain, industrial equipment supplier, manufacturing sourcing company, procurement of equipment, global procurement company, global procurement services, industrial procurement, industrial purchasing, industrial supply chain solutions, international procurement company, equipment procurement services, industrial equipment procurement, industrial sourcing company, procurement sourcing, manufacturing procurement, procurement solutions, sourcing manufacturers, strategic procurement solutions, engineering materials supplier, engineered equipment sourcing, epc equipment suppliers, industrial project sourcing, project equipment suppliers, project material supply, engineering procurement, engineering procurement services, project procurement services, technical procurement, technical procurement services, epc procurement services, epc supply chain services, procurement support for epc contractors, project materials procurement, project procurement company, industrial rfq sourcing, expediting procurement, supplier identification, supplier identification services, vendor sourcing services, procurement and expediting services, procurement expediting services, global sourcing companies, global procurement and sourcing, global supplier sourcing, global sourcing and procurement, global sourcing procurement, global sourcing specialist, procurement outsourcing, purchasing outsourcing, industrial maintenance supplies, industrial mro products, industrial mro suppliers, mro and industrial supply, mro distribution companies, mro industrial supplies, mro procurement, mro products, mro purchasing, mro sourcing, mro supplier uk, mro suppliers uk, mro supply, mro supply companies, supply mro, industrial maintenance spare parts, industrial mro supplier, mro spare parts supplier, oilfield mro supplies, mro procurement services, components supplier, industrial components supplier, industrial parts distributor, industrial spare, industrial spare parts, machinery spare parts, machinery spares, spare parts machinery, spare parts suppliers, industrial parts sourcing, industrial spare products, critical spare parts procurement, industrial spare parts sourcing, mechanical spare parts supplier, replacement industrial parts, genuine industrial spare parts, non oem spare parts, oem industrial spare parts, oem spare parts supplier, manufacturer spare parts, hard to source industrial parts, obsolete industrial spare parts, air compressor spare parts, air compressor spares, compressor spare parts, compressor spares, spare compressor, valve spare parts supplier, bearing and seal suppliers, instrumentation spare parts, electrical equipment spare parts, oilfield procurement services, oil &amp; gas procurement, oil and gas procurement, oil and gas procurement companies, oil and gas procurement services, oil and gas supply chain and procurement, equipment sourcing for oil and gas, oil and gas equipment procurement, procurement services for oil and gas, equipment in oil and gas industry, oil &amp; gas equipment, oil and gas equipment, oil and gas process equipment, oil and gas production equipment, oil and gas tools and equipment, oilfield equipment suppliers, oilfield supplies, process equipment in oil and gas, production equipment oil and gas, oil &amp; gas process equipment, supply oilfield, wellhead equipment suppliers, obsolete oilfield equipment sourcing, oil and gas instrumentation suppliers, oil and gas spare parts supplier, oil production equipment suppliers, oilfield compressor suppliers, oilfield electrical equipment suppliers, oilfield hoses and fittings, oilfield pumps suppliers, oilfield valves and fittings suppliers, upstream oil and gas suppliers, wellhead spare parts, oil field equipment manufacturers, mining procurement, mining procurement services, drill pipe suppliers, drilling equipment suppliers, drilling supplies, drilling tools suppliers, mud pump suppliers, oil rig suppliers, downhole tools suppliers, artificial lift equipment suppliers, casing and tubing suppliers oil and gas, drill bits suppliers oil and gas, oilfield drilling consumables, well completion equipment suppliers" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <link rel="canonical" href="https://pearlcon.com/industries/{{ $industry['slug'] }}" />
    <meta property="og:title" content="{{ $industry['meta_title'] }}" />
    <meta property="og:description" content="{{ $industry['meta_description'] }}" />
    <meta property="og:url" content="https://pearlcon.com/industries/{{ $industry['slug'] }}" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ asset($industry['image']) }}" />
    <meta property="og:site_name" content="Pearlcon Business Services" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $industry['meta_title'] }}" />
    <meta name="twitter:description" content="{{ $industry['meta_description'] }}" />
    <meta name="twitter:image" content="{{ asset($industry['image']) }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" media="print" onload="this.media='all'" />
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" /></noscript>
    <link rel="icon" type="image/jpeg" href="{{ asset('assets/img/logo.jpeg') }}">

    <style>
        :root {
            --ink: #0a1626;
            --ink-2: #101f35;
            --steel: #233247;
            --surface: #f4f6f8;
            --surface-2: #eaedf1;
            --white: #ffffff;
            --amber: #e98423;
            --amber-2: #ffa94d;
            --violet: #5b4c9f;
            --text: #13202f;
            --text-mute: #5b6672;
            --text-on-dark: #dce4ee;
            --text-on-dark-mute: #8b9aae;
            --line: #dce1e6;
            --radius: 14px;
            --maxw: 1240px;
            --ease: cubic-bezier(0.16, 0.8, 0.24, 1);
            --headerH: 106px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; overflow-x: hidden; width: 100%; }
        body {
            margin: 0;
            background: var(--surface);
            color: var(--text);
            font-family: "IBM Plex Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            width: 100%;
        }

        h1, h2, h3, h4 {
            font-family: "Space Grotesk", sans-serif;
            margin: 0;
            letter-spacing: -0.01em;
            color: var(--text);
        }

        p { margin: 0; color: var(--text-mute); line-height: 1.65; }
        a { color: inherit; text-decoration: none; }
        ul { margin: 0; padding: 0; list-style: none; }
        img { max-width: 100%; display: block; }

        .eyebrow {
            font-family: "IBM Plex Mono", monospace;
            font-size: 13px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--amber);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .eyebrow::before {
            content: "";
            width: 18px;
            height: 1px;
            background: var(--amber);
            display: inline-block;
        }

        .wrap {
            max-width: var(--maxw);
            margin: 0 auto;
            padding: 0 32px;
        }

        .btn {
            font-family: "IBM Plex Sans", sans-serif;
            font-weight: 600;
            font-size: 14.5px;
            padding: 14px 26px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.35s var(--ease);
            white-space: nowrap;
        }

        .btn-sm { padding: 10px 18px; font-size: 13.5px; }
        .btn-primary {
            background: var(--amber);
            color: #1a1005;
            box-shadow: 0 8px 24px -8px rgba(233, 132, 35, 0.55);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -8px rgba(233, 132, 35, 0.65);
        }

        .btn-ghost {
            background: var(--surface-2);
            color: var(--ink);
            border: 1px solid var(--line);
        }
        .btn-ghost:hover {
            background: #e2e6eb;
            transform: translateY(-2px);
        }

        /* Layout matching ourproduct.blade.php */
        .pi-section {
            padding: 130px 0 90px;
            background: var(--surface);
        }

        .pi-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 36px;
            align-items: start;
        }

        .pi-sidebar {
            position: sticky;
            top: 108px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .pi-group {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 18px;
        }

        .pi-group-title {
            font-family: "IBM Plex Mono", monospace;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-mute);
            font-weight: 600;
            padding: 4px 10px 12px;
        }

        .pi-tabs {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .pi-tab {
            display: block;
            width: 100%;
            text-align: left;
            padding: 11px 12px;
            border-radius: 9px;
            font-size: 13.8px;
            font-weight: 500;
            color: var(--text);
            transition: 0.25s;
            border-left: 3px solid transparent;
        }

        .pi-tab:hover {
            background: var(--surface);
        }

        .pi-tab.active {
            background: #fbefe0;
            color: #8a4b10;
            border-left-color: var(--amber);
            font-weight: 600;
        }

        .pi-downloads {
            background: var(--ink-2);
            border-radius: var(--radius);
            padding: 18px;
        }

        .pi-downloads .pi-group-title {
            color: var(--amber-2);
            padding: 4px 4px 12px;
        }

        .pi-downloads a {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--text-on-dark-mute);
            padding: 9px 6px;
            border-radius: 8px;
            transition: 0.25s;
        }

        .pi-downloads a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
        }

        .pi-downloads svg {
            width: 14px;
            height: 14px;
            stroke: var(--amber-2);
            flex-shrink: 0;
        }

        .pi-content { min-width: 0; }

        .pi-panel {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 38px 40px;
        }

        .pi-panel .eyebrow { margin-bottom: 14px; }

        /* Sourcing Section inside panel */
        .sourcing-section { background: #fff; }
        .sourcing-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: center;
        }

        .sourcing-content h1,
        .sourcing-content h2 {
            margin: 0;
            font-family: "Space Grotesk", sans-serif;
            font-size: clamp(26px, 3vw, 38px);
            line-height: 1.16;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #0a1626;
        }

        .sourcing-content p {
            margin-top: 18px;
            font-size: 15.5px;
            line-height: 1.7;
            color: #5b6672;
        }

        .sourcing-image {
            width: 100%;
            height: 360px;
            border-radius: 18px;
            overflow: hidden;
            background: #101f35;
        }

        .sourcing-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .sourcing-image:hover img {
            transform: scale(1.04);
        }

        .pi-why {
            margin-top: 32px;
            padding-top: 26px;
            border-top: 1px solid var(--line);
        }

        .pi-why h2, .pi-why h3 {
            font-size: 17px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 16px;
        }

        .pi-why ul {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pi-why li {
            display: flex;
            gap: 10px;
            font-size: 14.5px;
            color: var(--text-mute);
            line-height: 1.6;
        }

        .pi-why li b {
            color: var(--text);
            font-weight: 600;
        }

        .pi-why .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--amber);
            margin-top: 8px;
            flex-shrink: 0;
        }

        .pi-products-title {
            margin-top: 32px;
            font-size: 12px;
            font-family: "IBM Plex Mono", monospace;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-mute);
            font-weight: 600;
        }

        .pi-chip-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
        }

        .pi-chip-grid span {
            font-size: 13px;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--surface-2);
            color: var(--text-mute);
            font-weight: 500;
            transition: 0.25s;
        }

        .pi-chip-grid span:hover {
            background: #fbefe0;
            color: #8a4b10;
        }

        .pi-footnote {
            margin-top: 28px;
            padding: 16px 18px;
            border-radius: 10px;
            background: var(--surface-2);
            font-size: 13.5px;
            color: var(--text-mute);
            font-style: italic;
        }

        .pi-actions-bar {
            margin-top: 28px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* Global Footer */
        footer {
            background: var(--ink);
            color: #f7fbff;
            padding: 90px 0 30px;
        }

        .foot-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 60px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .foot-brand p {
            margin-top: 18px;
            font-size: 14px;
            max-width: 280px;
            color: #f7fbff;
            line-height: 1.6;
        }

        .foot-col h5 {
            font-family: "IBM Plex Mono", monospace;
            font-size: 11px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #fff;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .foot-col ul { display: flex; flex-direction: column; gap: 12px; }
        .foot-col a, .foot-col li { font-size: 14px; color: #f7fbff; transition: color 0.3s; }
        .foot-col a:hover { color: #fff; }
        .foot-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 28px;
            font-size: 12.5px;
            flex-wrap: wrap;
            gap: 12px;
            color: #f7fbff;
        }

        @media (max-width: 900px) {
            .pi-layout { grid-template-columns: 1fr; }
            .pi-sidebar { position: relative; top: 0; }
            .sourcing-container { grid-template-columns: 1fr; }
            .sourcing-image { height: 280px; }
            .pi-panel { padding: 26px 20px; }
            .foot-grid { grid-template-columns: 1fr; gap: 34px; }
        }
    </style>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "https://pearlcon.com/#organization",
          "name": "Pearlcon Business Services Ltd",
          "url": "https://pearlcon.com/",
          "logo": "https://pearlcon.com/assets/img/logo.jpeg",
          "telephone": "+441234440530",
          "email": "sales@pearlcon.com"
        },
        {
          "@type": "WebPage",
          "@id": "https://pearlcon.com/industries/{{ $industry['slug'] }}#webpage",
          "url": "https://pearlcon.com/industries/{{ $industry['slug'] }}",
          "name": @json($industry['meta_title']),
          "description": @json($industry['meta_description'])
        }
      ]
    }
    </script>
</head>

<body>
    @include('partials.header')

    <section class="pi-section">
        <div class="wrap">
            <div class="pi-layout">
                <!-- SIDEBAR -->
                <aside class="pi-sidebar">
                    <div class="pi-group">
                        <div class="pi-group-title">Industries We Serve</div>
                        <ul class="pi-tabs">
                            @foreach($industries as $slug => $item)
                                <li>
                                    <a href="{{ route('industries.show', $slug) }}"
                                       class="pi-tab {{ $slug === $industry['slug'] ? 'active' : '' }}">
                                        {{ $item['eyebrow'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pi-downloads">
                        <div class="pi-group-title">Downloads</div>
                        <a href="{{ asset('assets/Pearlcon-Profile-2013-pdf.pdf') }}" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16" />
                            </svg>
                            Pearlcon Brochure
                        </a>
                        <a href="{{ asset('assets/Products-Portfolio-OandG.pdf') }}" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16" />
                            </svg>
                            Products Portfolio O&amp;G
                        </a>
                        <a href="{{ asset('assets/ISO-9001-Certificate.pdf') }}" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 21h16" />
                            </svg>
                            An ISO Certified Company
                        </a>
                    </div>
                </aside>

                <!-- INDUSTRY DETAIL CONTENT -->
                <div class="pi-content">
                    <div class="pi-panel">
                        <div class="eyebrow">{{ $industry['eyebrow'] }}</div>

                        <section class="sourcing-section">
                            <div class="sourcing-container">
                                <div class="sourcing-content">
                                    <h1>{{ $industry['title'] }}</h1>
                                    <p>{{ $industry['description'] }}</p>
                                </div>
                                <div class="sourcing-image">
                                    @php $indImgDims = @getimagesize(public_path($industry['image'])); @endphp
                                    <img src="{{ asset($industry['image']) }}" alt="{{ $industry['image_alt'] }}" width="{{ $indImgDims[0] ?? 740 }}" height="{{ $indImgDims[1] ?? 440 }}" />
                                </div>
                            </div>
                        </section>

                        <div class="pi-why">
                            <h2>{{ $industry['why_title'] }}</h2>
                            <ul>
                                @foreach($industry['why_points'] as $point)
                                    <li>
                                        <span class="dot"></span>
                                        <span><b>{{ $point['label'] }}</b> — {{ $point['text'] }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="pi-products-title">
                            {{ $industry['products_title'] }}
                        </div>
                        <div class="pi-chip-grid">
                            @foreach($industry['products'] as $product)
                                <span>{{ $product }}</span>
                            @endforeach
                        </div>

                        <div class="pi-footnote">
                            {{ $industry['footnote'] }}
                        </div>

                        <div class="pi-actions-bar">
                            <a href="/registration-request" class="btn btn-primary">
                                Request a Quote
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg>
                            </a>
                            <a href="/our-products" class="btn btn-ghost">
                                Browse Product Catalogue
                            </a>
                            <a href="/#industries" class="btn btn-ghost">
                                Back to All Industries
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
    @include('partials.chatbot')
</body>

</html>
