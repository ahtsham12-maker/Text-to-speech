# Text-to-Speech App - User Guide

## 🎯 Overview

Welcome to your **Text-to-Speech Application**! This app allows users to convert text into natural-sounding speech in 20+ languages using their own Google Cloud Text-to-Speech API credentials.

## 🚀 Quick Start Guide

### For New Users

#### Step 1: Register an Account
1. Visit the homepage
2. Click **"Register"**
3. Create your account with email and password
4. Verify your email (if required)

#### Step 2: Set Up Google Cloud TTS API

**Why do I need this?**
- Each user uses their own Google Cloud API key
- Your API key is encrypted and stored securely
- You control your own usage and billing
- Free tier: 1 million characters/month!

**How to get your API key:**

1. **Create Google Cloud Account**
   - Visit: https://console.cloud.google.com/
   - Sign in with your Google account
   - Create a new project (e.g., "My TTS App")

2. **Enable Text-to-Speech API**
   - Go to: APIs & Services → Library
   - Search for "Cloud Text-to-Speech API"
   - Click **ENABLE**
   - Wait 2-3 minutes for activation

3. **Set Up Billing** (Required but FREE tier available)
   - Go to: Billing section
   - Link a credit card (won't be charged unless you exceed 1M characters/month)
   - Free tier: 1,000,000 characters per month

4. **Create API Key**
   - Go to: APIs & Services → Credentials
   - Click **+ CREATE CREDENTIALS**
   - Select **API Key**
   - Copy the generated key (starts with `AIza...`)

5. **Secure Your API Key** (Recommended)
   - Click **Restrict Key**
   - Under **API restrictions**, select **Restrict key**
   - Choose **Cloud Text-to-Speech API**
   - Click **Save**

#### Step 3: Configure API Key in App

1. Log into your account
2. Go to **API Settings** (in navigation menu)
3. Paste your API key
4. Click **Test** to verify it works
5. Click **Save API Key**

#### Step 4: Generate Speech!

1. Go to **Text to Speech** page
2. Enter your text (up to 5,000 characters)
3. Select one or more languages
4. Choose voice type (male/female) and speed
5. Click **Generate Speech**
6. Listen to or download the generated audio files!

## 🎨 Features

### Multi-Language Support
- 🇺🇸 English (US & UK)
- 🇪🇸 Spanish (Spain & Mexico)
- 🇫🇷 French
- 🇩🇪 German
- 🇮🇹 Italian
- 🇧🇷 Portuguese (Brazil & Portugal)
- 🇷🇺 Russian
- 🇯🇵 Japanese
- 🇰🇷 Korean
- 🇨🇳 Chinese (Simplified & Traditional)
- 🇸🇦 Arabic
- 🇮🇳 Hindi
- 🇳🇱 Dutch
- 🇵🇱 Polish
- 🇹🇷 Turkish
- 🇸🇪 Swedish
- And more!

### Voice Options
- **Gender:** Male or Female voices
- **Speed:** 0.5x to 2.0x (slow to fast)
- **Quality:** High-quality Neural voices

### Generated Audio
- **Format:** MP3
- **Controls:** Play directly in browser
- **Download:** Save audio files to your device
- **Multiple:** Generate multiple languages at once

## 🔐 Security & Privacy

### Your Data is Safe
- ✅ **API keys are encrypted** using Laravel's encryption
- ✅ **Stored securely** in database
- ✅ **Never shared** with other users
- ✅ **User isolation** - each user's keys are separate

### What We Store
- Your encrypted API key
- Timestamp of last use
- Provider name (Google Cloud TTS)

### What We DON'T Store
- Your Google Cloud password
- Your credit card information
- Your generated audio files (deleted after download)

## 💰 Pricing & Limits

### Google Cloud Pricing
- **Free Tier:** 1 million characters/month
- **Standard Voices:** $4 per 1M characters (after free tier)
- **Neural Voices:** $16 per 1M characters (after free tier)

### Example Costs
- Average audiobook (50,000 words = ~300,000 chars): **FREE**
- 100 short messages per day (~10,000 chars/day): **FREE**
- You'll only pay if you exceed 1M characters/month

### Monitor Your Usage
- Check usage in Google Cloud Console
- View: Console → Billing → Reports
- Set up billing alerts to avoid surprises

## 🛠️ Troubleshooting

### "API Key Required" Error
- **Solution:** Configure your API key in API Settings

### "Service Disabled" Error
- **Solution:** Enable Cloud Text-to-Speech API in Google Cloud Console
- Link: https://console.cloud.google.com/marketplace/product/google/texttospeech.googleapis.com

### "Permission Denied" Error
- **Solution:** Make sure billing is enabled on your Google Cloud project

### "Invalid API Key" Error
- **Solution:** 
  - Verify you copied the entire key
  - Check if key restrictions are too strict
  - Try creating a new API key

### Audio Not Playing
- **Solution:** 
  - Check your browser supports HTML5 audio
  - Try downloading the file instead
  - Ensure audio didn't fail to generate (check status badge)

## 📱 How to Use

### Basic Usage
```
1. Log in → API Settings → Paste your key → Save
2. Text to Speech → Enter text → Select languages → Generate
3. Play audio or download MP3 files
```

### Tips for Best Results
- ✅ Use proper punctuation for natural pauses
- ✅ Write numbers as words for better pronunciation
- ✅ Keep sentences clear and simple
- ✅ Test different speeds to find what sounds best
- ✅ Use Neural voices for highest quality

## 🔄 Managing Your API Key

### Update API Key
1. Go to API Settings
2. Enter new API key
3. Click Save
4. Old key is replaced with new one

### Remove API Key
1. Go to API Settings
2. Click "Remove API Key"
3. Confirm deletion
4. You'll need to add a new key to use TTS again

### Test API Key
1. Go to API Settings
2. Click "Test" button
3. System generates a test audio
4. Shows success or error message

## 📞 Support

### Need Help?
- Check this guide first
- Review Google Cloud TTS documentation
- Check your API key configuration
- Verify billing is enabled

### Resources
- [Google Cloud Console](https://console.cloud.google.com/)
- [Cloud TTS Documentation](https://cloud.google.com/text-to-speech/docs)
- [API Pricing](https://cloud.google.com/text-to-speech/pricing)
- [Voice List](https://cloud.google.com/text-to-speech/docs/voices)

## 🎓 Pro Tips

1. **Use the free tier wisely** - 1M characters is a lot!
2. **Batch process** - Generate multiple languages at once
3. **Monitor usage** - Set up billing alerts in Google Cloud
4. **Restrict your API key** - Only allow Text-to-Speech API
5. **Keep key secure** - Never share your API key publicly

## 🔮 Future Features (Coming Soon)
- SSML support for advanced pronunciation
- Voice preview before generation
- Usage statistics dashboard
- Audio history
- Batch processing for large texts
- Custom voice training

---

## 🎉 Enjoy!

You now have a powerful text-to-speech platform at your fingertips. Convert text to natural-sounding speech in multiple languages with just a few clicks!

**Questions?** Check the documentation or review the setup instructions in API Settings.

Happy generating! 🎤✨

