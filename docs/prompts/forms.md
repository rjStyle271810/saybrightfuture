# PART 15 — FORMS AND LEAD MANAGEMENT

Create a dynamic form builder and submissions system.

Initial forms:

- Contact Form
- Request a Quote

Allow additional forms to be created from the admin panel.

Each form must have its own configuration and field definitions.

Store submissions in a dedicated forms data structure, separate from CMS content entries.

## FORM SUBMISSIONS

Admin should display forms as a list.

Clicking a form opens its submissions.

Clicking a submission opens a dedicated details page.

Show:

- Submission ID
- Form name
- Submitted values
- Submission date
- Submission time
- Status
- Source page
- Relevant metadata

Use the configured website timezone for display while storing timestamps consistently in UTC.

Include:

- Search
- Filters
- Pagination
- Export CSV
- Status updates
- Spam protection
- Server-side validation
- Notifications

## THANK-YOU PAGE

After successful server-side form submission, redirect to a thank-you page.

The thank-you page must not be freely accessible without a valid recent submission.

Use a secure, short-lived, single-purpose verification mechanism.

Do not expose submission details through guessable URLs.

Show a 60-second countdown.

After 60 seconds, automatically redirect to the homepage.

Provide a manual Return Home button.

If the verification is invalid or expired, redirect safely.

---

