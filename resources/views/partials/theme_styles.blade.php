@php
    $activeKey = config('cafe_theme.active', 'theme1');
    $theme = config("cafe_theme.themes.{$activeKey}") ?? config('cafe_theme.themes.theme1');
@endphp
<style>
    :root {
        color-scheme: {{ !empty($theme['is_light']) ? 'light' : 'dark' }};
        --t-bg: {{ $theme['bg'] }};
        --t-bg-alt: {{ $theme['bg_alt'] }};
        --t-surface: {{ $theme['surface'] }};
        --t-surface-2: {{ $theme['surface_2'] }};
        --t-nav: {{ $theme['nav_bg'] }};
        --t-border: {{ $theme['border'] }};
        --t-accent: {{ $theme['accent'] }};
        --t-accent-2: {{ $theme['accent_2'] }};
        --t-accent-ink: {{ $theme['accent_ink'] }};
        --t-crimson: {{ $theme['crimson'] }};
        --t-text: {{ $theme['text'] }};
        --t-text-soft: {{ $theme['text_soft'] }};
        --t-text-muted: {{ $theme['text_muted'] }};
        --t-input-bg: {{ $theme['input_bg'] }};
    }

    body {
        background-color: var(--t-bg) !important;
        color: var(--t-text) !important;
    }

    .t-bg { background-color: var(--t-bg) !important; }
    .t-bg-alt { background-color: var(--t-bg-alt) !important; }
    .t-surface { background-color: var(--t-surface) !important; }
    .t-surface-2 { background-color: var(--t-surface-2) !important; }
    .t-nav { background-color: var(--t-nav) !important; }

    .t-border { border-color: var(--t-border) !important; }
    .t-text { color: var(--t-text) !important; }
    .t-text-soft { color: var(--t-text-soft) !important; }
    .t-text-muted { color: var(--t-text-muted) !important; }
    .t-accent { color: var(--t-accent-2) !important; }
    .t-accent-solid { color: var(--t-accent) !important; }
    .t-crimson { color: var(--t-crimson) !important; }

    .t-btn-primary {
        background: linear-gradient(135deg, var(--t-accent-2) 0%, var(--t-accent) 100%) !important;
        color: var(--t-accent-ink) !important;
        border: none !important;
        box-shadow: 0 12px 26px -8px color-mix(in srgb, var(--t-accent) 45%, transparent);
    }
    .t-btn-primary:hover {
        filter: brightness(1.06);
    }

    .t-btn-secondary {
        background: var(--t-surface-2) !important;
        color: var(--t-text) !important;
        border: 1px solid var(--t-border) !important;
    }
    .t-btn-secondary:hover {
        border-color: var(--t-accent) !important;
        color: var(--t-accent-2) !important;
    }

    .t-pill-badge {
        background: color-mix(in srgb, var(--t-accent) 14%, transparent) !important;
        border: 1px solid color-mix(in srgb, var(--t-accent) 32%, transparent) !important;
        color: var(--t-accent-2) !important;
    }

    .t-card {
        background: var(--t-surface) !important;
        border: 1px solid var(--t-border) !important;
    }

    .t-input {
        background-color: var(--t-input-bg) !important;
        border: 1.5px solid var(--t-border) !important;
        color: var(--t-text) !important;
        caret-color: var(--t-text) !important;
    }
    .t-input::placeholder {
        color: var(--t-text-muted) !important;
        opacity: 1 !important;
    }
    .t-input:focus {
        outline: none !important;
        background-color: var(--t-input-bg) !important;
        color: var(--t-text) !important;
        border-color: var(--t-accent) !important;
        box-shadow: 0 0 0 4px color-mix(in srgb, var(--t-accent) 18%, transparent) !important;
    }

    .t-grad-text {
        background: linear-gradient(135deg, var(--t-accent-2) 0%, var(--t-accent) 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
    }

    .t-hero-grad {
        background: linear-gradient(to top, var(--t-bg), color-mix(in srgb, var(--t-bg) 25%, transparent), transparent);
    }

    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:active,
    textarea:-webkit-autofill,
    textarea:-webkit-autofill:hover,
    select:-webkit-autofill,
    select:-webkit-autofill:hover,
    .t-input:-webkit-autofill,
    .t-input:-webkit-autofill:hover,
    .t-input:-webkit-autofill:active,
    .t-input:autofill {
        -webkit-text-fill-color: var(--t-text) !important;
        color: var(--t-text) !important;
        caret-color: var(--t-text) !important;
        background-color: var(--t-input-bg) !important;
        -webkit-box-shadow: 0 0 0 1000px var(--t-input-bg) inset !important;
        box-shadow: 0 0 0 1000px var(--t-input-bg) inset !important;
        transition: background-color 99999s ease-in-out 0s, color 99999s ease-in-out 0s !important;
    }

    input:-webkit-autofill:focus,
    textarea:-webkit-autofill:focus,
    select:-webkit-autofill:focus,
    .t-input:-webkit-autofill:focus,
    .t-input:autofill:focus {
        -webkit-text-fill-color: var(--t-text) !important;
        color: var(--t-text) !important;
        caret-color: var(--t-text) !important;
        background-color: var(--t-input-bg) !important;
        border-color: var(--t-accent) !important;
        -webkit-box-shadow: 0 0 0 1000px var(--t-input-bg) inset, 0 0 0 4px color-mix(in srgb, var(--t-accent) 18%, transparent) !important;
        box-shadow: 0 0 0 1000px var(--t-input-bg) inset, 0 0 0 4px color-mix(in srgb, var(--t-accent) 18%, transparent) !important;
        transition: background-color 99999s ease-in-out 0s, color 99999s ease-in-out 0s !important;
    }
</style>
