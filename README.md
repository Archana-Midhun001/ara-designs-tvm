# ARA Designs TVM — Dynamic PHP + MySQL + Bootstrap 5 Website (v5)

## What's new in v5
- **Crisp, Fit-Inside Gallery**: Every poster, logo, and UI mockup fits cleanly inside its frame (`object-fit: contain` on a crisp `#FFFFFF` frame with `aspect-ratio: 4/3`) with zero cropping and a hover zoom pill.
- **Smooth Live-Site Animations**:
  - Staggered hero fade-up entrance
  - Gold scroll progress bar at the top edge
  - Navbar elevation shadow on scroll
  - Scroll-reveal (`IntersectionObserver`) on portfolio, gallery, services, pricing, about, and CTA sections
  - Smooth hover lifts and micro-interactions (respects `prefers-reduced-motion`)
- **Cache-busted stylesheet**: `style.css?v=5` so browsers immediately load the latest styles.

## Setup
1. Import `database.sql` in **phpMyAdmin** (creates `ara_designs_tvm` if not already imported).
2. Check `db.php` (defaults to XAMPP `root` / empty password).
3. Extract into `C:\xampp\htdocs\ara-designs` (or `public_html/` on live hosting) and verify `uploads/gallery/` is writable.
4. Open `index.php` and `admin.php` (demo password: `ara2026`).
