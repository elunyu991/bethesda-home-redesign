# How to install the Bethesda Child theme (home page redesign)

Prepared for: Elunyu Aaron, Systems Administrator, Bethesda Hospital Soroti
Date: 1 January 2027
File to upload: `bethesda-child.zip` (in this project folder)
Version: 1.1.0

---

## 1. What this theme does

- It adds a new theme called **Bethesda Child**. It is a child of the current **Bethesda** theme.
- It changes the **look of the HOME PAGE only**: the mockup header, hero image, service cards, "Why Bethesda" block, red call band and footer.
- Every other page keeps the old Bethesda look. Menus, links and page content stay the same.
- It does not edit the parent theme. It does not change the database, posts, pages or settings.
- The hero image is inside the theme folder (`assets/img/hero.jpg`). No Media Library upload is needed.

**Before you upload:** free space on the disk and take a backup. These are your steps, after you look at the preview. The account was over quota (about 14.7 GB of 10 GB), so a new upload can fail until space is free. See `hosting-and-backup-notes.md`, section 7.

---

## 1b. What this update adds (build 2)

The home page now has 8 more sections. All 6 old blocks (top bar, header, hero, info strip, 6 service cards, Why Bethesda, red call band, footer) are still there. Order of the page:

1. Top bar, header and the new **announcement bar** ("What's new").
2. Hero and info strip.
3. **Stats band** (4 short facts).
4. Our Services (6 cards).
5. Why Bethesda.
6. **Latest news and updates** (3 latest posts, or a fallback list when there are no posts).
7. **Upcoming events and health days** (3 cards).
8. **Meet our team** (4 staff cards).
9. **Patient voices** (3 quotes).
10. **Insurance partners band** (link to `/insurance-partners/`).
11. **Visiting hours and location** (with an "Open in Google Maps" link).
12. Red call band and footer.

No new plugins. No sliders. The theme still loads one small script for the menu button only. All new styles stay under `body.bhs-home`, so other pages do not change.

### How to change the words (no code)

