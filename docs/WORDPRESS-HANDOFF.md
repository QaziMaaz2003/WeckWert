# Weckwert Commercial — WordPress site: restore & editing guide

This guide comes with the file **`weckwert-site.wpress`**, a complete copy of the new Weckwert Commercial website made with the *All-in-One WP Migration* plugin. It covers (1) putting the site live on your WordPress/Plesk server, (2) what to check right after, and (3) how to change text, photos, projects and contact details yourself.

**Short version**

1. Install the free *All-in-One WP Migration* plugin on the WordPress site that will host this one (if it isn't already).
2. *All-in-One WP Migration → Import → File*, choose `weckwert-site.wpress`, confirm.
3. Log in with the details in `LOGIN-DETAILS.txt`, change the password, then **Settings → Permalinks → Save Changes**.
4. **Settings → Weckwert Site → Send test email** to confirm contact-form messages arrive.

No paid plugins or licenses are needed — see section 5.

---

## 1. Restoring the site

### Before you start

- **Restoring replaces the whole WordPress site it is run on** — its pages, posts, media, theme, plugins and user accounts. If the target site contains anything you want to keep, first make a backup: *All-in-One WP Migration → Export → File*.
- Requirements: WordPress 6.3 or newer and PHP 7.4 or newer (PHP 8.1–8.3 recommended). Both are standard on a current Plesk server.
- The file is about 47 MB. WordPress must be allowed to accept an upload that large — see "If the import stops or errors" below.

### Importing the file

1. In WordPress admin: **All-in-One WP Migration → Import**.
2. Click **Import From → File** and choose `weckwert-site.wpress`. (You can also drag the file onto the page.)
3. When it asks to confirm that the existing data will be overwritten, click **Proceed**.
4. Wait for **"Your data has been imported successfully!"**, then click **Finish**.
5. WordPress will ask you to log in again (see step 1 of section 2).

### If the import stops or errors

The *Import* page shows the largest file your server accepts ("Maximum upload file size"). If it is below 64 MB, or the import stops part-way, go to Plesk → **Websites & Domains → PHP Settings** for this site and set at least: `memory_limit` 256M, `max_execution_time` 300, `max_input_time` 300, `upload_max_filesize` 128M and `post_max_size` 128M. Save, reload the Import page and try again.

*Note:* in the free version of All-in-One WP Migration the **Backups → Restore** button is a paid feature — use **Import → File** as described above.

---

## 2. First ten minutes after restoring

1. **Log in** at `https://your-domain/wp-admin` using the user name and password in `LOGIN-DETAILS.txt`.
   *The restored site contains the user accounts that were in this file — your previous WordPress logins no longer exist after a restore.*
2. **Change the password**: *Users → Profile → New Password*. Better still: *Users → Add New*, create your own Administrator account, log in as yourself and delete the temporary one.
3. **Save the permalinks**: *Settings → Permalinks → Save Changes* (change nothing, just save). This refreshes the page addresses (`/about/`, `/projects/…`) on your server.
4. **Check the contact form**: *Settings → Weckwert Site*:
   - confirm the phone number, public email and **"Send contact-form messages to"** address (set to `info@weckwertcml.com`);
   - click **Send test email** and check that inbox (and spam). If it does not arrive, see section 4.
5. **Look through the site**: Home, Commercial, Residential, About, Contact and one or two projects, on a computer and a phone.
6. *Settings → Reading*: leave **"Discourage search engines"** **unticked** when you are ready to go public.

The site's own address is detected automatically — you don't need to change any URLs.

---

## 3. Editing the site

Everything is edited in the normal WordPress editor (the block editor). Open **Pages** or **Projects**, click a title, change what you need and press **Update**. Nothing needs code.

### Change the phone number, email, address, footer text or the green "call-to-action" band
**Settings → Weckwert Site.** Changing a value here updates it everywhere (top bar, footer, Contact page, the form, the green band). Empty fields fall back to the built-in text shown in grey.

### Change text on a page
**Pages →** choose the page → click any heading or paragraph and type. The big headline, the small line above it, the intro sentence and the header photo for each page are in the **"Page header options"** box and the right-hand **Featured image** / **Excerpt** boxes:
- *Page title* — used in the menu and browser tab.
- *Big headline in the page header* — the large text (leave empty to use the title).
- *Excerpt* — the intro sentence under the headline.
- *Featured image* — the header photo.

### Change the home page header photo
**Pages → Home →** right sidebar **Featured image** → choose a new picture. Use a wide, high-quality photo (at least 1800 px wide). The photo sits on the right with the green fade on the left, so keep the subject toward the right of the picture.

### Add a new project
1. **Projects → Add New Project.**
2. Type the **title** (for example "The Commerce Center").
3. Tick **Commercial** or **Residential** under *Project Types*.
4. Set the **Featured image** — the photo used on the project's card and as its page header.
5. Write one sentence in **Excerpt** — shown under the title on the project page.
6. Fill in **Project details** below the editor: short title, category, location, years, status label (e.g. "Sold out"), a short highlight for the card (e.g. "82 homes"), and optionally **Home page order**.
7. In the editor, click the **+** (or **Patterns → Weckwert sections → "Weckwert — new project page starter"**) to insert the standard layout: facts strip, overview with highlights, and a photo gallery. Replace the sample text; click **Upload / Media Library** in the gallery to add photos.
8. **Publish.** The project appears automatically on the Commercial or Residential page, in the footer, in the menu drop-down and in "More work" lists.
9. To control the order on the Commercial/Residential pages, set **Order** (box *Page Attributes* on the right) — smaller numbers come first.

### Add photos to an existing project or page
Open it, scroll to the photo gallery, click the gallery and choose **Add** (or **Upload / Media Library**). Photos open larger when a visitor clicks them. To add a gallery anywhere: click **+ → Gallery**, then add the CSS class `wk-gallery wk-gallery--3` under *Advanced → Additional CSS class(es)* (use the *"Weckwert — photo gallery"* pattern to skip this).

### Add or remove a section
Click **+** at the top of the editor → **Patterns → Weckwert sections** and pick one: section heading, text beside a photo, photo gallery, three cards with icons, questions & answers, or a green call-to-action band. Use the block's ⋮ menu to move, duplicate or delete any section.

### Edit the team
**Team →** open a person to change the photo (Featured image), role, "goes by" name, the short line shown on the home page (Excerpt) and the full biography (the editor). **Order** (Page Attributes) controls the sequence. *Add Team Member* adds a new one.

### Edit the menu
**Appearance → Menus →** *Primary*. Keep the *Commercial* and *Residential* items — they automatically list every project of that type in their drop-downs.

### Read contact-form messages
Every message is emailed to the address in *Settings → Weckwert Site* **and** saved under **Contact Messages** in the admin menu. If a message ever fails to email, it is flagged there ("No — check this message") and a warning shows on the dashboard.

### Icons on the cards
The icon on a card comes from a CSS class such as `wk-ic-home`. To change one, click the card (the outer *Group* block) → *Advanced → Additional CSS class(es)* and replace the `wk-ic-…` word. Available icons: building, factory, home, layers, pencil-ruler, hard-hat, map-pin, phone, mail, clock, check-circle, award, dollar, shield-check, users, key, hammer, clipboard, flag, construction, heart, calendar, ruler, file-text, download, image, map, send, trending-up, store, utensils, briefcase, compass.

---

## 4. Contact form & email

- The form is built into the site (the *Weckwert Site Core* plugin). It needs no form plugin and no licence.
- Submissions go to **"Send contact-form messages to"** in *Settings → Weckwert Site* (currently `info@weckwertcml.com`), with the visitor's email as *Reply-To* so you can just press Reply.
- Spam protection: a hidden trap field, a time check, and a limit of 5 messages per hour per visitor — no CAPTCHA to solve.
- **If the test email does not arrive:** some servers don't allow WordPress to send mail directly, or mark it as spam. The fix is to send through a real mailbox: install the free plugin **WP Mail SMTP** (or any SMTP plugin), connect the `info@weckwertcml.com` mailbox (or your mail provider), and click *Send test email* again. Nothing else needs changing.
- The *From* address on these emails is `wordpress@your-domain`. For best delivery, make sure the domain has SPF/DKIM set up for the mail server being used.

---

## 5. What is installed, and licensing

| Component | What it does | Licence / cost |
|---|---|---|
| **Weckwert** theme | The design: header, footer, project pages, styling | Custom, GPL-2.0-or-later — no licence needed |
| **Weckwert Site Core** plugin | Projects & Team sections, *Settings → Weckwert Site*, contact form, redirects from the old site's links | Custom, GPL-2.0-or-later — no licence needed |
| **WordPress** | The platform | GPL |
| *All-in-One WP Migration* | Only used to move/restore the site; not part of the site and not included in the file | Free version is enough |

- **No Elementor, Elementor Pro, ACF, WPForms or any other paid plugin is used**, so there is nothing to renew and no licence has to be transferred.
- Fonts (Libre Baskerville, Manrope) are included with the theme (SIL Open Font License); nothing is loaded from Google.
- Photos are the company's own, from the previous website.
- Keep WordPress and your PHP version up to date as usual. The theme and plugin are self-contained and don't depend on other plugins.

---

## 6. If something looks wrong

| Problem | Fix |
|---|---|
| Pages show "404 Not Found" after restoring | *Settings → Permalinks → Save Changes* (twice if needed). |
| The menu or drop-downs are missing | *Appearance → Menus →* make sure the *Primary* menu is assigned to **Primary menu (header)**. |
| Contact-form email doesn't arrive | Section 4 — send the test email; add an SMTP plugin. Messages are always kept under *Contact Messages*. |
| Pictures look old/cached after an edit | Clear any caching plugin or the Plesk/Cloudflare cache. |
| Old links such as `/?page_id=1753` | They redirect automatically to the new project page. |
| Import gets stuck or says the file is too big | Raise the PHP limits in section 1 (Plesk → PHP Settings), then run the import again. |

---

## 7. For developers

- Source: `wordpress/theme/weckwert/` (theme), `wordpress/plugin/weckwert-core/` (plugin) and `wordpress/build/` (content extraction + seed scripts) in the GitHub repository (`QaziMaaz2003/WeckWert`). The earlier React/Vite version of the site is in `src/` (same design, kept as the design reference).
- Pages, projects and team members are real blocks, so they remain editable; dynamic parts use shortcodes: `[wk_projects]`, `[wk_team]`, `[wk_contact_form]`, `[wk_map]`, `[wk_phone]`, `[wk_email]`, `[wk_address]`.
- All styling is in `assets/css/` (`site.css` base, `blocks.css` for WordPress blocks, `icons.css` generated). Interactivity is one dependency-free file, `assets/js/site.js`.
- PHP 7.4–8.3 compatible. Old WordPress URLs (`?page_id=…`) are redirected using the hidden `_wk_legacy_id` field.
- See `wordpress/build/README.md` to rebuild the site from scratch and re-export the `.wpress`.
