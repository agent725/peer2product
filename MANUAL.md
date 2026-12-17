# Peer2Product — User Manual

Peer2Product is a self-hosted webshop that runs on flat files (no database server) and can
link to other Peer2Product shops: products from a network of vendors are merged into your
shop, and prices, taxes and shipping are calculated by whichever shop owns the product.

This manual has two parts: **the shop** (what your customers see) and **the back-office**
(what you use to run the shop).

**Quick start:** the shop lives at `http://your-server/`, the back-office at
`http://your-server/admin/`. The default administrator account is `administrator`.
Sessions time out automatically after one hour of inactivity.

---

## Part 1 — The Shop (Front-End)

### 1.1 Home page

The home page shows your logo, the navigation bar, and either a **product slider** (a
rotating selection of featured products) or the product list, depending on the *Enable
slider* setting. Above the products, the shop shows the welcome message configured in
**Settings → General**.

The navigation bar gives access to the **Store**, the **Cart**, **Checkout**, and the
**About**, **Terms** and **Contact** pages, all of which contain the texts you filled in
under **Settings → General**.

### 1.2 Categories and tags

Below the navigation bar, the shop shows a button for every **visible** category. Clicking
one filters the product list down to the products that carry that category's tags. A small
**X** button next to the category buttons removes the filter and shows everything again.

Categories are managed in the back-office (**Manage → Categories**); a product joins a
category by carrying the category's tag word in its *Tags* field. Because a product can
carry several tags, it can appear in several categories at once.

### 1.3 Sorting

On category and listing pages, customers can sort the products by **name**, **price** or
**date** (newest first), and flip the direction with the **↓ / ↑** button. The choice is
remembered for the rest of the visit.

### 1.4 Product pages

Each product shows its image, name, description, price (including any taxes and discounts
the shop has configured), and the stock left — `∞` means unlimited. **Add to cart** puts the
item in the shopping cart. Clicking a product opens its detail page, which can show two
extra images with their own captions.

### 1.5 The shopping cart

The cart is opened from the navigation bar. In it, customers can change quantities (whole
numbers only), remove single items, or empty the cart completely. The cart shows the
subtotal, the calculated **transport** (shipping) cost, any price **modifiers** (tax,
discount), and the total. Quantities are always in whole numbers, and prices are recalculated
whenever the cart changes.

### 1.6 Checkout

Checkout runs in three steps:

1. **Delivery** — the customer fills in the delivery address (name, company, street, house
   number, postcode, city, country, e-mail, phone) and any comments. If the shop offers it,
   this is also where the customer can choose *no delivery — I will pick it up*.
2. **Validation** — the customer reviews the product list and the delivery address. The
   order total is shown one last time.
3. **Payment** — the customer chooses a payment method and is sent to it. Which methods
   appear depends on the gateways you have enabled (see **Settings → Gateways**):
   * **Bank wire** — the customer receives the payment instructions (amount, account,
     beneficiary) and the order is completed manually by you.
   * **Stripe / Mollie** — the customer pays online and returns to the shop automatically.

After a successful payment the customer sees a thank-you message; if a payment fails they
are invited to retry or to walk back through the previous steps.

### 1.7 Products from other shops

If the shop is linked to remote vendors, their products appear in your listings as well,
marked with the vendor's name. Their prices, taxes and shipping costs are calculated by
*their* shop over an encrypted peer-to-peer connection and cached for a few minutes, so a
remote shop that is temporarily offline simply keeps showing its last known prices.

> **Note:** the peer-to-peer features require the PHP `openssl` extension on the server.

---

## Part 2 — The Back-Office

Log in at `/admin/`. Which menu items you see depends on your role (see
**Settings → Users**): **administrator** sees everything, **manager** sees the shop
operations, **shop-level** users see the shop basics.

**Navigation:** the top bar holds *Shop* (the front-end), *Manage*, *Settings* and *Logout*.
Under **Manage**: Dashboard, Orders, Settlements, Products, Categories, Vendors.
Under **Settings**: General, Reporting, Modifiers, Transport, Countries, Gateways, Users,
Translate.

### 2.1 Dashboard

An overview of the shop: the number of visitors, sales over time, the most popular tags and
the best-selling products. The figures are built up from the shop's own visitor and sales
logs (per day), so they start filling in as soon as the shop is live.

### 2.2 Orders

Every order is listed with its order number, the customer's name and company, the amount,
the time, the vendor and the status. The status shows how far the checkout came, as a
percentage of the four checkout steps, with two icons: a **coin** (payment received) and a
**rocket** (order sent). Green means complete, orange nearly, red not finished — a checkout
that stopped at step 2, for example, never got paid.

Click an order to see the full details: the address the customer filled in, the product
lines, the shipping and modifier calculations, and the payment trail.

### 2.3 Settlements

When you sell products from other shops (or they sell yours), the money has to be settled
between you. This page shows the balance per vendor — *equal*, *receivable* or *in debt* —
together with the average margin and the margin profit. You can bring the books into balance
by adding a **clearing**.

### 2.4 Products

The product list shows name, tags, stock, sales and the date the product was added. The
**+ / −** buttons adjust stock directly from the list; a stock of `-1` is displayed as `∞`
(unlimited). **Add product** creates a new one; each product has a name, tags, an image, a
description, a price, the modifiers (tax/discount rules) that apply to it, weight and size
(used by the shipping formulas), stock, a *sell out* flag, and two optional detail images
with captions.

