# WooCommerce Book Store – Child Theme

### Overview
This child theme extends the **Twenty Twenty-Four** theme to add a functional online bookstore prototype with:
- **Custom Post Type (CPT): Book**
- **ACF Fields:** booktitle, author, isbn, price
- **WooCommerce integration** using ISBN as SKU
- **Buy with Stripe** checkout button

---

### Features
- Adds a **Book** custom post type with title, editor, and thumbnail
- Displays detailed **Book Information** (title, author, ISBN, price)
- Integrates WooCommerce products via **matching ISBN ↔ SKU**
- Displays a **“Buy with Stripe”** button on each Book page
- Automatically redirects users to the WooCommerce **checkout** page
- Uses **Stripe Test Mode** for safe demo payments

---

### Requirements
- WordPress (6.x or newer)
- **WooCommerce** plugin
- **Stripe Payment Gateway** or **WooPayments**
- **Advanced Custom Fields (ACF)** plugin
- Active **Twenty Twenty-Four Child Theme**

---

### Installation
1. Copy the folder `twentytwentyfour-child` into:

2. Activate the **Twenty Twenty-Four Child** theme under:
- **Appearance → Themes**

3. Set up **ACF fields** under **Custom Fields → Add New**:
- `booktitle` (Text)
- `author` (Text)
- `isbn` (Text)
- `price` (Number)
- Location: Show if **Post Type** is equal to **Book**

4. Create or import Books (CPT entries).

5. Create **WooCommerce products**:
- Product title = Book title  
- Price = ACF “price” value  
- SKU = ACF “isbn” value  

6. Go to **WooCommerce → Settings → Payments → Stripe → Manage**  
- Enable Stripe  
- Enable **Test Mode**  
- Add your **Test Publishable Key** and **Secret Key** from your Stripe Dashboard.

7. Visit a **Book** page and click **Buy with Stripe**.  
- The product will be added to your cart.  
- You’ll be redirected to the checkout page.  
- Complete payment using Stripe test card details.

---

### Developer Notes
- The logic connecting CPT Books to WooCommerce products is handled in `functions.php`.
- Uses ISBN as the **unique key** to match WooCommerce SKUs.
- Automatically redirects to checkout after adding a book to the cart.

---

### GitHub Deliverables
This repository should include:
- `style.css` — Child theme header and styles
- `functions.php` — CPT registration, WooCommerce integration
- `README.md` — Documentation and setup instructions

---

**Author:** Stacey Baraka
**Version:** 1.0  
**Theme:** Twenty Twenty-Four Child – WooCommerce Book Store
