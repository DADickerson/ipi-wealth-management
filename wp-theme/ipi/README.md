# IPI Wealth Management WordPress theme

A classic PHP theme built from the approved static site (`IPI Wealth Managment/`). It uses UIkit 3, and every page is edited through Advanced Custom Fields PRO.

## Install

1. Install and activate **Advanced Custom Fields PRO**.
2. Upload `ipi.zip` under Appearance → Themes → Add New → Upload, then activate it.
3. Go to **Tools → IPI Setup → Import content**. This step:
   - imports the photos into the Media Library
   - creates Home, Solutions (with Compliance, Technology, Operational Support, Investment Solutions and Marketing under it), News & Insights and Let's Connect, with all their sections
   - adds 10 placeholder articles in three categories
   - builds the three menus and fills in Site Settings
   - sets Home as the front page and News & Insights as the posts page

   You can run it again safely. Anything that already exists is left alone.

## Where things are edited

| What | Where |
|---|---|
| Page content | Edit the page → **Page Sections**. Add, remove or drag sections into a new order. |
| Header menu, login links, footer columns | Appearance → Menus (Main Menu, Login Links, Footer Columns). A footer column titled "Contact" gets the `#contact` anchor. |
| Phone, email, address, hours, BrokerCheck, LinkedIn | **Site Settings → Contact** |
| Photo band above the footer | **Site Settings → Call to Action**. A page's Call to Action section can override it. |
| Contact form recipient and "I am…" choices | **Site Settings → Forms** |
| Article disclosure | **Site Settings → Articles** |
| Firm line, disclosure documents, legal text | **Site Settings → Footer & Disclosures**. A document without a link shows as plain text until it's uploaded. |
| "Explore Other Solutions" cards | Built automatically from the pages under Solutions. Set each page's **Card tagline** (and optionally a card photo) in its sidebar. |
| News featured story | The newest post marked *Stick to the top of the blog*, or else the newest post. |
| Article author line | The **Author line** box on each post |

## Fixes compared with the static build

- **One hero per solution page.** The static pages had separate desktop and mobile heroes, which meant two `<h1>`s and duplicate content. Each page now has a single responsive hero.
- **Gold divider.** Every striped divider reused the SVG pattern id `diagonalPattern`, so the gold divider rendered navy. Each divider now gets its own id.
- **Marketing list.** The benefits list on the Marketing page had the whole footer menu pasted into it. It now has only the five benefits.
- **Solutions pills.** These used a UIkit switcher that pointed at an element that didn't exist. They're now plain smooth-scroll jump links.
- **Contact form.** The form was demo-only and sent nothing. It now sends a real email with a nonce, a honeypot, validation and a confirmation message. It doesn't store submissions.
- **Share links.** The LinkedIn share link had an empty URL. Share links now carry the article's real address.
- **News.** Filtering and paging were done in JavaScript over 15 hard-coded cards. They now use real category pages and pagination.
- **Shared header and footer.** The menus and footer were hand-copied into all 10 pages. They're now edited once.
- **Cleanup.** Leftover inline `.info-box` CSS was removed. WordPress serves resized images, so pages no longer load full-size photos.

## Placeholders still to supply

- Professional and Advisor login URLs, and the LinkedIn URL (Menus and Site Settings)
- Disclosure document links: Form CRS, Reg BI, Privacy and the others
- "[Placeholder: XX] years" on the home page's second card and in the scroller
- Office hours
- Wealthbox bullet points
- The multi-custodial intro on the Technology page
- The second feature block, which has no photo yet, on Operational Support, Investment Solutions and Marketing
- The "Why Work With Us" text on Operational Support
- The article disclosure wording, to be confirmed with compliance
- All sample articles
- The Investment Solutions and Marketing accordions, which repeat the Operational Support copy in the static build

## Structure

```
inc/        setup, helpers, ACF options page, field groups (keys: field_{group}_{parent}_{name}), forms, importer
template-parts/sections/    one file per Page Sections layout (split_hero → split-hero.php)
template-parts/components/  page hero, CTA band, news card
home.php    News & Insights and category pages
single.php  articles
page.php    pages built from sections
```
