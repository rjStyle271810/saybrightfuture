# PART 10 — APPEARANCE AND NAVIGATION MENUS

Create a dynamic menu builder.

Features:

- Multiple named menus
- Header menu
- Footer menu
- Custom menu locations
- Drag-and-drop sorting
- Nested submenus
- Unlimited logical nesting with practical UI limits
- Menu item labels
- Custom URLs
- Open in new tab
- Menu visibility
- Save and preview

## LEFT PANEL

Collapsible sources:

- Pages
- Blog posts
- Categories
- Services
- Products
- Other content types with public URLs
- Custom links

Each source supports:

- Most Recent
- View All
- Search
- Select All
- Add to Menu

Do not include non-public detail modules such as Testimonials, FAQs or Banners as individual page-link sources unless explicitly configured with public routes.

## RIGHT PANEL

Display the menu tree.

Allow:

- Drag to reorder
- Drag right to nest
- Drag left to unnest
- Expand item settings
- Edit label
- Remove item
- Save menu

The frontend must fetch menus dynamically.

Menu names and locations must also be database-driven.

---


# PART 11 — GENERAL SETTINGS

Place General Settings and Authentication Settings immediately after Dashboard.

General Settings must use dynamic ACF-style field groups.

Include:

- Website name
- Tagline
- Logo
- Dark logo
- Favicon
- Contact email
- Phone
- Address
- Business information
- Social media links
- Default SEO settings
- Website timezone
- Date format
- Locale
- Footer content

## SOCIAL LINKS

Allow users to select a social platform and enter its URL.

Prevent duplicate selections where uniqueness is required.

Example:

If Facebook is already selected, disable Facebook in subsequent platform selectors.

Store social platform identifiers and links in structured database records.

---


# PART 12 — AUTHENTICATION SETTINGS

Create a dedicated Authentication Settings module using ACF-style configurable fields.

Include separate tabs for:

- Login
- Registration
- Forgot Password
- Reset Password
- Email Verification

Allow authorized administrators to manage:

- Heading
- Description
- Logo
- Background image
- Side image
- Button labels
- Supporting content
- Registration availability
- OAuth button visibility

Never allow editable authentication text to bypass security or authorization controls.

Use the website's brand colors and logo.

---

