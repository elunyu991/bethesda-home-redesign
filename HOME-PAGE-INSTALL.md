# How to install the Bethesda Child theme (home page redesign)

Prepared for: Elunyu Aaron, Systems Administrator, Bethesda Hospital Soroti
Date: 1 January 2027
File to upload: `bethesda-child.zip` (in this project folder)
Version: 1.2.2

---

## 1. What this theme does

- It adds a new theme called **Bethesda Child**. It is a child of the current **Bethesda** theme.
- It changes the **look of the HOME PAGE only**: the mockup header, hero image, service cards, "Why Bethesda" block, red call band and footer.
- Every other page keeps the old Bethesda look. Menus, links and page content stay the same.
- It does not edit the parent theme. It does not change the database, posts, pages or settings.
- The hero is a **full-width photo slideshow** with 4 slides. Each slide has its own photo, label, headline, one line of text and one button. The 4 photos are inside the theme folder (`assets/img/hero.jpg`, `hero-2.jpg`, `hero-3.jpg`, `hero-4.jpg`). You can replace them from the Customizer with photos from the Media Library. No manual file upload is needed.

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
8. **Meet our team** (4 staff cards with photos).
9. **Patient voices** (3 quotes).
10. **Insurance partners band** (link to `/insurance-partners/`).
11. **Visiting hours and location** (with an "Open in Google Maps" link).
12. Red call band and footer.

No new plugins. No slider plugin. The theme loads one small script (`assets/js/home.js`, about 4 KB). It opens the menu on phones and runs the hero slideshow. All new styles stay under `body.bhs-home`, so other pages do not change.

### How to change the words (no code)

