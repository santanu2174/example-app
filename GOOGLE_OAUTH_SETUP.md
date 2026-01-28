# Google OAuth Login/Register Setup - সম্পূর্ণ গাইড

## ✅ যা যা করা হয়েছে:

### 1. **Laravel Socialite Package Installed**
```bash
composer require laravel/socialite
```

### 2. **Database Migration**
- `users` table এ `google_id` column যোগ করা হয়েছে
- `password` field nullable করা হয়েছে (Google users এর জন্য)
- Migration run করা হয়েছে ✅

### 3. **Google OAuth Controller তৈরি**
📁 `app/Http/Controllers/Auth/GoogleController.php`

**Features:**
- Google এ redirect করে authentication এর জন্য
- Callback handle করে এবং user data receive করে
- নতুন user create করে database এ
- Existing user কে login করায়
- Email দিয়ে user খুঁজে Google ID update করে

### 4. **Routes Configuration**
📁 `routes/web.php`

```php
// Google OAuth Routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// User Dashboard (Protected)
Route::middleware(['auth'])->group(function() {
    Route::get('/dashboard', [FrontendDashboardController::class, 'dashboard'])->name('frontened.dashboard');
});
```

### 5. **Frontend Integration**
- **Login Page**: Google button এ route link যোগ করা হয়েছে
- **Register Page**: Google button এ route link যোগ করা হয়েছে
- Facebook ও Twitter button remove করা হয়েছে

### 6. **Configuration Files**
- `.env` file এ Google credentials placeholders যোগ করা হয়েছে
- `config/services.php` এ Google service configuration যোগ করা হয়েছে

---

## 🔧 Google Cloud Console Setup (আপনাকে করতে হবে):

### Step 1: Google Cloud Console এ যান
1. যান: https://console.cloud.google.com/
2. নতুন Project তৈরি করুন অথবা existing project select করুন

### Step 2: OAuth Consent Screen Setup
1. বাম sidebar থেকে **"APIs & Services"** > **"OAuth consent screen"** এ যান
2. **User Type**: "External" select করুন
3. **App Information** fill করুন:
   - App name: আপনার app এর নাম
   - User support email: আপনার email
   - Developer contact: আপনার email
4. **Save and Continue**

### Step 3: Create OAuth 2.0 Credentials
1. **"APIs & Services"** > **"Credentials"** এ যান
2. **"+ CREATE CREDENTIALS"** > **"OAuth client ID"** click করুন
3. **Application type**: "Web application" select করুন
4. **Name**: যেকোনো নাম দিন (যেমন: "My App Google Login")
5. **Authorized redirect URIs** এ add করুন:
   ```
   http://localhost:8000/auth/google/callback
   ```
6. **CREATE** button এ click করুন
7. আপনি **Client ID** এবং **Client Secret** পাবেন - এগুলো copy করুন

### Step 4: .env File Update করুন
📁 `c:\laragon\example-app\.env`

```env
GOOGLE_CLIENT_ID=আপনার-client-id-এখানে-paste-করুন
GOOGLE_CLIENT_SECRET=আপনার-client-secret-এখানে-paste-করুন
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

**উদাহরণ:**
```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnop.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-aBcDeFgHiJkLmNoPqRsTuVwXyZ
GOOGLE_REDIRECT_URI="http://localhost:8000/auth/google/callback"
```

### Step 5: Config Cache Clear করুন
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 🎯 কিভাবে কাজ করে:

### Login/Register Flow:

1. **User Google button এ click করে**
   - Login page: `http://localhost:8000/login`
   - Register page: `http://localhost:8000/register`

2. **Google Authentication page এ redirect হয়**
   - Route: `/auth/google`
   - User তার Google account দিয়ে login করে

3. **Google Callback**
   - Route: `/auth/google/callback`
   - Google user data return করে (name, email, avatar, google_id)

4. **User Creation/Login Logic:**
   
   **Case 1: নতুন User (Google ID নেই)**
   ```php
   - First name, Last name extract করা হয় name থেকে
   - Email, Google ID, Photo save করা হয়
   - Password = null (কারণ Google login)
   - Auto login করা হয়
   - Dashboard এ redirect
   ```

   **Case 2: Existing User (Email match)**
   ```php
   - Google ID update করা হয়
   - Auto login করা হয়
   - Dashboard এ redirect
   ```

   **Case 3: Returning Google User**
   ```php
   - Direct login করা হয়
   - Dashboard এ redirect
   ```

