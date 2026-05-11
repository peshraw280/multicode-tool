<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $menu['restaurantName'] }} Menu</title>
    <meta name="theme-color" content="{{ $menu['primaryColor'] }}">
    <style>
        :root {
            --menu-primary: {{ $menu['primaryColor'] }};
            --menu-bg: {{ $menu['bgColor'] }};
            --menu-text: {{ $menu['textColor'] }};
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: "Manrope", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at 80% 0%, rgba(255, 255, 255, 0.72) 0, transparent 48%), var(--menu-bg);
            color: var(--menu-text);
            line-height: 1.45;
        }
        .menu-shell {
            max-width: 760px;
            margin: 0 auto;
            padding: 18px 14px 32px;
        }
        .menu-hero {
            border-radius: 22px;
            background: linear-gradient(145deg, var(--menu-primary), color-mix(in srgb, var(--menu-primary) 74%, #000 26%));
            color: #fff;
            padding: 20px 18px;
            box-shadow: 0 18px 32px rgba(0, 0, 0, 0.2);
        }
        .menu-hero h1 {
            margin: 0;
            font-size: 1.7rem;
        }
        .menu-hero p {
            margin: 8px 0 0;
            opacity: 0.92;
        }
        .cover-image {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 16px;
            margin-top: 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 14px 0 0;
        }
        .actions a {
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
        }
        .menu-meta {
            margin-top: 12px;
            font-size: 0.9rem;
            opacity: 0.95;
        }
        .menu-section {
            margin-top: 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(16, 42, 67, 0.12);
            box-shadow: 0 12px 28px rgba(16, 42, 67, 0.08);
            overflow: hidden;
        }
        .menu-section-title {
            margin: 0;
            padding: 12px 14px;
            background: color-mix(in srgb, var(--menu-primary) 16%, #fff 84%);
            color: color-mix(in srgb, var(--menu-primary) 70%, #102a43 30%);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.75rem;
            font-weight: 800;
        }
        .menu-item {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding: 12px 14px;
            border-top: 1px solid rgba(16, 42, 67, 0.08);
        }
        .menu-item:first-of-type {
            border-top: 0;
        }
        .menu-item h3 {
            margin: 0;
            font-size: 1rem;
        }
        .menu-item p {
            margin: 4px 0 0;
            color: color-mix(in srgb, var(--menu-text) 74%, #fff 26%);
            font-size: 0.86rem;
        }
        .menu-item small {
            display: inline-block;
            margin-top: 6px;
            color: color-mix(in srgb, var(--menu-primary) 60%, #334e68 40%);
            font-weight: 600;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .menu-item-price {
            font-weight: 800;
            white-space: nowrap;
            font-size: 0.95rem;
            color: color-mix(in srgb, var(--menu-primary) 70%, #102a43 30%);
        }
        .footer-note {
            margin-top: 14px;
            text-align: center;
            font-size: 0.75rem;
            color: #4f6378;
        }
    </style>
</head>
<body>
@php
    $items = collect($menu['items'] ?? []);
    $groupedItems = $items->groupBy(fn ($item) => $item['category'] ?: 'General');
    $actions = $menu['actions'] ?? [];
    $actionLinks = [];

    if (!empty($actions['orderUrl'])) {
        $actionLinks[] = ['label' => 'Order Now', 'url' => $actions['orderUrl']];
    }
    if (!empty($actions['whatsapp'])) {
        $wa = preg_replace('/[^0-9]/', '', (string) $actions['whatsapp']);
        $waUrl = str_starts_with((string) $actions['whatsapp'], 'http')
            ? (string) $actions['whatsapp']
            : ('https://wa.me/' . $wa);
        $actionLinks[] = ['label' => 'WhatsApp', 'url' => $waUrl];
    }
    if (!empty($actions['instagram'])) {
        $ig = (string) $actions['instagram'];
        $igUrl = str_starts_with($ig, 'http') ? $ig : ('https://instagram.com/' . ltrim($ig, '@'));
        $actionLinks[] = ['label' => 'Instagram', 'url' => $igUrl];
    }
    if (!empty($actions['website'])) {
        $actionLinks[] = ['label' => 'Website', 'url' => $actions['website']];
    }
    if (!empty($actions['mapUrl'])) {
        $actionLinks[] = ['label' => 'Map', 'url' => $actions['mapUrl']];
    }
@endphp

    <main class="menu-shell">
        <section class="menu-hero">
            <h1>{{ $menu['restaurantName'] }}</h1>
            @if (!empty($menu['subtitle']))
                <p>{{ $menu['subtitle'] }}</p>
            @endif

            @if (!empty($menu['coverImage']))
                <img class="cover-image" src="{{ $menu['coverImage'] }}" alt="{{ $menu['restaurantName'] }} cover">
            @endif

            @if (!empty($actionLinks))
                <div class="actions">
                    @foreach ($actionLinks as $action)
                        <a href="{{ $action['url'] }}" target="_blank" rel="noopener noreferrer">{{ $action['label'] }}</a>
                    @endforeach
                </div>
            @endif

            <div class="menu-meta">
                @if (!empty($menu['contact']))
                    <div>{{ $menu['contact'] }}</div>
                @endif
                @if (!empty($menu['address']))
                    <div>{{ $menu['address'] }}</div>
                @endif
                @if (!empty($menu['hours']))
                    <div>Hours: {{ $menu['hours'] }}</div>
                @endif
            </div>
        </section>

        @if ($groupedItems->isEmpty())
            <section class="menu-section">
                <h2 class="menu-section-title">Menu</h2>
                <div class="menu-item">
                    <div>
                        <h3>Menu Is Coming Soon</h3>
                        <p>This menu has no published items yet.</p>
                    </div>
                </div>
            </section>
        @else
            @foreach ($groupedItems as $category => $categoryItems)
                <section class="menu-section">
                    <h2 class="menu-section-title">{{ $category }}</h2>
                    @foreach ($categoryItems as $item)
                        <article class="menu-item">
                            <div>
                                <h3>{{ $item['name'] }}</h3>
                                @if (!empty($item['description']))
                                    <p>{{ $item['description'] }}</p>
                                @endif
                                @if (!empty($item['tags']))
                                    <small>{{ $item['tags'] }}</small>
                                @endif
                            </div>
                            <div class="menu-item-price">
                                {{ $item['price'] ?: '-' }}
                            </div>
                        </article>
                    @endforeach
                </section>
            @endforeach
        @endif

        <p class="footer-note">
            Powered by Multi Code Tool
        </p>
    </main>
</body>
</html>
