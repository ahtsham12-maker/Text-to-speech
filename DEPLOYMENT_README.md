# Text-to-Speech Platform - Deployment & User Guide

## 🎯 Overview

This is a **multi-tenant text-to-speech platform** where users can:
- Register their own accounts
- Configure their own Google Cloud TTS API keys
- Generate speech in 20+ languages
- Download high-quality MP3 audio files

## 🏗️ Architecture

### User Flow
```
1. User registers account
2. User gets Google Cloud TTS API key
3. User configures API key in app
4. User generates speech using their own quota
```

### Key Features
- ✅ **User authentication** (Laravel Breeze)
- ✅ **Encrypted API key storage** per user
- ✅ **Multi-language support** (20+ languages)
- ✅ **Real-time audio generation**
- ✅ **Download functionality**
- ✅ **Beautiful UI** with Tailwind CSS
- ✅ **Dark mode** support
- ✅ **Onboarding flow** with instructions

## 📦 Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/PostgreSQL
- Google Cloud Account

### Setup Steps

1. **Clone & Install Dependencies**
```bash
cd C:\xampp\htdocs\text-to-speech-v2
composer install
npm install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

Configure your `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=text_to_speech
DB_USERNAME=root
DB_PASSWORD=

GOOGLE_CLOUD_API_KEY=your_fallback_key_here (optional)
```

3. **Database Setup**
```bash
php artisan migrate
```

4. **Storage Link**
```bash
php artisan storage:link
```

5. **Build Assets**
```bash
npm run build
# Or for development:
npm run dev
```

6. **Start Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 👥 User Onboarding Process

### Step 1: Registration
- User creates account at `/register`
- Email verification (optional)
- Redirected to dashboard

### Step 2: Dashboard Onboarding
If user has NO API key configured:
- Dashboard shows **3-step onboarding guide**
- Clear call-to-action to configure API
- Links to API Settings page

### Step 3: API Configuration
User navigates to `/api-settings`:
- **Left panel:** Detailed step-by-step instructions
  - Create Google Cloud project
  - Enable TTS API
  - Set up billing
  - Create API key
- **Right panel:** API key input form
  - Password field (can toggle visibility)
  - Save button
  - Test button (validates key)
  - Delete button (if configured)

### Step 4: Generate Speech
After API key is configured:
- Access `/text-to-speech`
- Enter text
- Select languages (using Select2)
- Choose voice type and speed
- Generate audio
- Play or download results

## 🗄️ Database Structure

### Tables

#### `users`
- Standard Laravel user table
- Created by Breeze migration

#### `user_api_settings`
- `id` - Primary key
- `user_id` - Foreign key to users
- `provider` - TTS provider (default: google_cloud_tts)
- `api_key` - Encrypted API key (TEXT)
- `credentials_json` - For future: service account JSON
- `is_active` - Boolean flag
- `last_used_at` - Timestamp of last usage
- `created_at`, `updated_at`

**Unique constraint:** `(user_id, provider)`

## 🔐 Security Features

### API Key Encryption
```php
// Automatic encryption on save
$apiSetting->api_key = 'AIza...';  // Encrypted automatically

// Decryption when needed
$decrypted = $apiSetting->getDecryptedApiKey();
```

### Protected Routes
All TTS features require authentication:
```php
Route::middleware(['auth'])->group(function () {
    // API Settings & TTS routes
});
```

### API Key Isolation
- Each user's API key is separate
- No cross-user access
- Encrypted in database
- Hidden from JSON responses

## 📁 File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ApiSettingsController.php    # API key management
│   │   ├── TextToSpeechController.php   # TTS generation
│   │   └── ProfileController.php        # User profile (Breeze)
│   └── Middleware/
│       └── CheckApiKeyConfigured.php    # Checks if user has API key
├── Models/
│   ├── User.php                         # User model with apiSetting relationship
│   └── UserApiSetting.php               # API settings model
└── Services/
    └── GeminiTTSService.php             # Google Cloud TTS integration

resources/
└── views/
    ├── layouts/
    │   ├── app.blade.php                # Breeze layout
    │   ├── navigation.blade.php         # Nav with TTS links
    │   └── guest.blade.php              # Guest layout
    ├── api-settings/
    │   └── index.blade.php              # API configuration page
    ├── text-to-speech.blade.php         # TTS generator page
    ├── dashboard.blade.php              # Dashboard with onboarding
    └── welcome.blade.php                # Landing page

routes/
└── web.php                              # All routes
```

