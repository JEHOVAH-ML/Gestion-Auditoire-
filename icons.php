<?php
function svg_icon($name) {
    $icons = array(
        "home" => "<svg viewBox='0 0 24 24'><path d='M3 10.5L12 3l9 7.5V21h-6v-6H9v6H3V10.5z'/></svg>",
        "room" => "<svg viewBox='0 0 24 24'><path d='M4 3h16v18H4V3zm3 3v12h10V6H7zm2 2h6v8H9V8z'/></svg>",
        "book" => "<svg viewBox='0 0 24 24'><path d='M5 4.5A2.5 2.5 0 0 1 7.5 2H20v17H7.5A2.5 2.5 0 0 0 5 21.5v-17zM7.5 4A.5.5 0 0 0 7 4.5v13.05c.16-.03.33-.05.5-.05H18V4H7.5z'/></svg>",
        "calendar" => "<svg viewBox='0 0 24 24'><path d='M7 2h2v3H7V2zm8 0h2v3h-2V2zM4 5h16a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm0 6v9h16v-9H4zm0-4v2h16V7H4z'/></svg>",
        "chart" => "<svg viewBox='0 0 24 24'><path d='M4 19h16v2H2V3h2v16zm3-2V9h3v8H7zm5 0V5h3v12h-3zm5 0v-6h3v6h-3z'/></svg>",
        "plus" => "<svg viewBox='0 0 24 24'><path d='M11 5h2v6h6v2h-6v6h-2v-6H5v-2h6V5z'/></svg>",
        "trash" => "<svg viewBox='0 0 24 24'><path d='M9 3h6l1 2h5v2H3V5h5l1-2zm1 6h2v9h-2V9zm4 0h2v9h-2V9zM6 9h12l-1 12H7L6 9z'/></svg>",
        "check" => "<svg viewBox='0 0 24 24'><path d='M9.2 16.6 4.9 12.3l-1.4 1.4 5.7 5.7L21 7.6l-1.4-1.4L9.2 16.6z'/></svg>",
        "edit" => "<svg viewBox='0 0 24 24'><path d='M3 17.25V21h3.75L17.8 9.95l-3.75-3.75L3 17.25zM20.7 7.05a1 1 0 0 0 0-1.4l-2.35-2.35a1 1 0 0 0-1.4 0l-1.85 1.85 3.75 3.75 1.85-1.85z'/></svg>"
    );
    return isset($icons[$name]) ? $icons[$name] : "";
}
?>
