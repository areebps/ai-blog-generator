# 🤖 AI Blog Generator

A full-stack web application built with **Laravel 13** that generates complete blog posts using multiple AI providers. Users can select their preferred AI model, choose a writing tone, and generate professional blog content instantly — all saved to a database for future reference.

---

## ✨ Features

- 🧠 **Multi-AI Support** — Generate content using Google Gemini, Groq, or Mistral
- 🎨 **Tone Selection** — Choose between Professional, Casual, or Creative writing styles
- 💾 **Auto Save** — Every generated post is automatically saved to the database
- 📚 **Saved Posts** — View, read, and manage all previously generated posts
- ⚠️ **Smart Error Handling** — Friendly error messages with helpful tips per AI provider
- 🔁 **Form Persistence** — Input stays filled on error so you can retry with a different AI
- 🗑️ **Delete Posts** — Remove any saved post with one click
- 🌙 **Dark UI** — Clean dark theme built with Tailwind CSS

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 (PHP 8.4) |
| Frontend | Blade + Tailwind CSS + Vite |
| Database | MySQL |
| AI Providers | Google Gemini, Groq (Llama 3.3), Mistral |

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.3+
- Composer
- Node.js 22+
- MySQL

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/areebps/ai-blog-generator.git
cd ai-blog-generator
```

**2. Install dependencies**
```bash
composer install
npm install
```

**3. Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure your `.env` file**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_blog_generator
DB_USERNAME=root
DB_PASSWORD=your_password

GEMINI_API_KEY=your_gemini_api_key
GROQ_API_KEY=your_groq_api_key
MISTRAL_API_KEY=your_mistral_api_key
```

**5. Run migrations**
```bash
php artisan migrate
```

**6. Start the development server**
```bash
npm run dev
php artisan serve
```

**7. Visit the app**
```
http://localhost:8000
```

---

## 🔑 Getting Free API Keys

All three AI providers offer free tiers — no credit card required:

| Provider | Get API Key | Free Tier |
|---|---|---|
| Google Gemini | https://aistudio.google.com/app/apikey | 15 requests/min |
| Groq | https://console.groq.com/keys | Generous free tier |
| Mistral | https://console.mistral.ai/api-keys | 2 requests/min |

> **Note for Pakistani users:** Google Gemini's free tier may have regional restrictions. Groq and Mistral work without any issues.

---

## 📸 Screenshots

### Generate Page
> Clean dark UI with AI provider selector and tone options

### Saved Posts
> All generated posts with provider and tone badges

---

## 📁 Project Structure

```
app/
├── Http/
│   └── Controllers/
│       └── BlogPostController.php   # Main controller with AI API calls
├── Models/
│   └── BlogPost.php                 # Blog post model
resources/
├── views/
│   ├── layouts/
│   │   └── master.blade.php         # Main layout
│   ├── blog/
│   │   ├── home.blade.php           # Generate page
│   │   ├── saved.blade.php          # Saved posts page
│   │   └── show.blade.php           # Single post page
routes/
└── web.php                          # Application routes
```

---

## 🧠 How It Works

1. User enters a blog topic and selects an AI provider and tone
2. Laravel sends the prompt to the selected AI API
3. The AI returns a full blog post (500+ words)
4. The post is saved to the MySQL database
5. User can view, read, or delete saved posts anytime

---

## 🌱 Future Improvements

- [ ] Copy to clipboard button
- [ ] Loading spinner during generation
- [ ] Word count display
- [ ] Search and filter saved posts
- [ ] Export posts as PDF or Markdown
- [ ] User authentication

---

## 👨‍💻 Author

**Muhammad Areeb Malik**
- GitHub: [@areebps](https://github.com/areebps)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
