# 📊 CRUD অপারেশন রেফারেন্স - HANIMOR প্রজেক্ট

## **সম্পূর্ণ CRUD ফাংশন তালিকা এবং SQL কোয়েরি**

---

## **১. PRODUCTS MANAGEMENT**

### 🟢 CREATE - নতুন প্রোডাক্ট তৈরি করা

```php
// ফাইল: includes/functions.php
function create_product($name, $description, $price, $category, $image, $stock)

// SQL কমান্ড:
INSERT INTO products (name, description, price, category, image, stock) 
VALUES (?, ?, ?, ?, ?, ?)

// ব্যবহার:
create_product('Panjabi', 'Men Panjabi', 500, 'Men', 'image.jpg', 100);
```

### 🔵 READ - প্রোডাক্ট দেখা

```php
// একটি পণ্য খোঁজা (ID দিয়ে):
function fetch_product($id)
SELECT * FROM products WHERE id = ?

// সব পণ্য খোঁজা:
function fetch_products()
SELECT * FROM products ORDER BY created_at DESC

// ট্রেন্ডিং পণ্য খোঁজা:
function fetch_trending_products($limit = 6)
SELECT * FROM products WHERE is_trending = 1 ORDER BY created_at DESC LIMIT ?

// ফিচার্ড পণ্য খোঁজা:
function fetch_featured_products($limit = 6)
SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT ?
```

### 🟡 UPDATE - প্রোডাক্ট এডিট করা

```php
// ফাইল: includes/functions.php
function update_product($id, $name, $description, $price, $category, $image, $is_featured, $is_trending, $stock)

// SQL কমান্ড:
UPDATE products SET 
  name = ?, 
  description = ?, 
  price = ?, 
  category = ?, 
  image = ?, 
  is_featured = ?, 
  is_trending = ?, 
  stock = ?, 
  updated_at = NOW() 
WHERE id = ?

// ব্যবহার:
update_product(5, 'নতুন নাম', 'নতুন বর্ণনা', 600, 'Men', 'new_image.jpg', 1, 1, 50);
```

### 🔴 DELETE - প্রোডাক্ট মুছা

```php
// ফাইল: includes/functions.php
function delete_product($id)

// SQL কমান্ড:
DELETE FROM products WHERE id = ?

// ব্যবহার:
delete_product(5); // ID ৫ এর পণ্য মুছা হয়েছে
```

---

## **२. USERS MANAGEMENT**

### 🟢 CREATE - নতুন ইউজার তৈরি করা

```php
// ফাইল: includes/functions.php
function create_user($name, $email, $password, $phone = null, $role = 'customer')

// SQL কমান্ড:
INSERT INTO users (name, email, password, phone, role) 
VALUES (?, ?, ?, ?, ?)

// ব্যবহার:
create_user('আহমেদ', 'ahmed@email.com', 'password123', '01700000000', 'customer');
// নোট: পাসওয়ার্ড স্বয়ংক্রিয়ভাবে এনক্রিপ্ট হয় hash_password() দিয়ে
```

### 🔵 READ - ইউজার খোঁজা (লগইনের জন্য)

```php
// ফাইল: includes/functions.php
function authenticate($email, $password)

// SQL কমান্ড:
SELECT * FROM users WHERE email = ?

// ব্যবহার:
$user = authenticate('ahmed@email.com', 'password123');
if ($user) {
    // লগইন সফল - সেশনে রাখা হয়
} else {
    // ইমেইল বা পাসওয়ার্ড ভুল
}
```

---

## **३. CART MANAGEMENT**

### 🟢 CREATE - কার্টে প্রোডাক্ট যোগ করা

```php
// ফাইল: includes/functions.php
function add_to_cart($user_id, $product_id, $quantity)

// SQL কমান্ড (যদি নতুন হয়):
INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)

// SQL কমান্ড (যদি আগে থাকে):
UPDATE cart SET quantity = quantity + ? WHERE id = ?

// ব্যবহার:
add_to_cart(10, 5, 2); // ইউজার ১০, পণ্য ৫, পরিমাণ ২
```

