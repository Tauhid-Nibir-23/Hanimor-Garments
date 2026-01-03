# 🎯 CRUD অপারেশন - সম্পূর্ণ বাংলা গাইড
## HANIMOR প্রজেক্ট

---

## **১. CRUD কী?**

**CRUD** হল চারটি মৌলিক ডাটাবেস অপারেশন:

| সংক্ষিপ্ত | পূর্ণ রূপ | অর্থ | SQL কমান্ড |
|---------|---------|------|----------|
| **C** | Create | তৈরি করা | INSERT |
| **R** | Read | পড়া/খুঁজা | SELECT |
| **U** | Update | পরিবর্তন করা | UPDATE |
| **D** | Delete | মুছে ফেলা | DELETE |

---

## **২. CREATE - নতুন ডাটা যোগ করা**

### **কী হয়?**
ডাটাবেসে নতুন রেকর্ড যোগ করা।

### **SQL কমান্ড:**
```sql
INSERT INTO table_name (column1, column2, column3) 
VALUES (value1, value2, value3);
```

### **আপনার প্রজেক্টের উদাহরণ:**

#### ✅ নতুন পণ্য তৈরি করা:
```php
function create_product($name, $description, $price, $category, $image, $stock) {
    global $pdo;
    $stmt = $pdo->prepare('INSERT INTO products 
        (name, description, price, category, image, stock) 
        VALUES (?, ?, ?, ?, ?, ?)');
    return $stmt->execute([$name, $description, $price, $category, $image, $stock]);
}
```

**কীভাবে কাজ করে:**
1. `INSERT INTO products` - `products` টেবিলে নতুন রেকর্ড যোগ করা শুরু করা
2. `(name, description, price...)` - কোন কলামে ডাটা যাবে
3. `VALUES (?, ?, ?, ...)` - `?` প্রতিটি মান প্লেসহোল্ডার (নিরাপদ)
4. `execute([...])` - আসল মান দিয়ে কমান্ড চালানো

**ব্যবহার:**
```php
create_product('Panjabi', 'Men Panjabi', 500, 'Men', 'image.jpg', 100);
// Result: products টেবিলে নতুন পাঞ্জাবি প্রোডাক্ট যোগ হয়েছে
```

---

#### ✅ নতুন ইউজার তৈরি করা:
```php
function create_user($name, $email, $password, $phone = null, $role = 'customer') {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO users 
            (name, email, password, phone, role) 
            VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$name, $email, hash_password($password), $phone, $role]);
    } catch (PDOException $e) {
        return false;
    }
}
```

---

#### ✅ কার্টে প্রোডাক্ট যোগ করা:
```php
function add_to_cart($user_id, $product_id, $quantity) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('INSERT INTO cart 
            (user_id, product_id, quantity) 
            VALUES (?, ?, ?)');
        return $stmt->execute([$user_id, $product_id, $quantity]);
    } catch (PDOException $e) {
        return false;
    }
}
```

---

## **३. READ - ডাটা খুঁজা/পড়া**

### **কী হয়?**
ডাটাবেস থেকে ডাটা খুঁজে বের করা এবং দেখানো।

### **SQL কমান্ড:**
```sql
SELECT column1, column2 FROM table_name WHERE condition;
```

### **আপনার প্রজেক্টের উদাহরণ:**

#### ✅ একটি নির্দিষ্ট পণ্য খুঁজা:
```php
function fetch_product($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(); // একটি রেকর্ড ফেরত দেয়
}
```

**ব্যবহার:**
```php
$product = fetch_product(5);
echo $product['name']; // Output: পণ্যের নাম
```

---

#### ✅ সব পণ্য খুঁজা:
```php
function fetch_products() {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products ORDER BY created_at DESC');
    $stmt->execute();
    return $stmt->fetchAll(); // সব রেকর্ড ফেরত দেয়
}
```

**ব্যবহার:**
```php
$products = fetch_products();
foreach($products as $product) {
    echo $product['name']; // প্রতিটি পণ্যের নাম প্রিন্ট করা
}
```

---

#### ✅ ট্রেন্ডিং পণ্য খুঁজা:
```php
function fetch_trending_products($limit = 6) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM products 
        WHERE is_trending = 1 
        ORDER BY created_at DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
```

**ব্যবহার:**
```php
$trending = fetch_trending_products(3); // শুধু ৩টি ট্রেন্ডিং পণ্য
```

---

#### ✅ কার্টের সব আইটেম খুঁজা:
```php
function fetch_cart_items($user_id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare('SELECT c.*, p.name, p.price, p.image FROM cart c 
                               LEFT JOIN products p ON c.product_id = p.id 
                               WHERE c.user_id = ? 
                               ORDER BY c.added_on DESC');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
```

