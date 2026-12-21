<?php
// =====================================================
// includes/icons.php
// Small line icons used in the top menu.
// icon("grid") returns the SVG code for that icon.
// =====================================================

function icon($name)
{
    $paths = [
        "grid"   => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        "plus"   => '<path d="M12 5v14M5 12h14"/>',
        "list"   => '<path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        "chart"  => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        "logout" => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 16l-4-4 4-4M6 12h10"/>',
    ];

    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" '
         . 'stroke-linecap="round" stroke-linejoin="round">' . $paths[$name] . '</svg>';
}

/** First letters of the name, e.g. "Ayesha Malik" -> "AM" (shown in the profile box) */
function initials($name)
{
    $letters = "";
    foreach (array_slice(explode(" ", trim($name)), 0, 2) as $word) {
        $letters .= strtoupper(substr($word, 0, 1));
    }
    return $letters;
}
