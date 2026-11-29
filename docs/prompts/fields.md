# PART 8 — ACF-STYLE FIELD BUILDER

Reference:
https://www.advancedcustomfields.com/

Create an original custom field management system inspired by ACF functionality.

All non-core page and module fields must be defined through ACF field groups.

Do not hardcode arbitrary content-specific fields in React components.

## FIELD TYPES

Support:

- Text
- Textarea
- Rich text
- Number
- Email
- URL
- Telephone
- Select
- Multi-select
- Radio
- Checkbox
- Toggle
- Date
- Date and time
- Image
- Gallery
- File
- Color
- Relationship
- Repeater
- Group
- Tabs
- Flexible content
- Boolean

Each field supports appropriate configuration:

- Label
- Field key
- Instructions
- Required status
- Default value
- Validation
- Conditional logic
- Display order
- Width / layout
- Placeholder where relevant

## FIELD GROUP RULES

Allow field groups to be assigned to:

- Specific pages
- Page templates
- Content types
- Categories
- Global settings
- Authentication settings
- Other supported modules

Support nested repeater structures with safe depth limits.

Store field definitions separately from field values.

Preserve existing values when changing field definitions whenever possible.

Use versioning and migration safeguards for destructive field changes.

Frontend components must fetch and render the appropriate field values through the API.

---