**ব্যবহার:**
```php
$cart_items = fetch_cart_items(10); // ইউজার ID ১০ এর কার্টের আইটেম
```

---

#### ✅ ইউজার খোঁজা (লগইনের জন্য):
```php
function authenticate($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && verify_password($password, $user['password'])) {
        return $user; // ইউজার মিলেছে
    }
    return null; // ইউজার নেই
}
```

---

## **४. UPDATE - ডাটা পরিবর্তন করা**

### **কী হয়?**
বিদ্যমান রেকর্ডের তথ্য পরিবর্তন করা।

### **SQL কমান্ড:**
```sql
UPDATE table_name SET column1 = value1, column2 = value2 WHERE id = condition;
```

### **আপনার প্রজেক্টের উদাহরণ:**

#### ✅ পণ্যের তথ্য আপডেট করা:
```php
function update_product($id, $name, $description, $price, $category, $image, 
                        $is_featured, $is_trending, $stock) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE products SET 
        name = ?, 
        description = ?, 
        price = ?, 
        category = ?, 
        image = ?, 
        is_featured = ?, 
        is_trending = ?, 
        stock = ?, 
        updated_at = NOW() 
        WHERE id = ?');
    return $stmt->execute([$name, $description, $price, $category, $image, 
                          $is_featured, $is_trending, $stock, $id]);
}
```

**ব্যবহার:**
```php
update_product(5, 'নতুন নাম', 'নতুন বর্ণনা', 600, 'Men', 'new_image.jpg', 1, 1, 50);
// Result: ID ৫ এর পণ্যের সব তথ্য পরিবর্তন হয়েছে
```

---

#### ✅ কার্টের পরিমাণ বৃদ্ধি করা:
```php
// add_to_cart() এর মধ্যে:
$stmt = $pdo->prepare('UPDATE cart SET quantity = quantity + ? WHERE id = ?');
$stmt->execute([$quantity, $existing['id']]);
```

---

## **५. DELETE - ডাটা মুছে ফেলা**

### **কী হয়?**
ডাটাবেস থেকে রেকর্ড সম্পূর্ণভাবে মুছে ফেলা।

### **SQL কমান্ড:**
```sql
DELETE FROM table_name WHERE condition;
```

### **আপনার প্রজেক্টের উদাহরণ:**

#### ✅ পণ্য মুছে ফেলা:
```php
function delete_product($id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
    return $stmt->execute([$id]);
}
```

**ব্যবহার:**
```php
delete_product(5); // ID ৫ এর পণ্য মুছে ফেলা হয়েছে
```

---

#### ✅ কার্ট থেকে একটি আইটেম মুছা:
```php
function remove_cart_item($cart_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
    return $stmt->execute([$cart_id, $user_id]);
}
```

**ব্যবহার:**
```php
remove_cart_item(3, 10); // কার্ট ID ৩ মুছা হয়েছে (শুধুমাত্র ইউজার ১০ এর)
```

---

#### ✅ সম্পূর্ণ কার্ট মুছা:
```php
function clear_cart($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM cart WHERE user_id = ?');
    return $stmt->execute([$user_id]);
}
```

---

## **६. গুরুত্বপূর্ণ নিরাপত্তা টিপস**

### ❌ খারাপ (অনিরাপদ):
```php
$query = "SELECT * FROM products WHERE id = " . $_GET['id'];
// SQL Injection আক্রমণের ঝুঁকি!
```

### ✅ ভালো (নিরাপদ):
```php
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$_GET['id']]);
// Prepared Statements ব্যবহার করা হয়েছে - নিরাপদ!
```

---

## **७. WHERE Clause - সঠিক রেকর্ড খুঁজা**

### **কেন গুরুত্বপূর্ণ?**
WHERE ছাড়া DELETE সব রেকর্ড মুছে দেবে!

### **উদাহরণ:**
```php
// ❌ ভুল - সব পণ্য মুছা হয়ে যাবে!
DELETE FROM products;

// ✅ সঠিক - শুধু ID ৫ মুছা হবে
DELETE FROM products WHERE id = 5;

// ✅ সঠিক - শুধু ইউজারের কার্ট মুছা হবে
DELETE FROM cart WHERE user_id = 10;
```

---

## **८. FETCH vs FETCHALL পার্থক্য**

| মেথড | রিটার্ন | ব্যবহার |
|------|--------|--------|
| `fetch()` | একটি রেকর্ড | একটি নির্দিষ্ট রেকর্ড খুঁজতে |
| `fetchAll()` | সব রেকর্ড (অ্যারে) | একাধিক রেকর্ড খুঁজতে |

```php
// fetch() - একটি পণ্য
$product = $stmt->fetch();
echo $product['name']; // OK

// fetchAll() - সব পণ্য
$products = $stmt->fetchAll();
foreach($products as $p) {
    echo $p['name'];
}
```

