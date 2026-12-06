<style>
/* Glassmorphism for Dashboard & Components */
.fi-main {
    background: transparent !important;
}
.fi-sidebar {
    background: rgba(17, 24, 39, 0.4) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-right: 1px solid rgba(255, 255, 255, 0.05);
}
html.dark .fi-sidebar {
    background: rgba(0, 0, 0, 0.45) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.08);
}
.fi-topbar {
    background: rgba(255, 255, 255, 0.4) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}
html.dark .fi-topbar {
    background: rgba(17, 24, 39, 0.4) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

/* Glass effect on cards and sections */
.fi-ta-ctn, .fi-wi-stats-overview-stat, .fi-section, .fi-fo-wizard {
    background: rgba(255, 255, 255, 0.6) !important;
    backdrop-filter: blur(16px) !important;
    -webkit-backdrop-filter: blur(16px) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07) !important;
    margin-bottom: 2rem !important;
}
html.dark .fi-ta-ctn, html.dark .fi-wi-stats-overview-stat, html.dark .fi-section, html.dark .fi-fo-wizard {
    background: rgba(17, 24, 39, 0.5) !important;
    border: 1px solid rgba(255, 255, 255, 0.05) !important;
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2) !important;
    margin-bottom: 2rem !important;
}

/* App Background needs a cool gradient so the glass shows well */
body.fi-body {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%) !important;
    background-attachment: fixed !important;
}
html.dark body.fi-body {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
    background-attachment: fixed !important;
}

/* Glowing dot for specific elements */
.status-glow-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 6px;
    animation: pulse-glow 2s infinite;
    vertical-align: middle;
}
.status-glow-dot.success { background-color: #10b981; box-shadow: 0 0 8px #10b981; }
.status-glow-dot.danger { background-color: #ef4444; box-shadow: 0 0 8px #ef4444; }
.status-glow-dot.warning { background-color: #f59e0b; box-shadow: 0 0 8px #f59e0b; }
.status-glow-dot.info { background-color: #3b82f6; box-shadow: 0 0 8px #3b82f6; }
.status-glow-dot.gray { background-color: #6b7280; box-shadow: 0 0 8px #6b7280; }

@keyframes pulse-glow {
    0% { opacity: 0.7; transform: scale(0.95); box-shadow: 0 0 0 0 rgba(inherit, 0.7); }
    50% { opacity: 1; transform: scale(1); box-shadow: 0 0 10px 2px currentColor; }
    100% { opacity: 0.7; transform: scale(0.95); box-shadow: 0 0 0 0 rgba(inherit, 0); }
}

/* Make table cells transparent to inherit glass */
.fi-ta-table, .fi-ta-header, .fi-ta-content {
    background: transparent !important;
}
.fi-ta-row {
    background: transparent !important;
    transition: background 0.2s ease;
}
.fi-ta-row:hover {
    background: rgba(0, 0, 0, 0.03) !important;
}
html.dark .fi-ta-row:hover {
    background: rgba(255, 255, 255, 0.03) !important;
}

/* High Contrast for Light Mode Icons & Badges */
.fi-icon-btn.fi-color-primary, 
.fi-badge.fi-color-primary,
.fi-ta-actions .fi-icon-btn {
    filter: drop-shadow(0 1px 1px rgba(0,0,0,0.05));
}

html:not(.dark) .fi-badge.fi-color-primary {
    background-color: rgb(var(--primary-600)) !important;
    color: white !important;
}

html:not(.dark) .fi-icon-btn.fi-color-primary svg {
    color: rgb(var(--primary-700)) !important;
}

/* Ensure secondary text is readable */
html:not(.dark) .text-gray-400 {
    color: #6b7280 !important; /* text-gray-500 equivalent for better visibility */
}

/* "Midnight Gold" Navigation Theme */

/* Labels: High Contrast (Slate-900 in Light Mode, White in Dark Mode) */
.fi-sidebar-item-label {
    color: #0f172a !important; /* Slate-900 for max readability in Light Mode */
    font-weight: 600 !important;
}

html.dark .fi-sidebar-item-label {
    color: #ffffff !important; /* Pure White for Dark Mode */
}

/* Icons & Group Headers: Premium Gold Accents */
.fi-sidebar-item-icon {
    color: #D4AF37 !important; /* Classic Gold */
    filter: drop-shadow(0 1px 1px rgba(0,0,0,0.05));
}

html.dark .fi-sidebar-item-icon {
    color: #FFD700 !important; /* More vibrant Vibrant Gold for Dark Mode */
    filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.3));
}

.fi-sidebar-group-label {
    color: #64748b !important; /* Slate-500 for secondary headers */
    font-weight: 800 !important;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}

html.dark .fi-sidebar-group-label {
    color: #94a3b8 !important; /* Slate-400 for Dark Mode */
}

/* Hover States */
.fi-sidebar-item-button:hover {
    background-color: rgba(212, 175, 55, 0.08) !important;
}

html.dark .fi-sidebar-item-button:hover {
    background-color: rgba(255, 215, 0, 0.1) !important;
}
</style>
<?php /**PATH C:\wamp64\wamp64\www\rental-website\rental-website\resources\views/filament/custom-css.blade.php ENDPATH**/ ?>