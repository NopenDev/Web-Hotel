# MozaRela — Decisions to Confirm Before Final Implementation

These items were intentionally left configurable instead of being invented.

| Topic | Current safe default | Owner decision needed |
|---|---|---|
| Hotel address/location | Empty placeholder | Official address and coordinates |
| Phone/email/WhatsApp | Empty placeholder | Official contact channels |
| Room photos | Placeholder illustration | Actual approved room images |
| Room names/prices/capacity | Demo seed values | Actual inventory and rates if required |
| Check-in/check-out time | Nullable settings | Hotel policy |
| Cancellation policy | Pending customer cancellation only as prototype rule | Final conditions and cut-off |
| Pending reservation duration | Configurable `expires_at` | Choose duration (e.g. 15–30 minutes) |
| Payment simulation | Cash at hotel or simulated transfer | Which methods must be demonstrated in class |
| Taxes/service charges | Not applied | Decide whether the assignment requires them |
| Number of rooms per booking | One room per reservation | Confirm whether group booking is required |
| Booking for a different guest | Not in initial scope | Decide whether booker can reserve for another guest |
| Refund model | Full payment row can become refunded; partial refund not modeled | Confirm whether refunds need demonstration |
| Hotel facilities | Demo entries only | List actual facilities to display |
| Brand tagline | “Stay Elegant, Feel at Home.” | Approve or replace |

Do not silently fill these gaps with made-up values. Put confirmed values in `hotel_settings`, room master data, and application configuration.