---

## **९. আপনার প্রজেক্টে CRUD ব্যবহার**

### **Products Management (admin/products.php):**
```
CREATE → নতুন পণ্য যোগ করা
READ   → পণ্য লিস্ট দেখা
UPDATE → পণ্য এডিট করা
DELETE → পণ্য মুছা
```

### **Shopping (products.php, cart.php):**
```
READ   → পণ্য খুঁজা এবং দেখা
CREATE → কার্টে যোগ করা
UPDATE → কার্টে পরিমাণ বৃদ্ধি করা
DELETE → কার্ট থেকে সরানো
```

### **User Management (signup.php, login.php):**
```
CREATE → নতুন ইউজার তৈরি করা
READ   → লগইনের জন্য ইউজার খোঁজা
```

---

## **१०. পরীক্ষায় যা জিজ্ঞাসা করতে পারে**

❓ **CRUD কাকে বলে?**
→ Create, Read, Update, Delete - চারটি মৌলিক ডাটাবেস অপারেশন

❓ **CREATE এর SQL কমান্ড কী?**
→ INSERT INTO

❓ **READ এর SQL কমান্ড কী?**
→ SELECT

❓ **UPDATE এর SQL কমান্ড কী?**
→ UPDATE ... SET

❓ **DELETE এর SQL কমান্ড কী?**
→ DELETE FROM ... WHERE

❓ **Prepared Statements কেন ব্যবহার করি?**
→ SQL Injection থেকে নিরাপত্তার জন্য

❓ **WHERE clause কেন প্রয়োজন?**
→ সঠিক রেকর্ড খুঁজে বের করার জন্য (সব মুছা হয় না)

---

## **প্রজেক্টের মূল CRUD ফাংশন তালিকা**

| ফাংশন | অপারেশন | কাজ |
|--------|-----------|------|
| `create_product()` | CREATE | পণ্য তৈরি |
| `fetch_product()` | READ | একটি পণ্য খুঁজা |
| `fetch_products()` | READ | সব পণ্য খুঁজা |
| `update_product()` | UPDATE | পণ্য আপডেট |
| `delete_product()` | DELETE | পণ্য মুছা |
| `create_user()` | CREATE | ইউজার তৈরি |
| `authenticate()` | READ | ইউজার খোঁজা (লগইন) |
| `add_to_cart()` | CREATE | কার্টে যোগ |
| `fetch_cart_items()` | READ | কার্ট দেখা |
| `remove_cart_item()` | DELETE | কার্ট আইটেম মুছা |
| `clear_cart()` | DELETE | কার্ট সম্পূর্ণ মুছা |
| `create_order()` | CREATE | অর্ডার তৈরি |

---

## **१०. JOIN অপারেশন - দুটি টেবিল থেকে ডাটা খোঁজা**

### **JOIN কী?**
যখন দুটি বা তার বেশি টেবিল থেকে একসাথে ডাটা খোঁজা প্রয়োজন হয়, তখন JOIN ব্যবহার করি।

### **কেন প্রয়োজন?**
**উদাহরণ:** কার্টে পণ্যের তথ্য দেখাতে হলে:
- `cart` টেবিলে আছে: cart_id, user_id, **product_id**, quantity
- `products` টেবিলে আছে: id, **name**, **price**, **image**

এই দুটো টেবিল একসাথে খুঁজতে হবে যাতে পণ্যের নাম এবং দাম দেখা যায়।

### **SQL কমান্ড:**
```sql
SELECT c.*, p.name, p.price, p.image 
FROM cart c 
LEFT JOIN products p ON c.product_id = p.id 
WHERE c.user_id = ?
```

### **আপনার প্রজেক্টে JOIN এর ব্যবহার:**

#### ✅ **১. কার্টের আইটেম দেখা (সবচেয়ে গুরুত্বপূর্ণ)**

```php
function fetch_cart_items($user_id) {
    global $pdo;
    $stmt = $pdo->prepare('
        SELECT c.*, p.name, p.price, p.image 
        FROM cart c 
        LEFT JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ? 
        ORDER BY c.added_on DESC'
    );
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}
```

**কীভাবে কাজ করে:**
1. **FROM cart c** - cart টেবিল নিচ্ছি (c = ছোট নাম)
2. **LEFT JOIN products p** - products টেবিল যুক্ত করছি (p = ছোট নাম)
3. **ON c.product_id = p.id** - কার্টের product_id দিয়ে products এর id মিলাচ্ছি
4. **WHERE c.user_id = ?** - শুধু এই ইউজারের কার্ট আইটেম

