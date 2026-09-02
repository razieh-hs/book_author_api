# Book & Author Management API

پیاده‌سازی یک API مدیریت کتاب و نویسنده با Laravel، شامل احراز هویت توکن‌محور و عملیات کامل مدیریتی روی دو موجودیت مرتبط.

## درباره‌ی پروژه

این API به کاربران احراز هویت‌شده اجازه می‌دهد نویسندگان و کتاب‌ها را مدیریت کنند. هر کتاب به یک نویسنده مرتبط است و در خروجی همراه با اطلاعات کامل نویسنده‌اش بازگردانده می‌شود. علاوه بر عملیات پایه‌ی CRUD، امکان فیلترسازی کتاب‌ها بر اساس ژانر، نویسنده، و سال انتشار نیز فراهم شده است.

پروژه به‌عنوان کار پایانی دوره‌ی کارآموزی توسعه یافته و در طول پیاده‌سازی، تمرکز بر رعایت اصول استاندارد Laravel (Eloquent Relationships، Route Model Binding، Form Validation، و Eager Loading) بوده است.

## پشته‌ی فناوری

| لایه | فناوری |
|---|---|
| زبان | PHP 8.3 |
| فریم‌ورک | Laravel 13 |
| پایگاه‌داده | MySQL |
| احراز هویت | Laravel Sanctum |
| محیط توسعه | Laragon |
| ابزار تست | Postman |

## معماری داده

پروژه از دو موجودیت اصلی با رابطه‌ی یک‌به‌چند تشکیل شده است:

```
Author (1) ──────< (N) Book
```

| موجودیت | فیلدها |
|---|---|
| **Author** | `id`, `name`, `nationality`, `birth_date`, `created_at`, `updated_at` |
| **Book** | `id`, `title`, `genre`, `published_year`, `author_id`, `created_at`, `updated_at` |

رابطه در سطح مدل به این صورت تعریف شده است:

```php
// Author.php
public function books(): HasMany
{
    return $this->hasMany(Book::class);
}

// Book.php
public function author(): BelongsTo
{
    return $this->belongsTo(Author::class);
}
```

## راه‌اندازی محیط توسعه

### پیش‌نیازها
| ابزار | نسخه‌ی حداقلی |
|---|---|
| PHP | 8.1 |
| Composer | آخرین نسخه |
| MySQL | 5.7+ |

### مراحل

```bash
git clone https://github.com/razieh-hs/book_author_api.git
cd book_author_api
composer install
cp .env.example .env
php artisan key:generate
```

پیکربندی اتصال به پایگاه‌داده در فایل `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=book_author_api
DB_USERNAME=root
DB_PASSWORD=
```

اجرای مایگریشن‌ها و راه‌اندازی سرور توسعه:

```bash
php artisan migrate
php artisan serve
```

آدرس پیش‌فرض سرویس: `http://127.0.0.1:8000`

## احراز هویت

احراز هویت با Laravel Sanctum و به‌صورت Token-based پیاده‌سازی شده است. پس از ثبت‌نام یا ورود موفق، یک توکن دسترسی صادر می‌شود که باید در تمام درخواست‌های بعدی (به‌جز ثبت‌نام و ورود) در هدر ارسال شود:

```
Authorization: Bearer {token}
```

| Method | Endpoint | نیازمند توکن |
|---|---|---|
| `POST` | `/api/register` | خیر |
| `POST` | `/api/login` | خیر |
| `POST` | `/api/logout` | بله |

**نمونه‌ی ثبت‌نام:**

درخواست:
```json
{
  "name": "Razieh Hosseini",
  "email": "razieh@example.com",
  "password": "123456"
}
```

پاسخ `201 Created`:
```json
{
  "message": "User registered successfully",
  "token": "1|abcdef123456..."
}
```

## Endpoint های نویسندگان

| Method | Endpoint | ورودی | پاسخ موفق |
|---|---|---|---|
| `GET` | `/api/authors` | - | `200` لیست نویسندگان |
| `GET` | `/api/authors/{id}` | - | `200` یک نویسنده |
| `POST` | `/api/authors` | `name*, nationality, birth_date` | `201` نویسنده‌ی ساخته‌شده |
| `PUT` | `/api/authors/{id}` | هر فیلد به‌صورت اختیاری | `200` نویسنده‌ی به‌روزشده |
| `DELETE` | `/api/authors/{id}` | - | `200` پیام تایید حذف |

