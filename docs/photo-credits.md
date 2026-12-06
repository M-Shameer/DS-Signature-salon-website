# Photo credits (demo photos)

The photos in `public/images/site/photos/` are **demo photos only**, used while we build the site.

- **Source:** [Pexels](https://www.pexels.com) – free to use under the [Pexels License](https://www.pexels.com/license/) (no attribution required, but we keep this note).
- **Files:** `hero`, `about`, `aroha` (team photo) and `gallery-1` … `gallery-12`.
- **In Git:** only the small `.webp` copies are committed. The large original `.jpg` files are in `.gitignore`.
  To make new WebP copies after replacing a photo: `php artisan site:optimize-photos` (use `--force` to redo all).

## Before going live

- Every demo photo must be **replaced with the client's own photos** (their salon, their work, their team).
- **`aroha.jpg` is the most important one:** it shows a stranger as a staff member of the salon. It must be the real stylist's photo (with their permission) or be removed.
- Gallery photos must show the salon's real work, so customers are not misled.
- From phase C3 the photos are uploaded from the admin panel (hero/about images in settings, staff photos, gallery images). See `docs/partner-requests.md` (#19).
