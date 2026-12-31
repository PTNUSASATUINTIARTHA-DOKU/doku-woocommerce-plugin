=== DOKU Accept Payments ===
Contributors: dokuplugin
Donate link: https://doku.com/
Tags: Payment Gateway, Payment, Credit Card, DOKU, woocommerce                                                                 
Requires at least: 4.9
Tested up to: 7.0.2
Requires PHP: 7.3
Requires Plugins: woocommerce
WC requires at least: 5.0
WC tested up to: 11.0.0
Stable tag: 1.3.35
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
DOKU plugin offers a secure payment with DOKU Checkout, letting customers choose from various payment methods and complete transactions seamlessly.
 
== Description ==

DOKU plugin offers a seamless, secure payment solution allowing your customers to choose from various payment methods and complete transactions directly on your WooCommerce store.

- **Multiple Payment Methods**: Accept credit cards, bank transfers, e-wallets, and other methods.
- **Seamless Checkout**: Deliver a fast and secure payment experience for your customers.
- **Customizable Checkout**: Tailor the checkout page to match your store’s branding and design.
- **Sandbox/Production Mode**: Switch between test and live environments for smooth integration.

Refer to our [documentation](https://docs.doku.com/accept-payments/integration-tools/e-commerce-and-plugins/woocommerce-wordpress) for more information and tips.

== Upgrade Notice ==

= 1.3.35 =
Improved HPOS compatibility for custom/sequential invoice number lookup and resolved WooCommerce Blocks compatibility notice on DOKU Integration.

== Change Log ==

= 1.3.35 =
Improved HPOS compatibility for custom/sequential invoice number lookup.
Resolved WooCommerce Blocks compatibility notice on DOKU Integration settings.

= 1.3.34 =
Improved compatibility with third-party plugins that manage custom invoice numbers.
Strengthened security measures for log handling.

= 1.3.33 =
Improved webhook security and request verification.
Strengthened validation for payment gateway credentials and settings.
Improved QRIS notification handling and response processingImproved compatibility with PHP 7.3 and newer versions.

= 1.3.32 =
Change Logo
Added Settings Options for quicker access

= 1.3.31 =
Fixed an issue where the DOKU Integration menu may not appear correctly on new installations.
Improved the reliability of DOKU settings, including when setting up the integration for the first time.
Updated compatibility with WordPress 7.0.2 and WooCommerce 11.0.0.

= 1.3.30 =
Improved plugin performance and loading speed.
Optimized internal checks to reduce unnecessary processing.
Added a Check Payment Status button to the WooCommerce order details page.
Merchants can now manually check and refresh the payment status of an order without waiting for an automatic status update.

= 1.3.29 =
Support notification URL that have subdirectory path
Enable Go To Merchant button after customer success payment

= 1.3.28 =
Remove back to merchant button and fix error when using other payment method

= 1.3.27 =
Increased maximum length of IP column to 64 characters to support IPv6

= 1.3.26 =
Change Integration Terms

= 1.3.25 =
Enhancement Notification Flow

= 1.3.24 =
Enhance Notification Process

= 1.3.23 =
Enhance QRIS status notification

= 1.3.22 =
Smooth Redirection to DOKU Checkout Page

= 1.3.21 =
Added support for WC_Cart add fee to enable custom fee handling.

= 1.3.20 =
Enhancement to allow optional phone number input

= 1.3.19 =
Enhancement QRIS notification status

= 1.3.18 =
Added new featured recover abandoned cart system.
Customers can now recover their carts even after the expiry time has passed.

= 1.3.17 =
Improved readme formatting and updated documentation and code standardization.

1.3.16 -
Fixing minor bug and adjust code to wordpress standards.

1.3.15 -
DOKU Payment Support Tax and Fee for indodana.

1.3.14 -
DOKU Payment compatible with WooCommerce Checkout Block.

## Installation Overview
1. Install the DOKU Accept Payments plugin.
2. Activate the plugin from the Plugins page in your WordPress dashboard.
3. Configure DOKU Payments settings in WooCommerce and DOKU Dashboard.

## Requirements
- WordPress 4.9 or higher
- WooCommerce 5.0 or higher
- PHP 7.3 or higher
- MySQL 5.6 or higher

== Installation ==

Before installing **DOKU Accept Payments**, ensure that **WooCommerce** is already installed and activated on your WordPress site.

1. Install DOKU Accept Payments from our WordPress plugin store or under Plugins menu - Add New Plugin in your WordPress dashboard
2. Go to Plugins page, and activate DOKU Accept Payments

After activation, follow these steps to configure the plugin:

### Step 1: Configure DOKU Accept Payments in WooCommerce

1. Go to **WooCommerce** (in sidebar) > **Settings** > **Payments** tab.
2. Add debug log step for merchant to enable wp-config.php (file)
   ```
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```
3. Make sure **DOKU Payments** and **DOKU Integration** are enable and click **Manage** on **DOKU Integration**.
4. Fill in the fields:
   - Tick Enable DOKU 
   - Choose **Sandbox** (for testing) or **Production** (for live payments).
   - **Client ID** and **Secret Key** (from your DOKU Dashboard).
   - Set the **Expiry Time** for payment sessions (in minutes).

### Step 2: Configure DOKU Dashboard

1. Log in to your **DOKU Dashboard** for testing [https://sandbox.doku.com/bo/login](https://sandbox.doku.com/bo/login) for live payments [https://dashboard.doku.com](https://dashboard.doku.com)
2. Navigate to **Settings** > **Payments Settings**
3. Configure the payment methods you wish to accept, and for each channel, click **Configure**
4. Copy the **Notification URL** from the WooCommerce settings and paste it into the corresponding payment channel settings in your DOKU Dashboard

This also applies to QRIS Notification URL. You may do so by going to QR Payment page under Payment Settings section

== Frequently Asked Questions ==
= Do I need to have a DOKU Merchant account to this plugin ? =
Yes. Sign up on DOKU Business Account [Registration page](https://dashboard.doku.com).

= How do I get my API credentials (Client ID and Secret Key)? =
To obtain your API credentials:

1. Log in to your **DOKU Dashboard**.
2. Navigate to **Settings** > **API Keys**.
3. Your **Client ID** and **Secret Key** will be displayed here. 

Copy these credentials and paste them into the WooCommerce DOKU Payment settings.

= Why do I have to configure notification URL ? =
This step is important because it is where DOKU will notify WooCommerce to update the payment status. If you don't configure it in your dashboard, DOKU won't be able to send the payment status change to WooCommerce.

= How can I get support from DOKU? =
For support, visit our [Help Center](https://help.doku.com/en/support/home) to read FAQs, troubleshoot, or submit a support ticket.

== Screenshots ==
1. Checkout Page