---

## 📊 Database Structure:

### Users Table এ নতুন Column:
```sql
google_id VARCHAR(255) NULLABLE
password VARCHAR(255) NULLABLE (changed from NOT NULL)
```

### Sample User Data (Google Login):
```
First_name: John
Last_name: Doe
name: John Doe
email: john.doe@gmail.com
google_id: 123456789012345678901
photo: https://lh3.googleusercontent.com/a/...
password: NULL
role: user
status: 1
email_verified_at: 2026-01-19 08:25:26
```

---

## 🧪 Testing:

### Local Testing:
1. Laravel server run করুন:
   ```bash
   php artisan serve
   ```

2. Browser এ যান: `http://localhost:8000/login`

3. **Google** button এ click করুন

4. Google account select করুন

5. Success হলে dashboard এ redirect হবে

### Error Handling:
- যদি Google login fail হয়, error message দেখাবে
- Login page এ redirect করবে

---

## 🔐 Security Features:

1. **Email Verification**: Google users automatically verified
2. **Password**: Google users এর password NULL থাকে
3. **Unique Email**: Email unique constraint maintained
4. **Role**: Default 'user' role assign হয়
5. **Status**: Active status (1) by default

---

## 📝 Important Notes:

### Production এ Deploy করার সময়:

1. **Authorized Redirect URIs** update করুন:
   ```
   https://yourdomain.com/auth/google/callback
   ```

2. **.env** file এ production URL set করুন:
   ```env
   APP_URL=https://yourdomain.com
   ```

3. **OAuth Consent Screen** verify করান (optional but recommended)

### Multiple Domains Support:
Google Cloud Console এ multiple redirect URIs add করতে পারবেন:
```
http://localhost:8000/auth/google/callback
https://staging.yourdomain.com/auth/google/callback
https://yourdomain.com/auth/google/callback
```

---

## 🎨 Frontend UI:

### Login Page:
```
┌─────────────────────────────────┐
│   Login to Your Account!        │
├─────────────────────────────────┤
│       [🔍 Google]               │
│           Or                     │
│   [Email/Username Input]        │
│   [Password Input]              │
│   [Remember Me] [Forgot Pass]   │
│   [Login Account Button]        │
│   Don't have account? Register  │
└─────────────────────────────────┘
```

### Register Page:
```
┌─────────────────────────────────┐
│  Create an Account and          │
│  Start Learning!                │
├─────────────────────────────────┤
│       [🔍 Google]               │
│           Or                     │
│   [First Name Input]            │
│   [Last Name Input]             │
│   [Username Input]              │
│   [Email Input]                 │
│   [Password Input]              │
│   [Confirm Password Input]      │
│   [Register Account Button]     │
│   Already have account? Login   │
└─────────────────────────────────┘
```

---

## ✅ Checklist:

- [x] Laravel Socialite installed
- [x] Database migration created and run
- [x] Google OAuth Controller created
- [x] Routes configured
- [x] Frontend buttons updated
- [x] .env placeholders added
- [x] config/services.php updated
- [ ] **Google Cloud Console setup করতে হবে** ⚠️
- [ ] **Client ID এবং Secret .env তে add করতে হবে** ⚠️
- [ ] **Testing করতে হবে** ⚠️

---

## 🆘 Common Issues & Solutions:

### Issue 1: "Client ID not found"
**Solution**: `.env` file এ সঠিক Client ID দিয়েছেন কিনা check করুন এবং `php artisan config:clear` run করুন

### Issue 2: "Redirect URI mismatch"
**Solution**: Google Console এ যে redirect URI দিয়েছেন তা `.env` এর সাথে match করছে কিনা verify করুন

### Issue 3: "This app isn't verified"
**Solution**: Development এ "Advanced" > "Go to [app name] (unsafe)" click করুন। Production এ OAuth consent screen verify করান।

---

## 📞 Support:

যদি কোনো সমস্যা হয়, এই files check করুন:
1. `app/Http/Controllers/Auth/GoogleController.php`
2. `routes/web.php`
3. `.env`
4. `config/services.php`
5. Database migration: `2026_01_19_082526_add_google_id_to_users_table.php`

---

**Created**: 2026-01-19
**Status**: ✅ Implementation Complete | ⚠️ Needs Google Cloud Setup