### 🔵 READ - কার্টের আইটেম দেখা

```php
// ফাইল: includes/functions.php
function fetch_cart_items($user_id)

// SQL কমান্ড (JOIN ব্যবহার করে):
SELECT c.*, p.name, p.price, p.image FROM cart c 
LEFT JOIN products p ON c.product_id = p.id 
WHERE c.user_id = ? 
ORDER BY c.added_on DESC

// ব্যবহার:
$items = fetch_cart_items(10); // ইউজার ১০ এর কার্ট আইটেম
foreach ($items as $item) {
    echo $item['name']; // পণ্যের নাম
    echo $item['quantity']; // পরিমাণ
    echo $item['price']; // দাম
}
```

### 🔴 DELETE - কার্ট থেকে আইটেম মুছা

```php
// একটি আইটেম মুছা:
function remove_cart_item($cart_id, $user_id)
DELETE FROM cart WHERE id = ? AND user_id = ?

// সম্পূর্ণ কার্ট মুছা:
function clear_cart($user_id)
DELETE FROM cart WHERE user_id = ?

// ব্যবহার:
remove_cart_item(3, 10); // কার্ট ID ৩ মুছা (ইউজার ১০ এর)
clear_cart(10); // সম্পূর্ণ কার্ট খালি করা
```

---

## **४. ORDERS MANAGEMENT**

### 🟢 CREATE - নতুন অর্ডার তৈরি করা

```php
// ফাইল: includes/functions.php
function create_order($user_id, $total_amount, $delivery_address = null, $delivery_city = null)

// SQL কমান্ড ১ - অর্ডার তৈরি করা:
INSERT INTO orders (user_id, total_amount, delivery_address, delivery_city) 
VALUES (?, ?, ?, ?)

// SQL কমান্ড २ - অর্ডার আইটেম যোগ করা:
INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) 
VALUES (?, ?, ?, ?, ?)

// SQL কমান্ড ३ - স্টক আপডেট করা:
UPDATE products SET stock = stock - ? WHERE id = ?

// ব্যবহার:
$order_id = create_order(10, 5000, 'ঢাকা, বনানী', 'ঢাকা');
// রিটার্ন: অর্ডার ID অথবা false (ব্যর্থ হলে)
```

### 🔵 READ - অর্ডার দেখা

```php
// একজন ইউজারের অর্ডার:
function fetch_orders_for_user($user_id)
SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC

// সব অর্ডার (অ্যাডমিনের জন্য):
function fetch_all_orders()
SELECT o.*, u.name AS customer_name, u.email 
FROM orders o 
LEFT JOIN users u ON o.user_id = u.id 
ORDER BY o.created_at DESC

// ব্যবহার:
$orders = fetch_orders_for_user(10); // ইউজার ১০ এর অর্ডার
$all_orders = fetch_all_orders(); // সব অর্ডার
```

### 🟡 UPDATE - অর্ডার স্ট্যাটাস পরিবর্তন করা

```php
// ফাইল: includes/functions.php
function update_order_status($order_id, $status)

// SQL কমান্ড:
UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?

// সম্ভাব্য স্ট্যাটাস:
// 'Pending' → 'Processing' → 'Shipped' → 'Delivered' → 'Completed'

// ব্যবহার:
update_order_status(15, 'Shipped'); // অর্ডার ১৫ শিপ করা হয়েছে
```

---

## **५. AUCTIONS MANAGEMENT**

### 🟢 CREATE - নতুন অকশন তৈরি করা

```php
// ফাইল: includes/functions.php
function create_auction($title, $description, $starting_price, $end_time, $image)

// SQL কমান্ড:
INSERT INTO auctions (title, description, starting_price, current_price, end_time, image) 
VALUES (?, ?, ?, ?, ?, ?)

// ব্যবহার:
create_auction('পাইকারি ফ্যাব্রিক', 'বাল্ক অর্ডার', 5000, '2025-12-31 23:59:00', 'image.jpg');
```