## 🚀 Features Breakdown

### 1. User Registration & Authentication
- Laravel Breeze (Blade stack)
- Email/Password authentication
- Profile management
- Password reset

### 2. API Settings Page (`/api-settings`)
**Left Panel - Instructions:**
- Step-by-step Google Cloud setup guide
- Direct links to Google Cloud Console
- Pricing information
- Security notes

**Right Panel - Configuration:**
- API key input (password field)
- Toggle visibility button
- Save API key button
- Test API key button (validates connectivity)
- Remove API key button
- Status indicator (configured/not configured)
- Last used timestamp

### 3. Text-to-Speech Generator (`/text-to-speech`)
**Form:**
- Textarea for text input (5000 char limit)
- Character counter
- Clear button
- Language multi-select (Select2)
  - Searchable
  - 20+ languages
  - Clean pill design
- Voice type selector (male/female)
- Speed control (0.5x - 2.0x)
- Generate button with loading state

**Results:**
- Beautiful results cards
- One card per language
- Audio player (HTML5)
- Download button
- Success/Error status badges
- Text preview

### 4. Dashboard (`/dashboard`)
**For users WITHOUT API key:**
- 3-step onboarding guide
- Quick action buttons
- Prominent call-to-action

**For users WITH API key:**
- Stats cards (API status, languages, last used)
- Quick action buttons
- Ready to use

## 🔌 API Integration

### Google Cloud Text-to-Speech
```php
// Service: app/Services/GeminiTTSService.php

// Generate speech
$result = $service->generateSpeech(
    $text,           // Text to convert
    $languageCode,   // e.g., 'en-US'
    $voiceType,      // 'male' or 'female'
    $speed,          // 0.5 to 2.0
    $apiKey          // User's API key
);

// Multi-language
$results = $service->generateMultipleLanguages(
    $text,
    ['en-US', 'es-ES', 'fr-FR'],
    'female',
    1.0,
    $apiKey
);
```

### Request/Response Flow
```
1. User submits form (AJAX)
2. Controller gets user's encrypted API key
3. Service decrypts and uses API key
4. Google Cloud TTS generates audio
5. Audio saved to storage/app/public/audio/
6. URL returned to frontend
7. Audio players created dynamically
8. User can play or download
```

## 💾 Storage

### Audio Files
Location: `storage/app/public/audio/`
Public URL: `/storage/audio/`

Naming: `tts_{languageCode}_{timestamp}_{uniqueid}.mp3`

Example: `tts_en-US_1697648928_6532ab5f123.mp3`

### Cleanup Strategy
Audio files can be:
- Deleted immediately after download
- Kept for X days (future feature)
- Associated with user accounts (future feature)

## 🔒 Security Best Practices

### For Admin/Developer
1. ✅ Never commit `.env` file
2. ✅ API keys are encrypted in database
3. ✅ Use `APP_KEY` for encryption (Laravel)
4. ✅ Protected routes with auth middleware
5. ✅ CSRF protection enabled
6. ✅ SQL injection protection (Eloquent)

### For Users
1. ✅ API keys encrypted before storage
2. ✅ Keys never exposed in responses
3. ✅ Each user's quota is separate
4. ✅ No cross-user access
5. ✅ Option to delete API key anytime

## 🎨 UI/UX Features

### Tailwind CSS v4
- Modern, responsive design
- Dark mode support
- Smooth animations
- Professional color scheme

### Select2 Integration
- Searchable language dropdown
- Multi-select with tags
- Clean, compact design
- Keyboard friendly

### AJAX Interactions
- No page reloads
- Loading states
- Toast notifications
- Error handling

## 📊 User Dashboard Features

### Onboarding (No API Key)
- Welcome message
- 3-step setup guide
- Clear next actions
- Free tier information

### Active Dashboard (API Key Configured)
- API status card
- Supported languages count
- Last used timestamp
- Quick action buttons

## 🧪 Testing the System

### Test as New User:
```bash
# 1. Start servers
npm run dev
php artisan serve

# 2. Visit http://localhost:8000

# 3. Register new account
Click "Register" → Fill form → Submit

# 4. See onboarding
Dashboard shows 3-step guide

# 5. Configure API
Click "Configure API Key Now"
Follow instructions
Paste API key → Test → Save

# 6. Generate Speech
Navigate to "Text to Speech"
Enter text → Select languages → Generate!
```

