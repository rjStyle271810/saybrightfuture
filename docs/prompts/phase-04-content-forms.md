# Phase 4: Dynamic CMS Content & Enquiry Forms

## Objectives
- Create database migrations and models for:
  - `pages` (slug, title, excerpt, content, template, status, seo_title, seo_description)
  - `services` (slug, title, category, description, features, image, status)
  - `faqs` (question, answer, order, status)
  - `inquiries` (name, email, phone, service, message, status, ip_address)
  - `settings` (key, value, group)
- Seed initial database content from `SayoBrightFuture.zip` text.
- Build Admin Management CRUD:
  - `/admin/pages`: List, edit, and update page content.
  - `/admin/services`: Manage Accommodation and Cleaning services.
  - `/admin/faqs`: Manage FAQs with ordering.
  - `/admin/inquiries`: View incoming leads, filter by status, search, and CSV export.
  - `/admin/settings`: Manage company details (phone, email, address, ABN/ACN, social links).
- Connect Contact Form (`/contact` and API route `/api/enquiries`):
  - Accepts `POST` with `name`, `email`, `phone`, `service`, `message`.
  - Server-side validation with CSRF and rate limiting.
  - Stores inquiry into database.
  - Returns JSON success response or redirects to thank-you state.

## Acceptance Criteria
- Submitting the contact form stores record in `inquiries` table and displays success feedback.
- Admin can review, filter, update status, and export inquiries.
- Dynamic page content and FAQs can be updated via the admin panel.
