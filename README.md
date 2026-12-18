# Mage2Expert Countdown Timer – Hyvä Compatibility

Makes [Mage2Expert Countdown Timer](https://magentoexpert.co.in/extensions/countdown-timer.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: campaigns and their conditions, Auto mode (special price
end dates), display styles, urgency settings, expiry behaviour, placements and admin settings. On Hyvä its
timers are started through RequireJS and jQuery, which Hyvä does not have, and its product page blocks sit in
Luma-only layout containers, so no timer is shown. This module:

- replaces the RequireJS widgets (`countdown-timer.js`, `category-timers.js`, `sticky-bar.js`) with one small
  plain JavaScript script, so no RequireJS code is left on Hyvä pages,
- places the product page timer at the configured position on the Hyvä product page,
- adds the timer styles to your Hyvä Tailwind build.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Countdown Timer](https://magentoexpert.co.in/extensions/countdown-timer.html) (`mage2expert/module-countdown-timer`) 1.x
- Hyvä Theme 1.3 or later with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-countdown-timer
bin/magento setup:upgrade
bin/magento hyva:config:generate
cd app/design/frontend/<Vendor>/<theme>/web/tailwind && npm run build
bin/magento cache:flush
```

## What it supports on Hyvä

- Product page: Below Price, Below Add to Cart and Above Gallery positions
- Category pages: On Product Tile and Below Price positions
- Shopping cart reminder, kept running after Hyvä's AJAX cart updates
- Sticky bar at the top or bottom, with Dismiss (per session or per campaign) and banner text mode
- Flip Clock (with or without separators), Digital Boxes and Minimal Text styles with the admin colours,
  corner radius and font settings
- Days/Hours/Minutes/Seconds, Hours/Minutes/Seconds and humanized time formats
- Urgency colours and pulse animation
- Expiry behaviours: hide, message, disable Add to Cart, redirect, or stop at zero

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
