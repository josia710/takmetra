@php
    $title = $title ?? config('app.name');
    $heading = $heading ?? __('Maintenance');
    $description = $description ?? __('This application is temporarily unavailable. Please try again shortly.');
    $retryAfter = $retryAfter ?? null;
    $statusUrl = config('services.status_page_url');
    $showRetryHint = is_numeric($retryAfter) && (int) $retryAfter > 0;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        :root {
            color-scheme: dark;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            min-height: 100svh;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: #0a0a0a;
            background: linear-gradient(180deg, #0a0a0a 0%, #171717 45%, #0a0a0a 100%);
            color: #fafafa;
        }
        .wrap {
            display: flex;
            min-height: 100vh;
            min-height: 100svh;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .panel {
            width: 100%;
            max-width: 26rem;
            text-align: center;
        }
        .logo {
            display: flex;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .logo svg {
            width: 4.5rem;
            height: 4.5rem;
            color: #fafafa;
        }
        h1 {
            margin: 0 0 0.75rem;
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.75rem;
            letter-spacing: -0.025em;
        }
        p {
            margin: 0 0 1rem;
            font-size: 0.9375rem;
            line-height: 1.5rem;
            color: #a3a3a3;
        }
        p:last-child { margin-bottom: 0; }
        .retry {
            font-size: 0.875rem;
            color: #737373;
        }
        a {
            color: #e5e5e5;
            text-decoration: underline;
            text-underline-offset: 2px;
        }
        a:hover { color: #fafafa; }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <main class="panel" role="main">
            <div class="logo" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 42" width="72" height="76">
                    <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M17.2 5.633 8.6.855 0 5.633v26.51l16.2 9 16.2-9v-8.442l7.6-4.223V9.856l-8.6-4.777-8.6 4.777V18.3l-5.6 3.111V5.633ZM38 18.301l-5.6 3.11v-6.157l5.6-3.11V18.3Zm-1.06-7.856-5.54 3.078-5.54-3.079 5.54-3.078 5.54 3.079ZM24.8 18.3v-6.157l5.6 3.111v6.158L24.8 18.3Zm-1 1.732 5.54 3.078-13.14 7.302-5.54-3.078 13.14-7.3v-.002Zm-16.2 7.89 7.6 4.222V38.3L2 30.966V7.92l5.6 3.111v16.892ZM8.6 9.3 3.06 6.222 8.6 3.143l5.54 3.08L8.6 9.3Zm21.8 15.51-13.2 7.334V38.3l13.2-7.334v-6.156ZM9.6 11.034l5.6-3.11v14.6l-5.6 3.11v-14.6Z"/>
                </svg>
            </div>
            <span class="sr-only">{{ config('app.name') }}</span>
            <h1>{{ $heading }}</h1>
            <p>{{ $description }}</p>
            @if ($showRetryHint)
                @php($sec = (int) $retryAfter)
                <p class="retry">
                    @if ($sec < 60)
                        {{ __('You can try again in :count seconds.', ['count' => $sec]) }}
                    @else
                        {{ __('You can try again in about :count minutes.', ['count' => max(1, (int) round($sec / 60))]) }}
                    @endif
                </p>
            @endif
            {{-- @if (filled($statusUrl))
                <p>
                    <a href="{{ $statusUrl }}" rel="noopener noreferrer">{{ __('Status page') }}</a>
                </p>
            @endif --}}
        </main>
    </div>
</body>
</html>
