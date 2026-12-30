@unless ($breadcrumbs->isEmpty())
    <style>
        .custom-breadcrumb a {
            color: #888888 !important;
            text-decoration: none !important;
            transition: color 0.2s ease;
        }
        .custom-breadcrumb a:hover,
        .custom-breadcrumb a:focus {
            color: #9c27b0 !important;
            text-decoration: none !important;
        }
    </style>
    <ul class="custom-breadcrumb" style="background-color: #000000; border-radius: 4px; margin: 10px 0; padding: 14px 20px; display: flex; flex-wrap: wrap; align-items: center; list-style: none; position: relative; z-index: 99; font-family: 'Khmer OS Battambang', 'Hanuman', sans-serif;">
        @foreach ($breadcrumbs as $breadcrumb)
            @if (!is_null($breadcrumb->url) && $breadcrumb->url !== '#' && !$loop->last)
                <li style="display: inline-flex; align-items: center;">
                    <a href="{{ $breadcrumb->url }}" style="font-size: 18px; cursor: pointer;">{{ $breadcrumb->title }}</a>
                    <span style="color: #888888; margin: 0 12px; font-size: 18px; font-weight: bold;">&gt;</span>
                </li>
            @elseif (!$loop->last)
                <li style="display: inline-flex; align-items: center;">
                    <span style="color: #888888; font-size: 18px;">{{ $breadcrumb->title }}</span>
                    <span style="color: #888888; margin: 0 12px; font-size: 18px; font-weight: bold;">&gt;</span>
                </li>
            @else
                <li style="display: inline-flex; align-items: center;">
                    <span style="color: #ffffff; font-size: 18px;">{{ $breadcrumb->title }}</span>
                </li>
            @endif
        @endforeach
    </ul>
@endunless
