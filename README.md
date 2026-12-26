# HondenShopNL

A dog-shop webshop built with PHP and MySQL as a school project (MBO-4 Software Development). Visitors browse products and fill a cart; admins manage the product catalogue.

This is a practice project. Orders and payments are not processed.

![Product list of HondenShopNL with example products](docs/screenshot.webp)

## Features

- Product overview with category filter
- Shopping cart stored in the session
- Registration and login with hashed passwords
- Admin panel to add, edit and delete products
- PDO prepared statements, escaped output and CSRF protection in the admin panel

## Tech stack

PHP 8, MySQL / MariaDB (PDO), HTML, CSS

## Getting started

1. Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.
2. Clone the project into the `htdocs` folder. The folder must be called `hondenshopnl`, because the menu links use that path.

   ```bash
   git clone https://github.com/Raadwajeeh/hondenshopnl.git
   ```

3. In phpMyAdmin, create a database called `hondenshopnl` and import `hondenshopnl.sql`.
4. Open <http://localhost/hondenshopnl/>.

The defaults match XAMPP. For another server, set `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` as environment variables.

### Create an admin

Register an account on the website, then run this in phpMyAdmin and log in again:

```sql
UPDATE users SET is_admin = 1 WHERE email = 'you@example.com';
```

## Project structure

```text
hondenshopnl/
├── index.php            Product overview
├── pages/               Login, register, cart, contact and information pages
├── admin/               Product management (admins only)
├── php/
│   ├── auth.php         Session, admin check and CSRF helpers
│   ├── db.php           Database connection
│   ├── head.php         Shared header
│   ├── foot.php         Shared footer
│   └── logout.php
├── css/
├── fotos/               Product images
└── hondenshopnl.sql     Tables and sample products
```

## Known limitations

- The search field in the header is not connected yet.
- There is no checkout.

## Authors

[Raadwajeeh](https://github.com/Raadwajeeh) and [PEzwartsEDU](https://github.com/PEzwartsEDU)
