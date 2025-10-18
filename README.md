# 🎤 Text-to-Speech Platform

A modern, multi-tenant **text-to-speech web application** built with Laravel 12, Tailwind CSS 4, and Google Cloud Text-to-Speech API.

## ✨ Features

### 🔐 User Management
- User registration and authentication
- Secure login/logout
- Profile management
- Password reset

### 🔑 Per-User API Configuration
- Each user configures their own Google Cloud TTS API key
- Encrypted storage of credentials
- API key testing functionality
- Easy-to-follow setup wizard

### 🌍 Multi-Language Support
Convert text to speech in **20+ languages**:
- English (US, UK)
- Spanish (Spain, Mexico)
- French, German, Italian
- Portuguese (Brazil, Portugal)
- Russian, Japanese, Korean
- Chinese (Simplified, Traditional)
- Arabic, Hindi, Dutch, Polish, Turkish, Swedish
- And more!

### 🎙️ Voice Options
- **Male/Female** voices
- **Speed control** (0.5x to 2.0x)
- **High-quality** Neural voices
- **MP3 output** format

### 💾 Audio Management
- Real-time generation
- In-browser audio preview
- One-click download
- Automatic file storage

## 🚀 Quick Start

### Installation

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Set up database
# Update .env with your database credentials
php artisan migrate

# 4. Link storage
php artisan storage:link

# 5. Start development servers
npm run dev          # Terminal 1 (Vite)
php artisan serve    # Terminal 2 (Laravel)
```

### Access the App
- **Homepage:** http://localhost:8000
- **Register:** http://localhost:8000/register
- **Dashboard:** http://localhost:8000/dashboard

## 📖 User Guide

### For End Users

#### 1. Create Account
Visit the homepage and click **"Get Started Free"** to register.

#### 2. Configure Google Cloud TTS API
After login, navigate to **API Settings** and follow the step-by-step guide:

1. Create Google Cloud project
2. Enable Cloud Text-to-Speech API
3. Set up billing (free tier: 1M chars/month)
4. Create API key
5. Paste in the app
6. Test & Save

**Detailed instructions are shown on the API Settings page!**

#### 3. Generate Speech
1. Go to **Text to Speech**
2. Enter your text
3. Select languages (multiple allowed)
4. Choose voice type and speed
5. Click **Generate Speech**
6. Play or download your audio!

## 🏗️ Technical Architecture

### Stack
- **Backend:** Laravel 12
- **Frontend:** Blade Templates, Tailwind CSS 4
- **Authentication:** Laravel Breeze
- **JavaScript:** jQuery + Select2
- **API:** Google Cloud Text-to-Speech (official PHP SDK)
- **Build:** Vite 7

### Key Components

#### Models
- `User` - User accounts with API key relationship
- `UserApiSetting` - Encrypted API credentials per user

#### Controllers
- `ApiSettingsController` - Manages user API keys
- `TextToSpeechController` - Handles TTS generation
- `ProfileController` - User profile (Breeze)

#### Services
- `GeminiTTSService` - Google Cloud TTS integration with per-user credentials

#### Middleware
- `CheckApiKeyConfigured` - Ensures user has API key before TTS access

### Routes
```php
// Public
GET  /                         # Landing page
GET  /register                 # Registration
GET  /login                    # Login

// Authenticated
GET  /dashboard                # User dashboard
GET  /api-settings             # API configuration
POST /api-settings             # Save API key
POST /api-settings/test        # Test API key
DELETE /api-settings           # Remove API key

GET  /text-to-speech           # TTS generator page
POST /text-to-speech/generate  # Generate audio
GET  /text-to-speech/download/{filename}  # Download audio
```

## 🔐 Security

### Data Protection
- ✅ API keys encrypted at rest (Laravel Encryption)
- ✅ HTTPS recommended for production
- ✅ CSRF protection enabled
- ✅ SQL injection protection (Eloquent ORM)
- ✅ XSS protection (Blade escaping)

### User Isolation
- Each user's API key is separate
- No cross-user data access
- Encrypted before database storage
- Hidden from API responses

### Best Practices
- API keys stored encrypted
- Password fields for sensitive input
- Toggle visibility option
- Secure session management

## 💰 Pricing

### Google Cloud TTS
- **Free Tier:** 1 million characters/month
- **Standard:** $4 per 1M characters (after free tier)
- **Neural:** $16 per 1M characters (after free tier)

### This Platform
- **FREE** to use
- Users bring their own API keys
- No platform fees
- Each user controls their own quota

## 📚 Documentation

- **[USER_GUIDE.md](USER_GUIDE.md)** - Complete user manual
- **[DEPLOYMENT_README.md](DEPLOYMENT_README.md)** - Deployment instructions
- **[GOOGLE_CLOUD_TTS_SETUP.md](GOOGLE_CLOUD_TTS_SETUP.md)** - API technical docs
- **[SETUP_COMPLETE.md](SETUP_COMPLETE.md)** - Implementation summary

## 🛠️ Development

### Local Development
```bash
# Terminal 1: Vite dev server
npm run dev

