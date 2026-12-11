# Ferne Pay WordPress theme

A custom classic WordPress theme for **Ferne Pay**, an independent card payment and merchant services broker in Wolverhampton.

![Theme screenshot](screenshot.png)

## Install

1. Zip the repository contents (or clone it) into `wp-content/themes/fernepay/`.
2. In WordPress go to **Appearance > Themes** and activate **Ferne Pay**.
3. Recommended setup:
   - **Settings > Reading**: set "Your homepage displays" to *A static page*, choose a page called *Home* (its content, if any, appears in the "Welcome" section), and a *News* page for posts.
   - **Settings > Permalinks**: choose *Post name*.
   - **Appearance > Menus**: create a menu and assign it to *Primary menu*. Links such as `/#services`, `/#reviews` and `/#quote` jump to homepage sections.
   - Create a *Contact Us* page and pick the **Contact page** template.

Requires WordPress 6.0+ and PHP 7.4+.

## Homepage sections

All text is editable in **Appearance > Customize > Ferne Pay**:

| Section | Anchor | Customizer section |
| --- | --- | --- |
| Hero with "Save up to 70%" badge and card logos | | Homepage: hero |
| Trust strip | | Homepage: hero |
| Welcome to Ferne Pay | `#about` | Homepage: welcome |
| "Are you getting the best deal" banner | | Homepage: banner and benefits |
| Benefits and "We will buy out your existing contract" badge | | Homepage: banner and benefits |
| Services (4 cards) | `#services` | Homepage: services |
| How it works (3 steps) | `#how-it-works` | Homepage: how it works |
| Testimonials | `#reviews` | Testimonials (admin menu) |
| Enquiry form | `#quote` | Enquiry form |
| Latest news (when posts exist) | | |

Contact details (phone, email, address, social links) live in **Customize > Ferne Pay > Contact details** and are used in the top bar, footer and enquiry section.

The section order can be changed with the `fernepay_home_sections` filter.

## Testimonials

Add reviews under **Testimonials** in the admin menu: title = customer name, content = the quote, excerpt = an optional bold headline, plus a *Business name* field and an optional photo/logo (featured image). Until one is added, the theme shows the existing Party Angels review from the Ferne Pay leaflet.

## Enquiry form

The built-in form emails enquiries to the address in **Customize > Ferne Pay > Enquiry form** (or the site admin email). It uses a honeypot and minimum-time check against spam. Install an SMTP plugin (e.g. WP Mail SMTP) so emails are delivered reliably.

To use a form plugin instead, paste its shortcode (Contact Form 7, WPForms, Gravity Forms…) into the *Form plugin shortcode* setting. Developers can hook `fernepay_enquiry_submitted` to send enquiries to a CRM.

## Brand

- Green `#3db54a`, blue `#0066ad`, bright blue `#1e88e5`, charcoal `#2f3337`
- Font: Poppins (Google Fonts)
- Logo mark is inlined from `assets/img/logo-original.svg`. Upload a logo under **Customize > Site Identity** to replace the header logo.

## Structure

```
style.css               Theme header
functions.php           Setup, assets, menus
inc/                    Customizer, helpers, testimonials, enquiry form
template-parts/home/    One file per homepage section
page-templates/         Contact page, full width
assets/css|js|img       Styles, scripts, fern and logo artwork
```
