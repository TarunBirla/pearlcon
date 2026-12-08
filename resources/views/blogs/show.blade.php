<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ \Illuminate\Support\Str::limit($blog->title, 42) }} — Pearlcon</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $blog->excerpt ?: strip_tags($blog->content))), 140) }}" />
    <meta name="keywords" content="industrial sourcing, procurement services, oil and gas suppliers, MRO spare parts, UK procurement company, {{ $blog->category ?? 'industrial supply chain' }}" />
    <meta name="robots" content="index, follow, max-image-preview:large" />
    <link rel="canonical" href="https://pearlcon.com/blogs/{{ $blog->slug }}" />
    <meta property="og:title" content="{{ $blog->title }} — Pearlcon Business Services" />
    <meta property="og:description"
        content="{{ $blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155) }}" />
    <meta property="og:url" content="https://pearlcon.com/blogs/{{ $blog->slug }}" />
    <meta property="og:type" content="article" />
    <meta property="og:image" content="{{ $blog->image ? asset($blog->image) : asset('assets/img/logo.jpeg') }}" />
    <meta property="og:site_name" content="Pearlcon Business Services" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ \Illuminate\Support\Str::limit($blog->title, 42) }} — Pearlcon" />
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', $blog->excerpt ?: strip_tags($blog->content))), 140) }}" />
    <meta name="twitter:image" content="{{ $blog->image ? asset($blog->image) : asset('assets/img/logo.jpeg') }}" />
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
            --text: #13202f;
            --text-mute: #5b6672;
            --text-on-dark: #dce4ee;
            --text-on-dark-mute: #8b9aae;
            --line: #dce1e6;
            --radius: 14px;
            --maxw: 1240px;
            --ease: cubic-bezier(0.16, 0.8, 0.24, 1);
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
        p { margin: 0; color: var(--text-mute); line-height: 1.75; }
        a { color: inherit; text-decoration: none; }
        ul { margin: 0; padding: 0; list-style: none; }
        img { max-width: 100%; display: block; }

        .wrap { max-width: var(--maxw); margin: 0 auto; padding: 0 32px; }
        .article-wrap { max-width: 880px; margin: 0 auto; }

        .btn {
            font-family: "IBM Plex Sans", sans-serif;
            font-weight: 600;
            font-size: 14.5px;
            padding: 13px 26px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.3s var(--ease);
            white-space: nowrap;
        }
        .btn-sm { padding: 10px 18px; font-size: 13.5px; }
        .btn-primary { background: var(--amber); color: #1a1005; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 24px -8px rgba(233, 132, 35, 0.55); }
        .btn-outline-dark {
            border-color: rgba(255, 255, 255, 0.25);
            color: var(--white);
            background: rgba(255, 255, 255, 0.05);
        }

        .article-hero {
            background: linear-gradient(135deg, var(--ink) 0%, var(--steel) 100%);
            padding: 135px 0 60px;
            color: var(--white);
        }
        .breadcrumb-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: "IBM Plex Mono", monospace;
            font-size: 12.5px;
            color: var(--amber-2);
            margin-bottom: 18px;
        }
        .article-hero h1 {
            color: var(--white);
            font-size: clamp(28px, 4vw, 44px);
            line-height: 1.2;
            margin-bottom: 18px;
        }
        .article-meta-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            align-items: center;
            font-family: "IBM Plex Mono", monospace;
            font-size: 13px;
            color: var(--text-on-dark);
        }
        .article-badge {
            background: rgba(233, 132, 35, 0.16);
            border: 1px solid rgba(233, 132, 35, 0.4);
            color: var(--amber-2);
            padding: 4px 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        .article-section { padding: 54px 0 80px; }
        .article-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 40px -20px rgba(10, 22, 38, 0.12);
        }
        .article-featured-img {
            width: 100%;
            max-height: 460px;
            object-fit: cover;
        }
        .article-content {
            padding: 42px 46px;
            font-size: 16.5px;
            line-height: 1.8;
            color: var(--text);
        }
        .article-content p {
            color: var(--text);
            margin-bottom: 18px;
        }
        .article-content h2, .article-content h3 {
            margin: 28px 0 12px;
            color: var(--ink);
        }
        .article-content ul {
            list-style: disc;
            padding-left: 24px;
            margin-bottom: 18px;
        }
        .article-content li { margin-bottom: 8px; }

        .article-cta {
            background: linear-gradient(135deg, #101f35 0%, #172a45 100%);
            border-radius: 16px;
            padding: 40px 36px;
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        .article-cta h2, .article-cta h3 { color: var(--white); font-size: 22px; margin-bottom: 6px; }
        .article-cta p { color: var(--text-on-dark); font-size: 15px; }

        .related-sec { margin-top: 64px; }
        .related-sec h2 { font-size: 26px; margin-bottom: 24px; }
        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .related-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            transition: transform 0.25s;
        }
        .related-card:hover { transform: translateY(-4px); border-color: var(--amber); }
        .related-card img { width: 100%; height: 150px; object-fit: cover; }
        .related-card-body { padding: 18px; }
        .related-card-body small {
            font-family: "IBM Plex Mono", monospace;
            font-size: 11px;
            color: var(--amber);
            display: block;
            margin-bottom: 6px;
        }
        .related-card-body h3, .related-card-body h4 { font-size: 16px; line-height: 1.35; }

        /* Footer */
        footer { background: var(--ink); color: #f7fbff; padding: 90px 0 30px; }
        .foot-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 50px;
            padding-bottom: 60px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .foot-brand p { margin-top: 18px; font-size: 14px; max-width: 280px; color: #f7fbff; line-height: 1.6; }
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

        @media (max-width: 820px) {
            .related-grid, .foot-grid { grid-template-columns: 1fr; }
            .article-content { padding: 26px 20px; }
            .wrap { padding: 0 20px; }
        }
    </style>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BlogPosting",
      "headline": @json($blog->title),
      "datePublished": "{{ $blog->publish_date ? $blog->publish_date->toDateString() : $blog->created_at->toDateString() }}",
      "author": {
        "@type": "Organization",
        "name": @json($blog->author_name ?? 'Pearlcon Business Services Ltd')
      },
      "publisher": {
        "@type": "Organization",
        "name": "Pearlcon Business Services Ltd",
        "logo": {
          "@type": "ImageObject",
          "url": "https://pearlcon.com/assets/img/logo.jpeg"
        }
      },
      "image": "{{ $blog->image ? asset($blog->image) : asset('assets/img/logo.jpeg') }}"
    }
    </script>
</head>

<body>
    @include('partials.header')

    <section class="article-hero">
        <div class="wrap">
            <div class="article-wrap">
                <a href="{{ route('blogs.index') }}" class="breadcrumb-back">&larr; Back to All Blogs</a>
                <h1>{{ $blog->title }}</h1>
                <div class="article-meta-bar">
                    @if($blog->category)
                        <span class="article-badge">{{ $blog->category }}</span>
                    @endif
                    <span>Published: {{ $blog->publish_date ? $blog->publish_date->format('M d, Y') : $blog->created_at->format('M d, Y') }}</span>
                    @if($blog->author_name)
                        <span>By {{ $blog->author_name }}</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="article-section">
        <div class="wrap">
            <div class="article-wrap">
                <article class="article-card">
                    @if($blog->image)
                        @php $blogDims = @getimagesize(public_path($blog->image)); @endphp
                        <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="article-featured-img" width="{{ $blogDims[0] ?? 880 }}" height="{{ $blogDims[1] ?? 460 }}">
                    @endif

                    <div class="article-content">
                        @if($blog->excerpt)
                            <p style="font-size: 18px; font-weight: 500; color: var(--ink); border-left: 3px solid var(--amber); padding-left: 16px; margin-bottom: 26px;">
                                {{ $blog->excerpt }}
                            </p>
                        @endif

                        @if(strip_tags($blog->content) !== $blog->content)
                            {!! $blog->content !!}
                        @else
                            {!! nl2br(e($blog->content)) !!}
                        @endif
                    </div>
                </article>

                <div class="article-cta">
                    <div>
                        <h2>Need Support With Industrial Sourcing or RFQs?</h2>
                        <p>Send us your part numbers, drawings, or equipment specifications for fast OEM sourcing.</p>
                    </div>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="/registration-request" class="btn btn-primary">Request a Quote</a>
                        <a href="/contact" class="btn btn-outline-dark">Contact Us</a>
                    </div>
                </div>
            </div>

            @if($relatedBlogs->count() > 0)
                <div class="related-sec">
                    <h2>More Insights from Pearlcon</h2>
                    <div class="related-grid">
                        @foreach($relatedBlogs as $rel)
                            <a href="{{ route('blogs.show', $rel->slug) }}" class="related-card">
                                <img src="{{ $rel->image ? asset($rel->image) : asset('assets/opt/img/logo-sm.jpeg') }}" alt="{{ $rel->title }}" width="400" height="150" loading="lazy">
                                <div class="related-card-body">
                                    <small>{{ $rel->publish_date ? $rel->publish_date->format('M d, Y') : $rel->created_at->format('M d, Y') }}</small>
                                    <h3>{{ $rel->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('partials.footer')
    @include('partials.chatbot')
</body>

</html>
