# Multi-Step Checkout for WooCommerce

A WooCommerce plugin that turns checkout into a guided pickup booking: items, date, pickup type, contact details and payment, one step at a time.

I built it for a store that books item removals. [Read the case study](https://mahmudhaisan.com/work/multi-step-woocommerce-checkout-plugin/).

![Step 1: choosing items, with a running total](docs/step-1-select-items.png)

*The plugin running on a demo store.*

## What it does

- Splits checkout into five steps. Each step opens after the one before it is complete.
- Adds and removes items with AJAX, with a search box for items that are not in the popular list.
- Collects a pickup date, a time window and special instructions, and saves them with the order.
- Updates the total when the customer picks in-home or outdoor pickup.
- Offers a second flow for booking by load size.

## How it works

- It overrides the WooCommerce checkout template with `woocommerce_locate_template`. WooCommerce still validates the order, takes the payment and creates the order.
- Pickup price changes are added as a cart fee. The server accepts only the two known pickup options.

| Pickup type | Payment |
|---|---|
| ![Pickup type step](docs/step-3-order-details.png) | ![Payment step](docs/step-5-payment.png) |

## Before you use it

This is project code from 2022, published as a reference. It is not a drop-in plugin.

- The item-by-item flow is tied to a checkout page with ID 80. Other checkout pages use the load size flow. Change the ID in `includes/Frontend/Shortcode.php`.
- It uses the classic `[woocommerce_checkout]` shortcode, not the Checkout block.
- Last tested in December 2026 with WordPress 7.1.1 and WooCommerce 11.4.1: one full order through the item-by-item flow, paid by cash on delivery.

## Built with

PHP, JavaScript, jQuery, AJAX, Bootstrap, WooCommerce hooks and templates

## Author

Mahmudul Hasan (Mahmud Haisan), WooCommerce Systems Engineer. I build and fix checkout, payments, custom plugins and integrations for stores and agencies.

[mahmudhaisan.com](https://mahmudhaisan.com/) | [Book a Checkout Audit](https://mahmudhaisan.com/contact/?offer=checkout-audit) | contact@mahmudhaisan.com