### 🔵 READ - অকশন দেখা

```php
// সক্রিয় অকশন:
function fetch_active_auctions()
SELECT * FROM auctions WHERE status = 'active' AND end_time > NOW() 
ORDER BY end_time ASC

// একটি নির্দিষ্ট অকশন:
function fetch_auction($id)
SELECT * FROM auctions WHERE id = ?

// সব অকশন:
function fetch_all_auctions()
SELECT * FROM auctions ORDER BY created_at DESC
```

### 🟡 UPDATE - অকশন স্ট্যাটাস পরিবর্তন করা

```php
// ফাইল: includes/functions.php
function update_auction_status($id, $status)

// SQL কমান্ড:
UPDATE auctions SET status = ? WHERE id = ?

// সম্ভাব্য স্ট্যাটাস: 'active', 'closed'

// ব্যবহার:
update_auction_status(4, 'closed'); // অকশন ৪ বন্ধ করা
```

### 🟢 CREATE - বিড প্লেস করা

```php
// ফাইল: includes/functions.php
function place_bid($auction_id, $user_id, $bid_amount)

// SQL কমান্ড ১ - অকশনের বর্তমান মূল্য আপডেট:
UPDATE auctions SET current_price = ? WHERE id = ?

// SQL কমান্ড २ - পূর্ববর্তী বিড আউটবিড করা:
UPDATE bids SET status = 'outbid' WHERE auction_id = ? AND status = 'pending'

// SQL কমান্ड ३ - নতুন বিড যোগ করা:
INSERT INTO bids (auction_id, user_id, bid_amount) VALUES (?, ?, ?)

// ব্যবহার:
if (place_bid(4, 10, 5700)) {
    echo "বিড সফল!";
} else {
    echo "বিড বর্তমান দামের চেয়ে কম!";
}
```

---

## **६. CUSTOM ORDERS**

### 🟢 CREATE - কাস্টম অর্ডার সেভ করা

```php
// ফাইল: includes/functions.php
function save_custom_order($data)

// SQL কমান্ড:
INSERT INTO custom_orders (user_id, company_name, contact_person, email, phone, 
                           quantity, fabric_type, preferred_contact, reference_image, notes) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)

// ব্যবহার:
$data = [
    'user_id' => 10,
    'company_name' => 'আবির কালেকশন',
    'contact_person' => 'মোহাম্মদ করিম',
    'email' => 'abirshop@email.com',
    'phone' => '01700000000',
    'quantity' => 500,
    'fabric_type' => 'কটন',
    'preferred_contact' => 'email',
    'notes' => 'ইমেইলে কোটেশন পাঠান'
];
save_custom_order($data);
```

### 🔵 READ - কাস্টম অর্ডার দেখা

```php
// ফাইল: includes/functions.php
function fetch_custom_orders()

// SQL কমান্ড:
SELECT * FROM custom_orders ORDER BY created_at DESC

// ব্যবহার:
$custom_orders = fetch_custom_orders(); // অ্যাডমিনের জন্য সব কাস্টম অর্ডার
```

---

## **७. CONTACT MESSAGES**

### 🟢 CREATE - মেসেজ সেভ করা

```php
// ফাইল: includes/functions.php
function save_contact_message($name, $email, $message)

// SQL কমান্ড:
INSERT INTO contact_messages (name, email, message, submitted_at) 
VALUES (?, ?, ?, NOW())

// ব্যবহার:
save_contact_message('রহিম', 'rahim@email.com', 'আপনাদের সাথে যোগাযোগ করতে চাই');
```

### 🔵 READ - সব মেসেজ দেখা

```php
// ফাইল: includes/functions.php
function fetch_all_contact_messages()

// SQL কমান্ড:
SELECT * FROM contact_messages ORDER BY submitted_at DESC

// ব্যবহার:
$messages = fetch_all_contact_messages(); // অ্যাডমিন প্যানেলে দেখানো হয়
```

