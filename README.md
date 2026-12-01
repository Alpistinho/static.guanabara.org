Static mirror of **[guanabara.org.br](https://guanabara.org.br/)** — the website
of *Centro Excursionista Guanabara* (CEG), a mountaineering club in Lapa, Rio de
Janeiro.

**This repository holds generated files only.** Do not edit them by hand: every
file here is the output of the Jekyll build in
**[Alpistinho/site_ceg](https://github.com/Alpistinho/site_ceg)**, which is where
pages, posts, layouts and data live.

## Contents

| | |
| --- | --- |
| Pages | 50 |
| Posts | 162 |
| Category archives | 23 |
| Author archives | 5 |
| Paginated listings | 24 (`/page/2/` … `/page/24/`) |
| Assets | 756 files (images, PDFs, bulletins) |

URLs mirror the WordPress ones without its `/index.php` front controller:
`/index.php/2026/11/28/slug/` → `/2026/11/28/slug/`, `/index.php/sobre/` → `/sobre/`.

## Publishing

`.nojekyll` is included, so GitHub Pages serves the tree verbatim. Enable it with
*Settings → Pages → Deploy from a branch → `main` / `/ (root)`*.

## Previewing locally

No web server is required — open [`index.html`](index.html) in a browser. Links
were rewritten at build time into page-relative paths with explicit
`index.html` targets, so `file://` browsing works.

If you prefer a server:

```bash
python3 -m http.server 8000
# http://127.0.0.1:8000/
```

## Rebuilding

```bash
git clone https://github.com/Alpistinho/site_ceg
cd site_ceg
make build          # -> _site/
```

## Known gaps

Content that was already dead or unmirrorable upstream is kept as-is: 21 MP3
files, 12 image variants and the 13 `bwg_gallery` URLs.

Content is © Centro Excursionista Guanabara.
