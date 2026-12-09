{{--
    Shared paint for the isometric drawings (.iso-pro): face gradients, the
    soft contact-shadow blur and the label-chip shadow. Rendered once per page
    by the layout; drawings reference these ids from CSS.
--}}
<svg width="0" height="0" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">
    <defs>
        <linearGradient id="isog-wt" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset="1" stop-color="#F1F4F9"/></linearGradient>
        <linearGradient id="isog-wl" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F0F3F8"/><stop offset="1" stop-color="#DEE5EF"/></linearGradient>
        <linearGradient id="isog-wr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D5DEEA"/><stop offset="1" stop-color="#C0CCDC"/></linearGradient>

        <linearGradient id="isog-nt" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#40609A"/><stop offset="1" stop-color="#2E4A76"/></linearGradient>
        <linearGradient id="isog-nl" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1F3556"/><stop offset="1" stop-color="#15263F"/></linearGradient>
        <linearGradient id="isog-nr" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#132239"/><stop offset="1" stop-color="#0B1627"/></linearGradient>

        <linearGradient id="isog-ot" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FF9670"/><stop offset="1" stop-color="#FF6D3D"/></linearGradient>
        <linearGradient id="isog-ol" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FF6632"/><stop offset="1" stop-color="#EE4E1A"/></linearGradient>
        <linearGradient id="isog-or" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D84716"/><stop offset="1" stop-color="#B9380C"/></linearGradient>

        <linearGradient id="isog-pt" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset="1" stop-color="#EEF2F8"/></linearGradient>

        <filter id="isog-blur" x="-40%" y="-40%" width="180%" height="180%"><feGaussianBlur stdDeviation="6"/></filter>
        <filter id="isog-chip" x="-10%" y="-30%" width="120%" height="180%">
            <feDropShadow dx="0" dy="1" stdDeviation="1.4" flood-color="#0E1A2B" flood-opacity=".10"/>
        </filter>
    </defs>
</svg>
