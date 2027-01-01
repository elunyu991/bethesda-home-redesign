# bethesda-home-redesign

Home page redesign for Bethesda Hospital Soroti (WordPress child theme `bethesda-child`).
The live site is not changed by anything in this repository.

## Files

| File | What it is |
|---|---|
| `index.html` | Full preview of the new home page. Open it in a browser. One self-contained file (styles, script and photos are inside). |
| `bethesda-child/` | Child theme source files (`Template: bethesda`). Home page only. |
| `bethesda-child.zip` | Ready to upload in WordPress: Appearance > Themes > Add New > Upload Theme. |
| `bethesda-child/screenshot.png` | Theme thumbnail (1200 x 900) shown in Appearance > Themes. |
| `HOME-PAGE-INSTALL.md` | Install steps, link table, how to edit the text and hero slides in the Customizer, and the placeholder text and photos to replace. |

## What the home page has

Top bar, header, hero photo slideshow, info strip, 6 service cards and Why Bethesda.
Build 2 adds 8 sections: announcement bar, stats band, latest news and updates, upcoming events and health days, meet our team, patient voices, insurance partners band, visiting hours and location.
Build 3 (version 1.2.0) changes the hero to a full-width photo slideshow with 4 slides. Each slide has its own photo, label, headline, one line of text and one button. It fades every 6 seconds, has dots and a pause/play button, loads slides 2 to 4 only when needed, and respects reduced motion. Plain JavaScript, no jQuery and no slider plugin.
Then the red call band and footer.

Build 3.1 (version 1.2.1) adds photos to the 4 "Meet our team" cards. The photos are the hospital's own public team photos from the live home page "Our Team" row (Sarah Amayo, Stella Asima, Mr Emmanuel Wamala, Ms Diana Agwang), compressed into `assets/img/team-1.jpg` to `team-4.jpg`. Each staff photo is now chosen from the Media Library in the Customizer.

Build 3.2 (version 1.2.2) gives the team cards a cleaner design: rounded white cards with a soft shadow, a green-to-lime line under the photo, small red capital role text, and a small lift and photo zoom on mouse hover (off with reduce motion). The theme also has a `screenshot.png` (1200 x 900) that WordPress shows in Appearance > Themes.

All editable text and the 4 slide photos are in WordPress: Appearance > Customize > **Bethesda Home Page**.
The 4 photos in the zip are sample photos (AI-made). Replace them with real Bethesda photos you have consent to use.
