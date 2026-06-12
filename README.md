# StayBook WordPress Booking Website

StayBook is a WordPress booking website for hotels, homestays, villas, resorts, and serviced apartments. It runs locally with Docker and keeps the booking logic inside a custom plugin, so the project is easier to extend later.

## Main Parts

- `wp-content/plugins/staybook-manager`: booking plugin and admin tools.
- `wp-content/themes/staybook-starter`: public theme for the homepage, room listing, room details, and booking pages.
- `docker-compose.yml`: local WordPress and MySQL environment.

## Features

- Manage stays with a custom post type.
- Group stays by location.
- Store detailed stay information such as size, view, rating, deposit, cancellation policy, nearby places, amenities, and experience notes.
- Search by location, dates, guests, and stay type.
- Check booking conflicts and blocked dates.
- Calculate nightly prices, weekend prices, cleaning fees, service fees, and extra guest fees.
- Accept bookings from guests or logged-in users.
- Admin booking dashboard with filters, status updates, and payment status updates.
- Block dates for maintenance or offline reservations.
- Send booking emails to the customer and admin.
- Public pages for the homepage, rooms, room details, booking form, gallery, restaurant, blog, about, contact, and booking lookup.
- Create demo pages and demo stays when the plugin is activated.

## Run Locally

1. Start Docker:

```bash
docker compose up -d
```

2. Open `http://localhost:8080`.
3. Log in to WordPress admin.
4. Go to `Plugins` and activate `StayBook Manager`.
5. Go to `Appearance > Themes` and activate `StayBook Starter`.
6. Go to `Settings > Reading` and choose the homepage if WordPress does not set it automatically.

## Main Shortcodes

- `[staybook_search]`: search form.
- `[staybook_listings]`: stay listing.
- `[staybook_property]`: stay detail section.
- `[staybook_booking_form]`: booking form.
- `[staybook_my_bookings]`: booking lookup.
- `[staybook_gallery_en]`: gallery page.
- `[staybook_restaurant_en]`: restaurant page.
- `[staybook_blog_en]`: blog page.
- `[staybook_about_en]`: about page.
- `[staybook_contact_en]`: contact page.

## Admin Workflow

1. Create or edit a stay.
2. Add the location, price, capacity, amenities, and check-in/check-out details.
3. Review new bookings in `StayBook > Bookings`.
4. Change booking status: `pending`, `confirmed`, `checked_in`, `completed`, or `cancelled`.
5. Block dates in `StayBook > Blocked Dates`.
6. Update currency, service fees, email, and booking settings in `StayBook > Settings`.

## Notes

- The project supports `Pay Later` and `Bank Transfer`.
- Real payment gateways such as Stripe, PayPal, VNPay, or MoMo can be added later through the `payment_method` field and payment hooks.