1. Log in at `https://bethesdahospitalsoroti.com/wp-admin`.
2. Go to **Appearance > Customize**.
3. Click **Bethesda Home Page**.
4. Open one group, for example **Announcement bar (What's new)** or **Stats band**.
5. Change the field. Click **Publish** at the top.

Every section has its own group of fields. Leave a link field empty to hide that link. Clear a Title or Name field to hide that card.

---

## 1c. What update 1.2.0 adds (build 3): the hero photo slideshow

The hero is now a full-width photo slideshow with **4 slides**. Each slide fills the whole hero area, edge to edge. The photo sits behind the text. A deep-green gradient covers the photo, so the text stays easy to read on light or busy photos.

- Slides change with a **smooth fade every 6 seconds**. The text does not move around the page.
- Small **dots** at the bottom left let a visitor pick a slide.
- A **pause/play button** sits next to the dots. The slideshow also pauses while the mouse is over the hero, and while the keyboard focus is inside the hero.
- Slide 1 loads at once. Photos 2 to 4 load only when they are needed, to save mobile data. Each photo is compressed: about 78 KB to 135 KB.
- If a visitor turned on "reduce motion" in their device settings, they see slide 1 only. The slideshow does not change by itself.
- If JavaScript is off, slide 1 still shows with its text and button.
- No jQuery and no slider plugin.

### How to edit the 4 slides

1. Go to **Appearance > Customize > Bethesda Home Page**.
2. Open **Hero slide 1**, **Hero slide 2**, **Hero slide 3** or **Hero slide 4**.
3. **Slide N: background photo**: click **Select image** (or **Change image**) and pick a photo from the Media Library. The photo should be wide (landscape), at least 1600 pixels wide, and as small as possible (under 300 KB). Leave it empty to keep the built-in sample photo.
4. **Small label above the headline**: short words in capital letters, for example `Maternity and Child Care`.
5. **Headline**: type `<br>` for a new line. Put `<em>word</em>` around one word to show that word in lime green. Example: `Safe care for <em>mother</em> and baby.`
6. **One short line of text**: one or two lines. Keep it short.
7. **Button text** and **Button link**: the button shows only when both fields have text. Clear the button text to hide the button on that slide.
8. Click **Publish**.

To remove a slide: clear its label, headline and text. The theme then skips it.

**Built-in sample photos:** the 4 photos in the zip are samples. They are AI-made pictures, not real Bethesda staff or patients. A small tag on the slide says "Sample photo: replace". The tag goes away when you choose a real photo in the Customizer.

---

## 1d. What update 1.2.1 adds: photos in "Meet our team"

The 4 staff cards now show a **photo** at the top of each card. The photo fills the top of the card, so the face is easy to see. Under the photo are the name and the role.

The 4 staff cards now show the same people as the "Our Team" row on your live home page. The 4 photos are the photos from your live site (`/wp-content/uploads/2022/02/`), copied and compressed into the theme folder (`assets/img/team-1.jpg` to `team-4.jpg`, 16 KB to 27 KB each). Names, roles and photos checked 1 January 2027.

| Card | Name | Role | Photo file |
|---|---|---|---|
| 1 | Sarah Amayo | Nurse | `team-1.jpg` |
| 2 | Stella Asima | Nurse | `team-2.jpg` |
| 3 | Mr Emmanuel Wamala | Accountant | `team-3.jpg` |
| 4 | Ms Diana Agwang | Human Resource / Finance Manager | `team-4.jpg` |

Your live management page has no photos for Dr Emuku Juventine and Dr Elizabeth Akurut. They stay on the management page. If you want them on the home page, add them in the Customizer and add their photos.

### How to change a staff photo

1. Go to **Appearance > Customize > Bethesda Home Page**.
2. Open **Meet our team**.
3. **Staff N: photo**: click **Select image** (or **Change image**) and pick a photo from the Media Library. A square photo works best (for example 500 x 500 pixels). Leave it empty to use the built-in team photo.
4. Change the **Staff N: name** and **Staff N: role** fields if needed. Clear a Name field to hide that card.
5. Click **Publish**.

**Keep the photo and the name together.** If you change a name, also change the photo, so the face and the name match the same person.

**Design of the cards (update 1.2.2):** each card is white with rounded corners and a soft shadow. A thin green-to-lime line sits at the bottom of the photo. The role is small red capital letters under the name. On a computer, the card lifts a little and the photo zooms a little when the mouse is over it. If a visitor turned on "reduce motion", the card does not move. The section also keeps 4 columns on a wide screen, 2 columns on a tablet and 1 column on a phone.

The theme folder now has a `screenshot.png` (1200 x 900). WordPress shows it in **Appearance > Themes**, so the theme is easy to find in the list.

---

## 2. Preview the look first (no upload)

1. Open the folder `preview` in this project folder.
2. Double-click `index.html`. It opens in your browser. This is the new home page look.
3. It is one self-contained file (styles, script and photos are inside). It works offline. Fonts load from Google when you are online.
4. It uses the same CSS and the same links as the child theme.
5. Let the hero sit for 6 seconds: the slides fade. You can also click the dots and the pause button.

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
| Book Appointment (header) | `/request-an-appointment/` |
| Hero slide 1 button: Book Appointment | `/request-an-appointment/` |
| Hero slide 2 button: Explore Maternity | `/maternity/` |
| Hero slide 3 button: Request an Appointment | `/request-an-appointment/` |
| Hero slide 4 button: Call Ambulance | calls `tel:+256704088128` |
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
- Hero slideshow: the first photo fills the hero and the text is easy to read. Wait 6 seconds: the next slide fades in. Click a dot: that slide shows. Click the pause button: the play symbol shows and the slides stop changing. Press the play symbol: the slides change again. Move the mouse over the hero: the slides wait. Without a mouse: press Tab until a dot has the focus: the slides wait.
- Hero on a phone: the photo still fills the hero, the text stays readable, and the dots and pause button are above the green info strip.
- Browser tab hidden: the slideshow stops by itself. That is normal.
- Change one field in **Appearance > Customize > Bethesda Home Page** and click **Publish**. Check the home page shows your new text.
- On a phone: the stats band shows 2 columns, and the news, events, team and quote cards show 1 per row.
- "Book Appointment": opens the appointment request page.
- Check a few other pages (About, Contact, Request an Appointment, a service page). They must still have the old look, and the old forms must still work.
- Check the page title in the browser tab and the page source. Yoast and Google Analytics must still be in the code (they come from `wp_head()`).
- Look at the browser console (press F12). There should be no red errors.

**Good to know:**

- The header menu uses your real WordPress menu if the parent theme has a menu location named `primary`, `main-menu`, `menu-1`, `header`, `main_menu` or `main`. If none of these names match, the theme shows a simple menu: Home, About Us, Services, Contact. Tell me the real location name, or send a screenshot of **Appearance > Menus** if the menu looks too short.
- The parent theme folder name must be `bethesda` (the `Template:` line in `style.css`). You can confirm in **Appearance > Theme File Editor**, or by looking at the folder `wp-content/themes/bethesda` in cPanel File Manager.
- The 4 hero photos are compressed: 77 KB to 128 KB each. Slide 1 loads first; the other 3 load later.
- The theme loads the parent stylesheet and the Google Fonts (Montserrat, Raleway), as planned.

---

## 7b. Placeholder content Aaron must replace

The home page never shows a made-up fact as real. The items below are samples, or facts taken from your live site that need a check. Change each one in **Appearance > Customize > Bethesda Home Page**.

| Item on the page | What it shows now | Customizer group | What to do |
|---|---|---|---|
| Hero slide 1 photo | Sample photo `hero.jpg` (a doctor and a patient in a corridor) + the tag "Sample photo: replace" | Hero slide 1 | Replace with a real Bethesda photo, for example a doctor or nurse with a patient. Get the patient's written consent to use the photo. |
| Hero slide 2 photo | Sample photo `hero-2.jpg` (a midwife with a mother's baby) + the tag "Sample photo: replace" | Hero slide 2 | Replace with a real Bethesda maternity photo. Get written consent from anyone whose face shows. |
| Hero slide 3 photo | Sample photo `hero-3.jpg` (a reception desk) + the tag "Sample photo: replace" | Hero slide 3 | Replace with a real photo of the Bethesda reception, the building or the outpatient area. |
| Hero slide 4 photo | Sample photo `hero-4.jpg` (a nurse with a child and an ambulance) + the tag "Sample photo: replace" | Hero slide 4 | Replace with a real Bethesda ambulance or outreach photo. Get written consent from anyone whose face shows. |
| Hero slide text (4 slides) | Slide 1: the same hero words as before. Slides 2 to 4: safe words that use facts from your live service pages (maternity care, open 24 hours, ambulance number). | Hero slide 1 to 4 | Read all 4 slides and change the words so they fit your hospital today. Do not add numbers or facts that are not true. |
| Announcement bar | "New ultrasound machine in maternity, January 2027" (your example) | Announcement bar (What's new) | Confirm it is true, or write the real news line. A link is optional. |
| Stat 1 | 24/7 — Emergency and outpatient services open | Stats band | From your live About page: "services are open 24 hours a day". Confirm. |
| Stat 2 | 45+ — Professional staff | Stats band | From your live About page: "over 45 professional staff". Update if the number changed. |
| Stat 3 | 56 — Inpatient beds | Stats band | From your live About page: "56 bed capacity". Update if it changed. |
| Stat 4 | Ambulance — On call, day and night | Stats band | Confirm. The ambulance number is on the site. |
| Fallback news cards (3) | Free immunization every Monday; services open 24 hours; ambulance on call | Latest news and fallback updates | These show ONLY when there are no WordPress posts. They use facts from your live site and news posts. Check them. |
| Event cards (3) | "Health day (sample)", "Health talk (sample)", "Community outreach (sample)" | Upcoming events and health days | All 3 are samples. Replace them with real events or health days. Clear a Title field to hide that card. |
| Team cards (4) | Sarah Amayo (Nurse), Stella Asima (Nurse), Mr Emmanuel Wamala (Accountant), Ms Diana Agwang (Human Resource / Finance Manager), each with a photo | Meet our team | Names, roles and photos come from your live home page "Our Team" row (checked 1 January 2027). The photos are your own public staff photos, copied into the theme and compressed. Confirm the 4 people are still on the team. To change a person, change the name, the role and the photo together (the photo field now uses the Media Library). |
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
