DeiGarage: Motorcycle Parts E-Commerce System
==============================================

Author: Deifrich Andrew G. Bautista
Course: Bachelor of Science in Information Systems
Institution: City College of Calapan

Project Description:
--------------------
DeiGarage is a web-based e-commerce system designed for selling motorcycle parts online. 
It allows registered users to browse products, add items to their cart, make purchases, 
and view their order history. Administrators can manage products and view all user orders.

Key Features:
-------------
1. User Authentication:
   - User registration and login
   - Session management
   - Role-based access (Admin / Customer)

2. Product Management:
   - Admin can add, edit, delete products
   - Product details include name, brand, category, price, stock, compatibility, and description

3. Shopping Cart:
   - Add/remove products
   - Update quantities
   - Persistent cart for logged-in users and session-based cart for guests

4. Checkout & Orders:
   - Place order with selected items
   - Orders are saved in database
   - Stock updates automatically
   - Users can view their purchase history (My History)

5. Responsive Design:
   - Dark theme with accent colors
   - Mobile-friendly navigation and layouts

6. Navigation:
   - Navbar includes: Username, Home, My History, Cart, Logout

Installation:
-------------
1. Install XAMPP (or any local PHP/MySQL server)
2. Place the project folder in the `htdocs` directory.
3. Create a MySQL database called `deigarage_db`
4. Import the provided SQL tables (`users`, `products`, `cart`, `orders`, `order_items`)
5. Update database credentials in `includes/db_connect.php` if necessary
6. Access the project via `http://localhost/[project_folder]/public/index.php`

File Structure:
---------------
/includes
    - db_connect.php      -> Database connection
    - functions.php       -> All core functions (auth, products, cart, orders)
/public
    - index.php           -> Homepage with product listing
    - cart.php            -> Shopping cart page
    - checkout.php        -> Checkout page
    - my_history.php      -> User order history
    - login.php           -> User login page
    - register.php        -> User registration page
    - logout.php          -> Logout script
/css (optional)
    - styles.css          -> Custom styles if used externally

Database Tables:
----------------
1. users (user_id, fullname, email, password, role)
2. products (product_id, product_name, brand, category, price, stock, compatibility, description, date_added)
3. cart (cart_id, user_id, product_id, quantity)
4. orders (order_id, user_id, total, payment_method, status, order_date)
5. order_items (order_item_id, order_id, product_id, quantity, price)

Usage Instructions:
------------------
1. Open the site in your browser.
2. Register an account or login.
3. Browse products, add desired items to the cart.
4. View cart and click “Place Order” to finalize the purchase.
5. Access “My History” from the navbar to view past purchases.
6. Admins can access product management pages to update inventory.

Notes:
------
- This project uses **PHP with PDO** for secure database access.
- All pages follow a **dark theme** for consistency.
- Sessions are used to maintain login state and cart data.
- Input data is sanitized using `htmlspecialchars` for security.

End of README
-------------
