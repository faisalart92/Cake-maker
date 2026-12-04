# Birthday Surprise Premium

A PHP short-link birthday greeting website for shared hosting such as InfinityFree. The creator enters a name, message and optional photo; the site stores the details in a JSON file and creates a compact link like `https://your-domain.example/?id=abcd1234`.

## Features
- Premium dark purple, pink and gold birthday design
- Short unique share links; no database required
- Optional JPG, PNG or WEBP photo upload (5 MB maximum)
- Floating balloons, hearts, stars and animated fireworks start as soon as the birthday link opens
- Attempts to play an original birthday melody automatically, without adding a sound button
- Responsive mobile layout

## Important audio note
Modern browsers may block sound that starts without a user gesture. The page attempts audio playback on load; if the browser blocks autoplay, animations still run but sound may remain silent. A website cannot reliably override this browser restriction.

## Deploy to InfinityFree
1. Upload the repository files into your domain's web root (usually `htdocs`).
2. Extract while preserving folders. `index.php` and `create.php` must be directly in the web root.
3. Ensure `data/` and `uploads/` folders exist and are writable by PHP (usually permissions 755; use your host's recommended permissions).
4. Open your domain and create a test birthday link.

No MySQL database or build step is required. PHP must support `json`, file uploads and `mbstring`.

## Security
- Uploaded images are checked by MIME and size and are renamed randomly.
- JSON records are blocked from direct web access by `data/.htaccess`.
- PHP execution is blocked inside `uploads/`.
- Use HTTPS on the live domain.