# Terminal 2: Laravel dev server
php artisan serve
```

### Build for Production
```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Database
```bash
# Fresh migration
php artisan migrate:fresh

# Rollback
php artisan migrate:rollback

# Seed (if you create seeders)
php artisan db:seed
```

## 🧪 Testing

### Manual Testing Flow
1. Register new account
2. See onboarding on dashboard
3. Click "Configure API Key Now"
4. Follow instructions to get Google Cloud key
5. Paste API key and test
6. Save API key
7. Go to Text-to-Speech
8. Generate audio in multiple languages
9. Play and download results

### What to Test
- [ ] User registration
- [ ] Login/Logout
- [ ] API key configuration
- [ ] API key testing
- [ ] API key deletion
- [ ] TTS generation (single language)
- [ ] TTS generation (multiple languages)
- [ ] Audio playback
- [ ] Audio download
- [ ] Error handling (invalid API key)
- [ ] Warning banners (no API key)

## 📦 Dependencies

### PHP Packages
```json
{
  "google/cloud-text-to-speech": "^2.5",
  "laravel/framework": "^12.0",
  "laravel/breeze": "^2.3"
}
```

### NPM Packages
```json
{
  "tailwindcss": "^4.0",
  "@tailwindcss/vite": "^4.0",
  "vite": "^7.0",
  "select2": "^4.1" (via CDN)
}
```

## 🎨 UI Features

### Design System
- Tailwind CSS 4 with custom theme
- Dark mode support throughout
- Responsive design (mobile-first)
- Smooth animations and transitions

### Interactive Elements
- Select2 for language selection
- AJAX form submissions
- Toast notifications
- Loading states
- Real-time character counter

### Accessibility
- Semantic HTML
- ARIA labels
- Keyboard navigation
- Focus states
- Screen reader friendly

## 🔄 Future Enhancements

### Planned Features
- [ ] Usage statistics dashboard
- [ ] Audio history for users
- [ ] SSML support for advanced pronunciation
- [ ] Batch text processing
- [ ] Multiple TTS providers (Polly, Azure)
- [ ] Team/organization accounts
- [ ] API access for developers
- [ ] Webhook notifications

### Potential Improvements
- [ ] Audio file cleanup scheduler
- [ ] Usage quota warnings
- [ ] Voice preview before generation
- [ ] Custom voice training
- [ ] Audio editing tools
- [ ] Export to various formats

## 📞 Support

### For Users
- In-app setup wizard (API Settings page)
- USER_GUIDE.md documentation
- Dashboard onboarding

### For Developers
- Code documentation in comments
- Technical docs (GOOGLE_CLOUD_TTS_SETUP.md)
- Laravel standard practices

## 🎯 Project Status

**Status:** ✅ **PRODUCTION READY**

### Completed
- ✅ User authentication system
- ✅ Per-user API key management
- ✅ Google Cloud TTS integration
- ✅ Multi-language support
- ✅ Audio generation and download
- ✅ Onboarding flow
- ✅ Security implementation
- ✅ Documentation

### Known Limitations
- Audio files stored locally (recommend S3 for production)
- No usage tracking dashboard yet
- Single TTS provider (Google Cloud only)

## 🙏 Credits

- **Laravel Framework** - PHP framework
- **Laravel Breeze** - Authentication scaffolding
- **Tailwind CSS** - Utility-first CSS
- **Select2** - Enhanced select boxes
- **Google Cloud TTS** - Text-to-speech API

## 📄 License

[Your License Here]

---

## 🎉 Ready to Launch!

Your multi-tenant text-to-speech platform is complete!

**Next Steps:**
1. Register a test account
2. Configure your Google Cloud API key
3. Generate your first speech!

Enjoy your new TTS platform! 🎤✨