**ফলাফল:**
```
cart_id=1  | user_id=10 | product_id=5 | quantity=2 | name='Panjabi' | price=500 | image='pic.jpg'
cart_id=2  | user_id=10 | product_id=7 | quantity=1 | name='Shirt'   | price=800 | image='pic2.jpg'
```

---

#### ✅ **२. সব অর্ডার দেখা (অ্যাডমিনের জন্য)**

```php
function fetch_all_orders() {
    global $pdo;
    $stmt = $pdo->prepare('
        SELECT o.*, u.name AS customer_name, u.email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC'
    );
    $stmt->execute();
    return $stmt->fetchAll();
}
```

**কীভাবে কাজ করে:**
1. **o.*** - অর্ডারের সব তথ্য আনছি
2. **u.name AS customer_name** - ইউজারের নাম আনছি এবং customer_name নামে রেনাম করছি
3. **LEFT JOIN users u ON o.user_id = u.id** - অর্ডারের user_id দিয়ে users এর id মিলাচ্ছি

**ফলাফল:**
```
order_id=1 | total=5000 | customer_name='রহিম'  | email='rahim@mail.com'
order_id=2 | total=3500 | customer_name='করিম'  | email='karim@mail.com'
order_id=3 | total=7200 | customer_name='আয়েশা' | email='ayesha@mail.com'
```

---

#### ✅ **३. নিলামের বিড দেখা**

```php
function fetch_bids_for_auction($auction_id) {
    global $pdo;
    $stmt = $pdo->prepare('
        SELECT b.*, u.name AS bidder_name, u.email 
        FROM bids b 
        LEFT JOIN users u ON b.user_id = u.id 
        WHERE b.auction_id = ? 
        ORDER BY b.bid_amount DESC LIMIT 5'
    );
    $stmt->execute([$auction_id]);
    return $stmt->fetchAll();
}
```

**ফলাফল:**
```
bid_id=1 | auction_id=4 | bid_amount=5700 | bidder_name='হাসান'  | email='hasan@mail.com'
bid_id=2 | auction_id=4 | bid_amount=5600 | bidder_name='করিম'  | email='karim@mail.com'
bid_id=3 | auction_id=4 | bid_amount=5500 | bidder_name='রফিক'  | email='rafik@mail.com'
```

---

### **LEFT JOIN vs JOIN পার্থক্য:**

| ধরন | উদাহরণ | ফলাফল |
|-----|--------|--------|
| **LEFT JOIN** | কার্টে product নেই | কার্ট আইটেম দেখায়, শুধু name/price খালি |
| **INNER JOIN** | কার্টে product নেই | কার্ট আইটেম দেখায় না |

**আপনার কোডে LEFT JOIN ব্যবহৃত হয়েছে কারণ:**
- কার্টের প্রোডাক্ট মুছে গেলেও কার্ট আইটেম দেখাতে হবে
- order এর user মুছে গেলেও order দেখাতে হবে

---

### **JOIN এর টেবিল ম্যাপিং:**

| ফাংশন | টেবিল ১ | টেবিল २ | যুক্ত হয় কীভাবে |
|--------|---------|---------|-----------------|
| fetch_cart_items() | cart (c) | products (p) | c.product_id = p.id |
| fetch_all_orders() | orders (o) | users (u) | o.user_id = u.id |
| fetch_bids_for_auction() | bids (b) | users (u) | b.user_id = u.id |
| fetch_bids_for_user() | bids (b) | auctions (a) | b.auction_id = a.id |

---

### **পরীক্ষায় কমন প্রশ্ন:**

❓ **আপনার কোডে কোথায় JOIN ব্যবহার করেছেন?**
→ কার্ট, অর্ডার এবং নিলাম ডেটা দেখানোর সময়। একাধিক টেবিল থেকে তথ্য একসাথে খোঁজার জন্য।

❓ **LEFT JOIN এবং INNER JOIN এর পার্থক্য কী?**
→ LEFT JOIN এ একটি টেবিলের ডাটা মিস হলেও ফলাফল দেয়। INNER JOIN এ দুটোতেই থাকতে হয়।

❓ **কার্টে পণ্য নাম এবং দাম কীভাবে পাচ্ছেন?**
→ JOIN এর মাধ্যমে। cart টেবিলে শুধু product_id আছে, products টেবিলে name এবং price আছে। দুটো মিলিয়ে ডাটা খুঁজছি।

// functions.php এ এই 4টি ফাংশন আছে যেখানে JOIN ব্যবহার করা হয়েছে:

1️⃣ fetch_cart_items() - LEFT JOIN
2️⃣ fetch_all_orders() - LEFT JOIN
3️⃣ fetch_bids_for_auction() - LEFT JOIN
4️⃣ fetch_bids_for_user() - INNER JOIN

---

**গুডলাক পরীক্ষায়! 🎓✨**
