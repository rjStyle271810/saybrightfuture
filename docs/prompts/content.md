# PART 6 — MODULE SYSTEM

Create a database-driven module registry.

Initial modules:

1. Dashboard
2. General Settings
3. Authentication Settings
4. Media Manager
5. Pages
6. Banners / Sliders
7. Blog Posts
8. Categories
9. Tags
10. Services
11. Products
12. Testimonials
13. FAQs
14. Navigation Menus
15. ACF Field Groups
16. Forms
17. Form Submissions / Leads
18. Notifications
19. SEO Management
20. Users
21. Roles and Permissions
22. Module Visibility
23. Redirect Management
24. Audit Logs
25. My Profile

Avoid unnecessary standalone modules such as Process, Steps or other arbitrary content types.

Use ACF repeaters or page-specific field groups for these instead.

## MODULE VISIBILITY

Only Superadmin can globally enable or disable modules.

When a module is disabled:

- Hide it from the admin navigation.
- Disable its relevant admin routes.
- Disable its public frontend routes.
- Return a proper 404 for disabled public routes.
- Prevent unauthorized API operations.
- Preserve its database records.
- Do not delete existing data.

Superadmin must be able to re-enable the module without losing data.

For API authorization failures, use correct HTTP status codes rather than incorrectly returning 404 for every case.

---


# PART 7 — CONTENT EDITOR

Build a reusable content editing interface.

Use dedicated routes such as:

/admin/pages/create
/admin/pages/[id]/edit

Do not use modal popups for primary editing.

## TWO-COLUMN EDITOR

### LEFT COLUMN

Only these common content fields are hardcoded:

- Title
- Editable permalink, when applicable
- Rich text content

Other custom content fields must come from ACF field groups.

### RIGHT COLUMN

Publishing panel:

- Status
- Publish date
- Updated date
- Author information
- Template selector, when applicable
- Save draft
- Publish / Update
- Preview

Media panels, only when applicable:

- Banner image
- Thumbnail image
- Gallery images

Media fields must be configurable through the content type or field group rather than blindly appearing in every module.

## CONTENT STATUS

Support:

- Draft
- Published
- Scheduled
- Archived

When a required field is missing, prevent publishing and save as Draft if the submitted data is otherwise valid.

Do not silently publish incomplete content.

Use server-side validation.

## PERMALINK RULES

Only content types with public detail pages receive permalinks.

Examples:

- Pages: Yes
- Blog posts: Yes
- Services: Configurable
- Products: Configurable
- Banners: No
- Testimonials: No by default
- FAQs: No by default

Permalinks must be editable and unique within their route scope.

When changing a published URL, automatically create a configurable 301 redirect from the old URL to the new URL.

Example:

Old URL: /about

New URL: /about-us

The old URL should redirect to the new URL rather than silently break.

## EDITOR BEHAVIOR

After successful save:

- Preserve unsaved user work appropriately
- Show a success notification
- Scroll to the top of the content area
- Update modified timestamp
- Refresh relevant data only
- Invalidate affected frontend caches
- Record a content revision

Support revision history and restoration.

---


# PART 16 — CONTENT LISTINGS

All content listings must support:

- Search
- Filter by status
- Filter by author
- Filter by date
- Sort by name
- Sort by status
- Ascending
- Descending
- Pagination
- Drag-and-drop manual ordering
- Bulk actions according to permissions
- Edit
- Delete
- Publish / unpublish where authorized

Store manual sort order in the database.

Use stable ordering when multiple items have the same position.

Server-side pagination is required for large datasets.

Do not reload the entire admin shell when changing a filter or pagination.

Preserve useful table state during navigation.

---

