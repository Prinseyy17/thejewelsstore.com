# The Jewels Store — weekly site check

A visitor's-eye check of https://thejewelsstore.com that runs every Monday at about 9:00 (scheduled task **"The Jewels Store – weekly site check"** in the Claude app's *Scheduled* section). It only reads the site: it never signs in, never changes anything, and **never places an order** (every checkout submission is blocked inside the test browser).

## What it tests

| Test | What it does |
|---|---|
| Smoke (`lib/smoke.mjs`) | 11 pages (home, shop, rings, ready to ship, search, a product, a price-on-request piece, FAQs, cart, checkout, a 404) on desktop and phone: page status, script errors, broken images, sideways scrolling, and a real **Add to cart** click that must put the item in the basket. |
| Prices (`lib/curcheck.mjs`) | In **AED** and **USD**: the first four Shop prices, the ribbon pendant's price, and the cart and checkout subtotal / VAT / total and payment options. |
| Quick view (`lib/qv.mjs`) | Opens quick view on the Silver page on desktop and phone; it must open and show a price. |
| Screenshots (`lib/shots.mjs` + `lib/imgdiff.mjs`) | 26 screenshots (home, shop, rings, a product, a quote piece; four screen sizes, plus full-page shop and product) compared pixel by pixel with the previous run. |

## Results

Each run gets a folder in `runs/` named by date and time, with `summary.md` (plain-language result: **ALL OK**, **CHANGES** or **PROBLEMS**), `summary.json`, and all screenshots. `runs/latest.txt` names the newest run. The last 8 runs are kept; older ones are deleted automatically.

Each run is compared with the **previous** run, so a change is reported once, in the week it happens.

## Running it by hand

```powershell
cd site-checks
node weekly-check.mjs
```

It takes about 15–25 minutes. It needs Node.js and Google Chrome (at `C:\Program Files\Google\Chrome\Application\chrome.exe`). If `node_modules` is missing, run `npm install` in this folder first.

## Notes

- "Related products" on product pages are chosen at random, so small changes there are normal.
- The owner adding products or changing prices shows up as a change; that's expected.
- SiteGround's bot check sometimes interrupts a page; the screenshot step retries automatically.
- The scheduled task runs only while the Claude app is open and the computer is awake; if it's missed, it runs at the next launch.