1. Log in at `https://bethesdahospitalsoroti.com/wp-admin`.
2. Go to **Appearance > Customize**.
3. Click **Bethesda Home Page**.
4. Open one group, for example **Announcement bar (What's new)** or **Stats band**.
5. Change the field. Click **Publish** at the top.

Every section has its own group of fields. Leave a link field empty to hide that link. Clear a Title or Name field to hide that card.

---

## 2. Preview the look first (no upload)

1. Open the folder `preview` in this project folder.
2. Double-click `index.html`. It opens in your browser. This is the new home page look.
3. It is one self-contained file (styles, script and photo are inside). It works offline. Fonts load from Google when you are online.
4. It uses the same CSS and the same links as the child theme.

You can also preview inside WordPress, before you activate. See step 3.

---

## 3. Upload the zip in WordPress admin

1. Log in at `https://bethesdahospitalsoroti.com/wp-admin`.
2. Go to **Appearance > Themes**.
3. Click **Add New** (or **Add New Theme**).
4. Click **Upload Theme**.
5. Click **Choose File**, pick `bethesda-child.zip`, then click **Install Now**.
6. Wait for "Theme installed successfully".
7. Click **Live Preview**. This shows how your site looks with Bethesda Child, without changing the live site. Check the home page, then click around to some other pages.

If the upload fails with a disk or write error, the disk is full. Free space first (for example, clear old mail or raise the disk limit with the host). Then try again.

---

## 4. Activate (make the new look live)

1. In **Live Preview**, click **Activate & Publish**.
2. Open `https://bethesdahospitalsoroti.com/` in a new tab. Check you see the new home page.
3. Click **About Us** or **Contact** in the menu. These pages should still have the old look.

---

## 5. Switch back to the old theme in one click

1. Go to **Appearance > Themes**.
2. Find the **Bethesda** theme (the old one).
3. Click **Activate**.

The old home page comes back at once. Nothing else needs to change.

To remove the child theme completely: switch back to Bethesda as above, then click **Bethesda Child > Theme Details > Delete**. The parent theme is not touched.

---

## 6. Links used on the new home page (please confirm)

These page addresses were read from your live sitemap. Tell me if any should point to a different page.

| Button or card | Page address |
|---|---|
| Book Appointment (header, hero) | `/request-an-appointment/` |
| Maternity Care | `/maternity/` |
| Immunization & Family Planning | `/anc-family-planning/` |
| Dental Care | `/dental-clinic/` |
| General Surgery | `/general-surgery/` |
| Internal Medicine | `/internal-medicine/` |
| Physiotherapy | `/physiotherapy/` |
| Footer: About Us | `/about-bethesda/` |
| Footer: News | `/newsletters/` |
| Footer: Contact | `/contact/` |
| Top bar: Ambulance | `/ambulance/` not linked; it calls `tel:+256704088128` |
| Footer: Privacy Policy | `/privacy-policy/` (same as the live footer; it is 404 today, see the audit) |
| Footer: Usage Policy | `/usage-policy/` (same as the live footer; it is 404 today, see the audit) |
| Latest news: each card | its own post link (the 3 newest posts) |
| Latest news: All news | the WordPress posts page if one is set in Settings > Reading; else `/newsletters/` |
| Insurance band: View insurance partners | `/insurance-partners/` |
| Opening in Google Maps | Google Maps search for "Bethesda Hospital Soroti, Serere Road, Soroti" |

If a page is not found in WordPress, its card link falls back to `/contact/`. No card gives a broken link.

---

## 7. What to check after you upload

**In Live Preview, then again after Activate:**

- Home page opens and looks like `preview/index.html`.
- Menu: click each link. Check every item goes to the right page.
- Menu drop-downs: move the mouse over a menu item with children. The sub-items show.
- On a phone (or a narrow browser window): the menu button at the top opens and closes the menu. The page has one column.
- Phone links: the top bar number, the ambulance number, the "Need help now?" box and the red call box start a call on a phone.
- Email link: opens a new message to `info@bethesdahospitalsoroti.com`.
- The 6 service cards: "Learn more" opens the right page.
- New sections: check the announcement bar under the header. Check the stats band shows 4 items. Check the news section shows 3 cards (real posts, or the fallback list). Check the 3 event cards, 4 staff cards, 3 quotes, the insurance band and the visiting hours block.
- Change one field in **Appearance > Customize > Bethesda Home Page** and click **Publish**. Check the home page shows your new text.
- On a phone: the stats band shows 2 columns, and the news, events, team and quote cards show 1 per row.
- "Book Appointment": opens the appointment request page.
- Check a few other pages (About, Contact, Request an Appointment, a service page). They must still have the old look, and the old forms must still work.
- Check the page title in the browser tab and the page source. Yoast and Google Analytics must still be in the code (they come from `wp_head()`).
- Look at the browser console (press F12). There should be no red errors.

**Good to know:**

- The header menu uses your real WordPress menu if the parent theme has a menu location named `primary`, `main-menu`, `menu-1`, `header`, `main_menu` or `main`. If none of these names match, the theme shows a simple menu: Home, About Us, Services, Contact. Tell me the real location name, or send a screenshot of **Appearance > Menus** if the menu looks too short.
- The parent theme folder name must be `bethesda` (the `Template:` line in `style.css`). You can confirm in **Appearance > Theme File Editor**, or by looking at the folder `wp-content/themes/bethesda` in cPanel File Manager.
- The hero image is a 1.4 MB file. It is already saved in a web format. It can be compressed later to make the page faster.
- The theme loads the parent stylesheet and the Google Fonts (Montserrat, Raleway), as planned.

---

## 7b. Placeholder content Aaron must replace

The home page never shows a made-up fact as real. The items below are samples, or facts taken from your live site that need a check. Change each one in **Appearance > Customize > Bethesda Home Page**.

| Item on the page | What it shows now | Customizer group | What to do |
|---|---|---|---|
| Announcement bar | "New ultrasound machine in maternity, January 2027" (your example) | Announcement bar (What's new) | Confirm it is true, or write the real news line. A link is optional. |
| Stat 1 | 24/7 — Emergency and outpatient services open | Stats band | From your live About page: "services are open 24 hours a day". Confirm. |
| Stat 2 | 45+ — Professional staff | Stats band | From your live About page: "over 45 professional staff". Update if the number changed. |
| Stat 3 | 56 — Inpatient beds | Stats band | From your live About page: "56 bed capacity". Update if it changed. |
| Stat 4 | Ambulance — On call, day and night | Stats band | Confirm. The ambulance number is on the site. |
| Fallback news cards (3) | Free immunization every Monday; services open 24 hours; ambulance on call | Latest news and fallback updates | These show ONLY when there are no WordPress posts. They use facts from your live site and news posts. Check them. |
| Event cards (3) | "Health day (sample)", "Health talk (sample)", "Community outreach (sample)" | Upcoming events and health days | All 3 are samples. Replace them with real events or health days. Clear a Title field to hide that card. |
| Team cards (4) | Dr Emuku Juventine (Managing Director), Dr Elizabeth Akurut (Paediatrician / Director), Mr Emmanuel Wamala (Accountant), Ms Diana Agwang (Human Resource / Finance Manager) | Meet our team | Real names and roles from your live `/hospital-management-team/` page (checked 1 January 2027). Confirm they are still right. The live site has no staff photos, so cards show initials. The Photo address field is optional. |
| Patient voices (3) | Text that starts "Example text: ..."; names like "Patient, maternity ward (example)" | Patient voices | All 3 are examples. Replace them with real words from patients who agreed in writing. Clear a Quote field to hide that card. |
| Insurance partner names | AAR, ICEA, UAP, Sanlam, Prudential, Liberty, Jubilee, Henner, Britam Uganda, MSH International, International Medical Link, Case Medinsurance | Insurance partners band | Read from the logos on your live `/insurance-partners/` page. Confirm the list is current and spelled right. |
| Visiting hours | "Placeholder: visiting hours are not published on the current site..." | Visiting hours and location | Your live Visitors page is empty, so there are no hours to copy. Put the real visiting hours here. |
| Opening hours | Outpatient and emergency services are open 24 hours a day, every day | Visiting hours and location | From your live About page. Confirm. |
| Google Maps link | Google Maps search for the hospital address | Visiting hours and location | Press it and check it opens the right place. Paste the exact pin link if you have one. |

Also: the **All news** button goes to your posts page if one is set (Settings > Reading), else to `/newsletters/`. Change it in **Latest news and fallback updates**.

### How to post real news

The news section shows the 3 latest WordPress posts. Your newest post is from May 2022, so old posts will show until you add new ones.

1. In `/wp-admin`, go to **Posts > Add New**.
2. Add a title and a short text. Add a Featured image if you have one (under 200 KB).
3. Click **Publish**.

Do this when there is news. The 3 newest posts show on the home page with date, title, short excerpt, image and link. When you add the first post, the fallback update cards stop showing by themselves.

---

## 8. If something looks wrong

1. **Appearance > Themes > Bethesda > Activate.** The old site is back in one click.
2. Tell me what you saw, on which page, and on which screen size. Send a screenshot if you can.
3. Do not edit the child theme files on the live server while testing. I will send a new zip.