---

## **८. পরীক্ষায় কমন প্রশ্ন এবং উত্তর**

### **Q1: CRUD কাকে বলে?**
**A:** Create, Read, Update, Delete - চারটি মৌলিক ডাটাবেস অপারেশন।

### **Q2: CREATE এর SQL কমান্ড কী?**
**A:** INSERT INTO table_name (columns) VALUES (values)

### **Q3: READ এর SQL কমান্ড কী?**
**A:** SELECT * FROM table_name WHERE condition

### **Q4: UPDATE এর SQL কমান্ড কী?**
**A:** UPDATE table_name SET column = value WHERE condition

### **Q5: DELETE এর SQL কমান্ড কী?**
**A:** DELETE FROM table_name WHERE condition

### **Q6: WHERE clause কেন প্রয়োজন?**
**A:** সঠিক রেকর্ড খুঁজে বের করার জন্য। WHERE ছাড়া DELETE সব রেকর্ড মুছে দেবে!

### **Q7: Prepared Statements কেন ব্যবহার করি?**
**A:** SQL Injection থেকে নিরাপত্তার জন্য। `?` ব্যবহার করে ডাটা নিরাপদভাবে পাঠানো হয়।

### **Q8: fetch() এবং fetchAll() এর পার্থক্য কী?**
**A:** 
- `fetch()` = একটি রেকর্ড ফেরত দেয়
- `fetchAll()` = সব রেকর্ড ফেরত দেয়

### **Q9: আপনার প্রজেক্টে কত ধরনের CRUD অপারেশন আছে?**
**A:** ৫ ধরনের:
1. Products CRUD
2. Users CRUD
3. Cart CRUD
4. Orders CRUD
5. Auctions CRUD

### **Q10: প্রোডাক্ট তৈরির সময় কী ভ্যালিডেশন প্রয়োজন?**
**A:** 
- পণ্যের নাম খালি না হওয়া
- দাম ০ এর বেশি হওয়া
- ছবি সঠিক ফরম্যাটে হওয়া
- স্টক সংখ্যা হওয়া

---

## **९. CRUD অপারেশনের সামারি টেবিল**

| টেবিল | CREATE | READ | UPDATE | DELETE |
|--------|--------|------|--------|--------|
| **products** | create_product() | fetch_product(s) | update_product() | delete_product() |
| **users** | create_user() | authenticate() | - | - |
| **cart** | add_to_cart() | fetch_cart_items() | (in add_to_cart) | remove_cart_item() |
| **orders** | create_order() | fetch_orders_for_user() | update_order_status() | - |
| **custom_orders** | save_custom_order() | fetch_custom_orders() | - | - |
| **auctions** | create_auction() | fetch_auction(s) | update_auction_status() | - |
| **bids** | place_bid() | fetch_bids() | - | - |
| **contact_messages** | save_contact_message() | fetch_all_contact_messages() | - | - |

---

## **०१०. দ্রুত চেক লিস্ট**

✅ CREATE - ডাটা যোগ করার জন্য INSERT ব্যবহার করি
✅ READ - ডাটা খোঁজার জন্য SELECT ব্যবহার করি
✅ UPDATE - ডাটা পরিবর্তনের জন্য UPDATE ব্যবহার করি এবং WHERE দিই
✅ DELETE - ডাটা মুছার জন্য DELETE ব্যবহার করি এবং WHERE দিই
✅ Prepared Statements ব্যবহার করি নিরাপত্তার জন্য
✅ WHERE clause দিই যাতে সব ডাটা মুছা না যায়
✅ fetch() এবং fetchAll() সঠিকভাবে ব্যবহার করি
✅ JOIN ব্যবহার করি একাধিক টেবিল থেকে ডাটা খোঁজার জন্য

---

**গুডলাক আপনার ডাটাবেস পরীক্ষায়!** 🎓✨
