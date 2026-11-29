# PART 3 — ADMIN DASHBOARD DESIGN

Design reference:
https://apex-shadcn.dashboardpack.com/

Use this as visual inspiration only.

Recreate the premium admin dashboard experience using Bootstrap 5 and custom CSS.

Do not copy Tailwind dependencies.

Required design:

- Modern collapsible sidebar
- Sticky top navigation
- Breadcrumb navigation
- Attractive dashboard widgets
- Responsive data tables
- Search, filters and pagination
- Beautiful cards and forms
- Accessible colors and contrast
- Dark and light modes
- Gradient themes
- Smooth transitions
- Loading skeletons
- Toast notifications
- User dropdown
- Notification dropdown
- Mobile sidebar drawer
- Clean typography
- Professional empty states
- Attractive error states

Use an app-shell architecture.

When navigating between admin modules, preserve the sidebar, topbar, theme and global state.

Only the relevant page content should change.

Do not perform unnecessary full-page reloads.

---


# PART 13 — THEMES AND PROFILE

Create an attractive My Profile screen.

Include:

- Profile photo upload
- Name
- Email
- Bio
- Password change
- Session information
- Appearance preferences

## THEME SYSTEM

Provide:

- 10 gradient presets
- 10 solid-color presets
- 2 brand-logo-derived presets
- Light mode
- Dark mode

Themes must be accessible with appropriate contrast.

Provide theme selection in:

- My Profile
- Topbar shortcut

Persist each user's preferences.

Use CSS variables rather than Tailwind.

Theme changes should apply immediately without a full reload.

---


# PART 14 — NOTIFICATIONS

Create a database-backed notification system.

Display notification icon in the topbar.

Support:

- Unread count
- Read / unread
- Mark all as read
- Notification detail
- Notification preferences
- Pagination
- Notification links
- Relevant timestamps

Initial notification events:

- New form submission
- New user registration
- Content published
- Content awaiting approval
- Failed important operations
- Relevant administrative actions

Use polling initially if sufficient. Do not introduce WebSockets without a real need.

---