*ستاره به معنای فیلد الزامی است.*

## Endpoint های کتاب‌ها

| Method | Endpoint | ورودی | پاسخ موفق |
|---|---|---|---|
| `GET` | `/api/books` | Query params اختیاری برای فیلتر | `200` لیست کتاب‌ها (همراه نویسنده) |
| `GET` | `/api/books/{id}` | - | `200` یک کتاب (همراه نویسنده) |
| `POST` | `/api/books` | `title*, author_id*, genre, published_year` | `201` کتاب ساخته‌شده |
| `PUT` | `/api/books/{id}` | هر فیلد به‌صورت اختیاری | `200` کتاب به‌روزشده |
| `DELETE` | `/api/books/{id}` | - | `200` پیام تایید حذف |

**فیلترسازی** از طریق Query String و قابل ترکیب:

```
GET /api/books?genre=Fiction
GET /api/books?author_id=3
GET /api/books?published_year=1949
GET /api/books?genre=Fiction&published_year=1987
```

**نمونه‌ی پاسخ (شامل اطلاعات نویسنده):**
```json
{
  "id": 4,
  "title": "1984",
  "genre": "Dystopian",
  "published_year": 1949,
  "author_id": 3,
  "author": {
    "id": 3,
    "name": "George Orwell",
    "nationality": "British",
    "birth_date": "1903-06-25"
  }
}
```

## اعتبارسنجی و مدیریت خطا

تمام ورودی‌ها پیش از پردازش، توسط لایه‌ی Validation لاراول بررسی می‌شوند:

| بررسی | نتیجه در صورت نقض |
|---|---|
| فیلدهای الزامی خالی باشند | `422 Unprocessable Content` |
| ایمیل قبلاً ثبت شده باشد | `422` با پیام مشخص |
| `author_id` در جدول authors وجود نداشته باشد | `422` (قانون `exists:authors,id`) |
| رکورد درخواستی (نویسنده/کتاب) یافت نشود | `404 Not Found` (خودکار توسط Route Model Binding) |
| ورود با اطلاعات نادرست | `401 Unauthorized` |
| دسترسی بدون توکن معتبر به مسیر محافظت‌شده | `401 Unauthorized` |

## نکات پیاده‌سازی

**Route Model Binding**
در متدهای `show`، `update`، و `destroy`، پارامتر مسیر مستقیماً به‌عنوان نمونه‌ی مدل (به‌جای شناسه‌ی خام) دریافت می‌شود. جست‌وجوی رکورد و بازگرداندن خطای ۴۰۴ در صورت عدم وجود، به‌صورت خودکار توسط فریم‌ورک انجام می‌شود.

**Eager Loading**
برای جلوگیری از مشکل N+1 Query هنگام بازگرداندن اطلاعات نویسنده در کنار هر کتاب، از `with('author')` در کوئری فهرست و `load('author')` پس از عملیات ایجاد/ویرایش استفاده شده است.

**رمزنگاری اطلاعات حساس**
رمز عبور کاربران با تابع `Hash::make()` پیش از ذخیره در پایگاه‌داده رمزنگاری می‌شود و در هیچ نقطه‌ای به‌صورت متن ساده ذخیره یا بازگردانده نمی‌شود.

**اصلاح نوع داده‌ی published_year**
در نسخه‌ی اولیه، این ستون از نوع `YEAR` تعریف شده بود که در MySQL تنها بازه‌ی سال ۱۹۰۱ تا ۲۱۵۵ را پشتیبانی می‌کند. برای پشتیبانی از آثار قدیمی‌تر (مانند کتاب‌های قرن نوزدهم)، این ستون طی یک مایگریشن اصلاحی به نوع `integer` تغییر یافت.

## روش تست

تمام Endpoint ها با Postman و برای هر دو حالت موفق و ناموفق تست شده‌اند. مراحل کلی تست:

1. ثبت‌نام یا ورود برای دریافت توکن
2. تنظیم توکن در تب Authorization به‌صورت Bearer Token
3. اجرای عملیات CRUD روی نویسندگان و کتاب‌ها
4. بررسی فیلترها به‌صورت مجزا و ترکیبی
5. بررسی سناریوهای خطا (اعتبارسنجی، عدم وجود توکن، ارجاع نامعتبر)


