# Sayo Bright Future Support website

Open `index.html` in a browser to preview the site. Keep the HTML files, `styles.css`, `script.js` and `assets/` together when moving or hosting it. The photos are included locally. Google Fonts uses a network connection and the site has system font fallbacks.

## Connect the enquiry form

The contact page validates enquiries in the browser and directs visitors to call 0402 933 561 until a submission endpoint is configured.

1. Set up a same-origin HTTPS route such as `/api/enquiries` with the host or form service. Accept a JSON `POST` containing `name`, `email`, `phone`, `service` and `message`. The service values are `accommodation`, `cleaning` and `general`.
2. Validate required fields, email, allowed service values and field lengths again on the server. Add rate limiting and route enquiries to the business’s approved destination. Keep service credentials on the server.
3. Return a `2xx` response when the enquiry has been accepted and a non-`2xx` response if it fails. If the endpoint is on another origin, allow JSON requests from the website’s origin through CORS.
4. In `contact.html`, set `data-endpoint="/api/enquiries"` on `#enquiry-form`. Test successful and failed delivery on the hosted site. Update the privacy page with the form provider and the business’s confirmed handling practices before enabling submissions.

## Publishing details

Set absolute HTTPS URLs for each page’s canonical link, `og:url` and `og:image` after the production domain is chosen. The homepage canonical should use the public root URL. Review the draft privacy page against the business’s practices before launch.

## Photography

The photos are illustrative stock imagery. The site’s general imagery is sourced under the [Pexels License](https://www.pexels.com/license/).

| Asset | Source |
| --- | --- |
| `hero.jpg` | [Caregiver greeting a woman at home · Jsme MILA](https://www.pexels.com/photo/elderly-caregiver-shaking-hands-with-senior-woman-29372534/) |
| `welcome.jpg` | [Women talking on a sofa · Centre for Ageing Better](https://www.pexels.com/photo/smiling-woman-sitting-on-sofa-17153148/) |
| `detail.jpg` | [Living room with soft furnishings · Charlotte May](https://www.pexels.com/photo/living-room-interior-with-cozy-sofa-in-house-5825398/) |
| `accommodation.jpg` | [Bright living room · Erik Mclean](https://www.pexels.com/photo/a-cozy-couch-inside-the-living-room-8045883/) |
| `cleaning.jpg` | [Kitchen counter cleaning · RDNE Stock project](https://www.pexels.com/photo/a-woman-wiping-a-kitchen-counter-5591852/) |
| `approach.jpg` | [Caregiver assisting a woman at home · Jsme MILA](https://www.pexels.com/photo/elderly-caregiver-assisting-senior-woman-at-home-29372727/) |
| `comfort.jpg` | [Melbourne living room · Sophie Peng](https://unsplash.com/photos/a-living-room-filled-with-furniture-and-a-large-window-HaP28Y3ZGSg), [Unsplash License](https://unsplash.com/license) |
