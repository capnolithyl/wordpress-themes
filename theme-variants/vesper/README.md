# Vesper

A contemporary church theme assembled as a standalone WordPress parent theme.
The common PHP, blocks, integrations and functionality are built from
Meridian; Vesper owns its visual CSS, brand, showcase homepage and palette.
Run scripts/build-themes.py before local theme installation. The ZIP contains
all required PHP and assets and does not require Meridian to be installed.
Production ACF PRO requirements are the same as the shared foundation.
The public staging demo uses the same fictional content as Meridian for
side-by-side visual comparison. It does not activate Vesper globally.

## Motion
Vesper owns its frontend motion in `assets/css/vesper-motion.css` and `assets/js/vesper-motion.js`. It replaces the shared scroll reveal script while retaining shared header, navigation and archive functionality. Native Web Animations and IntersectionObserver provide finite entrance effects, with no dependency or hidden-content fallback. Reduced motion is respected, and the scroll-linked hero effect is disabled on small screens.