## 🔄 Migration from Old System

If you had the old system with hardcoded API key:

### Option 1: Keep Global Key as Fallback
```php
// config/services.php
'google_cloud' => [
    'api_key' => env('GOOGLE_CLOUD_API_KEY', 'your_key'),
],

// Service falls back to config if user has no key
$useApiKey = $apiKey ?? config('services.google_cloud.api_key');
```

### Option 2: Force User Configuration
Remove fallback and require all users to configure their own keys.

## 📈 Scaling Considerations

### Database
- Index on `user_id` in `user_api_settings`
- Consider soft deletes for audit trail
- Add usage tracking table (future)

### Storage
- Implement cleanup job for old audio files
- Consider cloud storage (S3, GCS) for audio
- Implement file size limits

### Rate Limiting
- Add rate limiting per user
- Track API usage per user
- Implement quota warnings

## 🎁 Future Enhancements

### Short Term
- [ ] Usage statistics per user
- [ ] Audio file history
- [ ] Batch processing
- [ ] SSML support

### Long Term
- [ ] Multiple TTS providers (Amazon Polly, Azure, etc.)
- [ ] Custom voice training
- [ ] Audio editing tools
- [ ] Team/organization support
- [ ] API access for developers

## 📝 Environment Variables

```env
# Database
DB_CONNECTION=mysql
DB_DATABASE=text_to_speech

# App
APP_NAME="TTS Platform"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Optional: Global fallback API key
GOOGLE_CLOUD_API_KEY=AIza...

# Mail (for password resets)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
```

## 🚀 Production Deployment

### Before Going Live:

1. **Security**
   - [ ] Set `APP_ENV=production`
   - [ ] Set `APP_DEBUG=false`
   - [ ] Generate new `APP_KEY`
   - [ ] Use HTTPS only
   - [ ] Set up proper CORS

2. **Performance**
   - [ ] Run `php artisan config:cache`
   - [ ] Run `php artisan route:cache`
   - [ ] Run `php artisan view:cache`
   - [ ] Run `npm run build`

3. **Database**
   - [ ] Use production database
   - [ ] Set up backups
   - [ ] Enable query logging (errors only)

4. **Storage**
   - [ ] Set up cloud storage for audio
   - [ ] Implement cleanup jobs
   - [ ] Monitor disk usage

5. **Monitoring**
   - [ ] Set up error tracking (Sentry, Bugsnag)
   - [ ] Monitor API usage
   - [ ] Set up uptime monitoring

## 📞 Support & Documentation

### For Users
- `USER_GUIDE.md` - Complete user documentation
- In-app instructions on API Settings page
- Dashboard onboarding for new users

### For Developers
- `GOOGLE_CLOUD_TTS_SETUP.md` - Technical API documentation
- Code comments in services and controllers
- Laravel's standard documentation structure

## 🎓 Training New Users

### Recommended Onboarding:
1. **Welcome email** with setup instructions
2. **Dashboard onboarding** (already implemented)
3. **API Settings wizard** (already implemented)
4. **Test generation** with sample text
5. **Video tutorial** (create if needed)

### Common User Questions:

**Q: Is this free?**
A: Google provides 1M characters/month FREE. You only pay if you exceed that.

**Q: Why do I need my own API key?**
A: This ensures you control your own quota, billing, and usage limits.

**Q: Is my API key safe?**
A: Yes! It's encrypted in our database and never shared.

**Q: Can I change my API key?**
A: Yes, anytime in API Settings.

**Q: What happens to my audio files?**
A: They're generated on-demand and can be downloaded immediately.

## ✅ Deployment Checklist

- [x] Laravel Breeze installed
- [x] User authentication working
- [x] Database migrations run
- [x] API settings page created
- [x] TTS service updated for per-user keys
- [x] Navigation updated
- [x] Dashboard with onboarding
- [x] Welcome page updated
- [ ] Email verification (optional)
- [ ] Production environment setup
- [ ] SSL certificate
- [ ] Domain configuration
- [ ] Backup strategy

## 🎉 You're Ready!

Your multi-tenant text-to-speech platform is complete and ready for users!

Users can now:
1. ✅ Register accounts
2. ✅ Configure their own Google Cloud TTS API keys
3. ✅ Generate speech in 20+ languages
4. ✅ Download high-quality audio files
5. ✅ Manage their settings

---

**Built with Laravel 12, Tailwind CSS 4, and Google Cloud TTS API**

