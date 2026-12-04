# FloraConnect
# FloraConnect

A web-based nursery platform where customers can search for plants, view product information and buy online, and admins can manage the store.

**My role:** Team Lead. I coordinated the team's development activities and worked on application functionality and database management.

## Features

- Plant search and product information
- User registration and login (authentication)
- Shopping cart and order checkout
- QR-based plant information
- Admin panel to manage products, categories, brands and orders

## Tech stack

| Area | Technology |
|---|---|
| Front end | HTML, CSS, JavaScript, jQuery, Bootstrap |
| Back end | PHP |
| Database | MySQL |

## Database

The database scripts are in the repository:

- `plantsell.sql` - the database structure (tables include `user`, `product`, `category`, `brand`, `cart`, `obill`, `admin`). It has no personal data, so add your own sample users and products after importing.

## Project structure

```
FloraConnect/
├── admin/          Admin panel (products, categories, brands, orders)
├── html/           Static pages and front-end template
├── css/  js/       Styles and scripts
├── images/         Product and site images
├── dbconnect.example.php   Database settings template
├── plantsell.sql   Database structure
└── *.php           Pages: cart, search, login, orders, product details
```

## How to run it locally

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\` and name it `plantsell`.
3. Open `http://localhost/phpmyadmin`, create a database named `plantsell`, then **Import** `plantsell.sql`.
4. Copy `dbconnect.example.php` to `dbconnect.php` and enter your own MySQL username and password.
5. Open `http://localhost/plantsell/` in your browser.

## Screenshots

_Add 3 to 4 screenshots here (home page, product page, cart, admin panel)._

## Credits

The front-end layout is based on a free template from W3layouts. Its license file is included in the `html` folder.

## Author

**Arti Birajdar**, Computer Engineering student, Dr. D. Y. Patil College of Engineering and Innovation, Pune.