### 2.5 Categories

Manage the category buttons that customers see in the shop: name, description, tags and
whether the category is visible. The **▲ / ▼** arrows change the order of the list.

### 2.6 Vendors

Add the remote shops whose products you want to sell, and who may sell yours. Each vendor is
identified by its address and a shared secret; the secret is what encrypts the peer-to-peer
traffic between the two shops.

### 2.7 Settings → General

The shop's identity: name, logo and backdrop image, the **theme** (the shop ships with
*default*, *basic*, *hybrix* and *inverted*), whether the landing page uses the slider, the
welcome message, which category the landing page features, the texts for the About, Terms
and Contact pages, and the **currency**.

Leaving the logo or the backdrop empty falls back to the built-in default image.

### 2.8 Settings → Reporting

The e-mail the shop sends around orders: the sender address, and the subject and message for
*order complete*, *order paid* and *order sent*. Tick *Use SMTP* and fill in the SMTP server
details if the mail should go out through your own mail server instead of the web server.

### 2.9 Settings → Modifiers

Modifiers add to (or subtract from) the price of a product — taxes, discounts, margins. Each
rule has a title and a small formula; the result ends up in `$result`, and the rule can use
`$price`, `$weight`, `$size` and `$quantity`. Rules can be switched on by default for new
products, enabled locally or remotely (for peer-to-peer shops), and marked as a **tax**
modifier. The order in the list is the order in which the rules run.

### 2.10 Settings → Transport

Shipping rules calculate what a package costs to send. Each rule has a title and a formula;
`$result` is the running total, and the rule can use `$weight`, `$size`, `$minsize`,
`$maxsize`, `$quantity`, and the delivery address fields (`$company`, `$housenumber`,
`$street`, `$city`, `$countrycode`, `$zipcode`). Combined rules let you approximate a real
tariff table — a rule for letters, one for parcels under 2 kg, and so on. As with modifiers,
**the order of the rules matters**: they are calculated top to bottom.

### 2.11 Settings → Countries

The list of countries customers may order to. Country codes are what the shipping formulas
match on, so keep them in step with your transport rules.

### 2.12 Settings → Gateways

Enable and configure the payment plugins: **Stripe**, **Mollie** and **Bank wire** are
available; each plugin has its own settings page (keys, test/live mode). A gateway can also
handle the payment itself (the shop then only receives the result).

### 2.13 Settings → Users

The accounts that can log in to the back-office: username, e-mail, whether the user gets
order notifications, and the role. Passwords are stored encrypted; leaving the password field
as `#####` on an existing user keeps the current password.

### 2.14 Settings → Translate

Every text shown by the shop and the back-office is listed here and can be edited in place —
this is how you run the shop in another language. Only the strings you change are stored
separately, so the rest keeps following the standard wording. A ready-made **standard Dutch
translation** is supplied in `translations/frontend-DUTCH.json`.

### 2.15 Paging long lists

The **Products**, **Orders**, **Categories**, **Modifiers**, **Transport**, **Countries**
and **Settlements** lists show at most **24 entries per page**. When a list is short enough to fit on one page, no pager is
shown at all. When it is not, a pager appears above and below the list:

```
Showing 25-48 of 63
«  1  [2]  3  »
```

* **`«` / `»`** — go to the previous or next page; they are greyed out at the ends of the list.
* **Page numbers** — a window of up to five numbers centred on the page you are on, plus the
  first and last page so you can always jump to the ends. Gaps are shown as `…`.
* The page you are on is highlighted, and the summary line tells you which slice of the list
  you are looking at.
* Reordering items (the **▲ / ▼** arrows on Categories, Modifiers, Transport and Countries)
  and deleting
  an item keep you on the same page — after a delete, the list simply refills from the next
  page.
* Sorting on the Orders and Products pages applies to the whole list, not just the page you
  are looking at, and sorting keeps you on the page you were on.
* The pager texts are ordinary interface strings: translate them under
  **Settings → Translate** (they are listed as *pager* strings; the Dutch translation is
  included).

The other lists (Vendors, Settlements, Users, Countries, Gateways) are normally short and are
shown in full.

### 2.16 Deleting

Deletions ask for confirmation before they happen, and they are **final** — there is no undo,
and no recycle bin. Deleting a product removes the product together with its images and its
sales and stock history; deleting a category, vendor, user, modifier or transport rule removes
its entry from the shop's data.

---

## Part 3 — Practical Notes

* **Everything is a file.** The shop's data lives in `data/`: one folder per product, order,
  user, vendor and settlement, plus the settings files. Backups are as simple as copying that
  folder — and you should copy it *before* making bulk changes.
* **Live data is not overwritten by updates.** The update package ships the program and the
  default data, but keeps your own products, orders, users, vendors, settlements, settings,
  categories, countries, translations, themes and gateways.
* **Themes** live in `data/themes/`; the active one is chosen under **Settings → General**.
* **Statistics** are logged per day (unique visitors, and unique visitors per tag) and feed
  the dashboard.
* **Stock** can be adjusted from the product list with **+ / −**; a value of `-1` means
  unlimited. Sales history per product is kept automatically.
* **Order of rules matters** in both Modifiers and Transport — moving a rule up or down can
  change prices.
* **The peer-to-peer network** needs the PHP `openssl` extension; without it the shop refuses
  to merge remote products.
