# ArtHub Persia — نسخه اول (MVP)

پلتفرم عمومی برای آرتیست‌های فارسی‌زبان. بک‌اند PHP خام با معماری MVC، دیتابیس MySQL، فرانت‌اند HTML/CSS/JS ساده با حالت دارک مود پیش‌فرض.

## پیش‌نیازها
- PHP 8.1+
- MySQL 8+ (یا MariaDB 10.4+)
- Apache با mod_rewrite فعال (یا Nginx با تنظیم rewrite معادل)

## نصب دیتابیس (بدون نیاز به نوشتن کد)

فایل `database/install.sql` همه‌چیز رو یک‌جا انجام می‌ده: ساخت جدول‌ها، سبک‌های هنری پیش‌فرض، و یک کاربر ادمین آماده — دیگه نیازی به اجرای `php database/seed.php` از خط فرمان نیست.

**روش پیشنهادی (هاست اشتراکی با cPanel):**
1. توی cPanel از بخش «MySQL Databases» یک دیتابیس خالی و یک کاربر دیتابیس بساز و کاربر رو به دیتابیس وصل کن (دسترسی کامل/ALL PRIVILEGES).
2. برو توی phpMyAdmin، همون دیتابیس خالی رو از منوی سمت چپ انتخاب کن.
3. تب **Import** رو بزن، فایل `database/install.sql` رو انتخاب و Go/Import کن.
4. همین! جدول‌ها ساخته می‌شن و یک کاربر ادمین آماده داری:
   - ایمیل: `admin@arthubpersia.test`
   - رمز: `ChangeMe123!`

**روش خط‌فرمان (VPS):**
```
mysql -u USERNAME -p DBNAME < database/install.sql
```

فایل قابل اجرای دوباره است (idempotent) — اگه دوباره importش کنی خطای «جدول از قبل وجود دارد» نمی‌ده.

⚠️ در حال حاضر برنامه صفحه‌ی «تغییر رمز عبور» ندارد. برای عوض کردن رمز ادمین، فعلاً باید مستقیم از phpMyAdmin روی رکورد کاربر ادمین مقدار `password_hash` رو با یک هش bcrypt جدید جایگزین کنی، یا از من بخواهی این قابلیت رو به پنل اضافه کنم.



## ساختار پروژه (MVC)

```
app/
  core/         → Router, Controller پایه, Model پایه
  controllers/  → HomeController, AuthController, ArtistController,
                  OrderController, ReviewController, MessageController,
                  AdminController
  models/       → User, ArtistProfile, PortfolioItem, Order, Review,
                  MessageThread, ArtStyle
  views/        → قالب‌های PHP (layouts/main.php برای صفحات عمومی،
                  layouts/auth.php برای ورود/ثبت‌نام)
config/         → config.php (تنظیمات), database.php (اتصال PDO)
database/       → schema.sql (ساختار کامل دیتابیس), seed.php (ادمین اولیه)
public/         → نقطه ورود (index.php) + assets (CSS/JS)
public/uploads/→ فایل‌های آپلودی (نمونه‌کار، آواتار) — عمداً داخل public/ است تا مرورگر مستقیم نمایششون بده
```

## وضعیت فازها (طبق برنامه پیشنهادی)

- ✅ **فاز ۱ — دیتابیس و ساختار**: schema کامل شامل users، artist_profiles، art_styles،
  portfolio_items، orders + order_status_log، conversations/messages، reviews، admin_logs.
- ✅ **فاز ۲ — صفحه اصلی و لاگین**: صفحه اصلی با هیرو، جستجوی سریع، آرتیست‌های
  منتخب؛ ثبت‌نام دو-نقشی (مشتری/آرتیست)، ورود، CSRF، هش رمز عبور.
- ✅ **فاز ۳ — پروفایل آرتیست**: پروفایل عمومی، پنل مدیریت پروفایل، آپلود
  نمونه‌کار، انتخاب سبک‌های هنری.
- ✅ **فاز ۴ — سیستم کمیسیون و سفارش**: تغییر وضعیت کمیسیون (باز/محدود/بسته)،
  ثبت سفارش، گردش وضعیت سفارش (در انتظار → پذیرفته → در حال انجام → اصلاح →
  تحویل → تکمیل)، تاریخچه تغییر وضعیت، نظر و امتیاز بعد از تکمیل.
- ✅ **فاز ۵ — پنل ادمین**: آمار کلی، مدیریت وضعیت کاربران، مدیریت (تغییر
  اجباری وضعیت) سفارش‌ها.
- ✅ سیستم پیام ساده بین کاربران (مستقل از فازبندی اصلی، ولی برای اتصال
  مشتری/آرتیست ضروری بود).

## نکات امنیتی مهم قبل از production
- `APP_ENV` را در `config.php` روی `production` بگذارید تا خطاها نمایش داده نشوند.
- HTTPS الزامی است (کوکی سشن با `secure=true` تنظیم شود).
- محدودیت نرخ (rate limiting) روی فرم‌های ورود/ثبت‌نام اضافه کنید.
- اعتبارسنجی نوع فایل آپلودی در سمت سرور با بررسی MIME واقعی (نه فقط پسوند) تقویت شود.
- رمز ادمین پیش‌فرض را بلافاصله تغییر دهید.

## گام‌های بعدی پیشنهادی
- اعلان‌های ایمیلی (تغییر وضعیت سفارش، پیام جدید)
- پرداخت آنلاین (درگاه ایرانی) برای قفل شدن قیمت سفارش
- صفحه‌بندی (pagination) برای جستجو و لیست سفارش‌ها در مقیاس بزرگ
- آپلود چندفایلی برای تحویل نهایی سفارش (`order_deliverables` در دیتابیس آماده است)


## Social login setup

The login buttons are wired to `/auth/google`, `/auth/x`, and `/auth/instagram`. OAuth providers require credentials issued by their own developer consoles; the site cannot create those credentials automatically.

Set the following server environment variables before production: `ARTHUB_GOOGLE_CLIENT_ID`, `ARTHUB_GOOGLE_CLIENT_SECRET`, `ARTHUB_X_CLIENT_ID`, `ARTHUB_X_CLIENT_SECRET`, `ARTHUB_INSTAGRAM_CLIENT_ID`, and `ARTHUB_INSTAGRAM_CLIENT_SECRET`. Register the exact HTTPS callback URLs shown in `.env.example`. OAuth redirect URIs must match exactly. Google specifically requires an authorized redirect URI and HTTPS for production.

Instagram Login availability depends on Meta/Instagram's current account/app eligibility; consumer Instagram accounts are not equivalent to Professional-account API access.
