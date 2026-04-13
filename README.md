# 🌐 WordPress Multisite - Network Site Stats Plugin
## Sinh viên thực hiện
Vũ Minh Thành - 23810310236

## 📌 Giới thiệu

Dự án này thực hiện cấu hình **WordPress Multisite** và xây dựng một plugin giúp **quản lý tập trung các website con** trong hệ thống.

Hệ thống cho phép tạo nhiều website (site con) chạy trên cùng một WordPress, giúp quản trị dễ dàng và tiết kiệm tài nguyên.

---

## 🎯 Mục tiêu

* Hiểu kiến trúc WordPress Multisite (Sub-directory)
* Cấu hình hệ thống qua `wp-config.php` và `.htaccess`
* Xây dựng plugin hoạt động ở chế độ **Network Activate**
* Quản lý và thống kê các site trong toàn hệ thống

---

## 🏗️ Kiến trúc hệ thống

* Mô hình: **Multisite (Sub-directory)**
* Ví dụ:

  * `http://localhost/vu_minh_thanh/`
  * `http://localhost/vu_minh_thanh/site-a`
  * `http://localhost/vu_minh_thanh/site-b`

---

## ⚙️ Cài đặt và chạy dự án

### 1. Clone repository

```bash
git clone https://github.com/your-username/wordpress-multisite-project.git
```

---

### 2. Copy vào XAMPP

Di chuyển thư mục project vào:

```
C:/xampp/htdocs/
```

---

### 3. Import database

* Mở: http://localhost/phpmyadmin
* Tạo database mới (ví dụ: `vu_minh_thanh`)
* Import file:

```
database/vu_minh_thanh.sql
```

---

### 4. Cấu hình WordPress

#### wp-config.php

Thêm:

```php
define('MULTISITE', true);
define('SUBDOMAIN_INSTALL', false);
define('DOMAIN_CURRENT_SITE', 'localhost');
define('PATH_CURRENT_SITE', '/vu_minh_thanh/');
define('SITE_ID_CURRENT_SITE', 1);
define('BLOG_ID_CURRENT_SITE', 1);
```

---

#### .htaccess

```apache
RewriteEngine On
RewriteBase /vu_minh_thanh/
RewriteRule ^index\.php$ - [L]

RewriteRule ^([_0-9a-zA-Z-]+/)?wp-admin$ $1wp-admin/ [R=301,L]

RewriteCond %{REQUEST_FILENAME} -f [OR]
RewriteCond %{REQUEST_FILENAME} -d
RewriteRule ^ - [L]

RewriteRule . /vu_minh_thanh/index.php [L]
```

---

### 5. Truy cập hệ thống

* Trang chính:
  http://localhost/vu_minh_thanh/

* Network Admin:
  http://localhost/vu_minh_thanh/wp-admin/network/

---

## 🧩 Plugin: Network Site Stats

### 📁 Vị trí

```
wp-content/plugins/network-site-stats/
```

---

### 🚀 Cách kích hoạt

* Vào **Network Admin → Plugins**
* Chọn **Network Activate**

---

### 📊 Chức năng chính

Plugin hiển thị danh sách tất cả site trong hệ thống:

* ID của site
* Tên site
* Số lượng bài viết
* Ngày đăng bài mới nhất

---

## 🧠 Giải thích kỹ thuật

### 🔹 get_sites()

Lấy danh sách tất cả site trong mạng Multisite

---

### 🔹 switch_to_blog($blog_id)

Chuyển ngữ cảnh sang site con để truy vấn dữ liệu chính xác

---

### 🔹 restore_current_blog()

Trả về site ban đầu sau khi xử lý xong

---

### 🔹 wp_count_posts()

Đếm số bài viết đã publish

---

### 🔹 get_posts()

Lấy bài viết mới nhất

---

## 🗄️ Kiến trúc Database

### 🔸 Bảng dùng chung:

* wp_users
* wp_usermeta
* wp_blogs
* wp_site

### 🔸 Bảng riêng từng site:

* wp_2_posts
* wp_3_posts
* ...

👉 Mỗi site có dữ liệu riêng biệt

---

## 📸 Kết quả

Plugin hiển thị bảng thống kê giúp Super Admin:

* Theo dõi hoạt động các site
* Kiểm tra nội dung nhanh
* Quản lý toàn hệ thống dễ dàng

---

## 🛠️ Công nghệ sử dụng

* WordPress
* PHP
* MySQL
* XAMPP

---
