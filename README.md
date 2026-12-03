# Willowwest

Willowwest's Business Hub is the local business record: a customer, a job, a price, and the person who did the work.

![Dashboard of Willowwest](docs/screenshots/dashboard.svg)

Business Hub is the local business desk Willowwest runs in Johannesburg, South Africa. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ZAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowwest
- Admin at `/admin` with a dashboard that counts every book in ZAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0999`
- Three roles: owner, lead, and floor
- Sample rows that name Willowwest and are not the rows of another app
- Chat on the public site
- South Africa profile: ZAR, VAT 15%, timezone Africa/Johannesburg, locale en_ZA, address 1099 Rivonia Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowwest uses Business Hub to keep the day's work in Johannesburg: the main record, the people who pay, the money in ZAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0999`

This copy is seeded for South Africa (ZAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowwest only.

## Books

### Business Hub

Table `b0999_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Hub record 1 · Amara Adebayo Willowwest · Willowwest · 4621.00
- Business Hub record 2 · Chika Abebe Willowwest · Willowwest · 4645.00
- Business Hub record 3 · Kwame Adebayo Willowwest · Willowwest · 4669.00
- Business Hub record 4 · Amina Abebe Willowwest · Willowwest · 4693.00

### Accounts · Business Hub

Table `b0999_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Priority** (`priority_band`, select)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Hub party 1 · Jelani Adebayo Willowwest · Willowwest · 4632.00
- Business Hub party 2 · Zuri Abebe Willowwest · Willowwest · 4656.00
- Business Hub party 3 · Kofi Adebayo Willowwest · Willowwest · 4680.00
- Business Hub party 4 · Ayo Abebe Willowwest · Willowwest · 4704.00

### Money · Willowwest

Table `b0999_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Business Hub cash 1 · Imani Adebayo Willowwest · Willowwest · 4643.00
- Business Hub cash 2 · Thabo Abebe Willowwest · Willowwest · 4667.00
- Business Hub cash 3 · Nia Adebayo Willowwest · Willowwest · 4691.00
- Business Hub cash 4 · Sefu Abebe Willowwest · Willowwest · 4715.00

### Crew · Johannesburg

Table `b0999_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Business Hub crew 1 · Amara Adebayo Willowwest · Willowwest · 4654.00
- Business Hub crew 2 · Chika Abebe Willowwest · Willowwest · 4678.00
- Business Hub crew 3 · Kwame Adebayo Willowwest · Willowwest · 4702.00
- Business Hub crew 4 · Amina Abebe Willowwest · Willowwest · 4726.00

### Suppliers · Business Hub

Table `b0999_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Business Hub supply 1 · Jelani Adebayo Willowwest · Willowwest · 4665.00
- Business Hub supply 2 · Zuri Abebe Willowwest · Willowwest · 4689.00
- Business Hub supply 3 · Kofi Adebayo Willowwest · Willowwest · 4713.00
- Business Hub supply 4 · Ayo Abebe Willowwest · Willowwest · 4737.00

### Diary · Willowwest

Table `b0999_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Business Hub diary 1 · Imani Adebayo Willowwest · Willowwest · 4676.00
- Business Hub diary 2 · Thabo Abebe Willowwest · Willowwest · 4700.00
- Business Hub diary 3 · Nia Adebayo Willowwest · Willowwest · 4724.00
- Business Hub diary 4 · Sefu Abebe Willowwest · Willowwest · 4748.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowwest Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Willowwest | manager@business-hub.test | password | Money, crew, and suppliers |
| Chika Abebe Willowwest | staff@business-hub.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Hub**. The first sample already there is “Business Hub record 1 · Amara Adebayo Willowwest · Willowwest”.
3. The lead checks **Money · Willowwest** and marks what was paid.
4. Crew changes go on **Crew · Johannesburg**. Supplier changes go on **Suppliers · Business Hub**.
5. The day closes with a line on **Diary · Willowwest**.
6. Settings is where the owner changes the logo, the South Africa tax, or the ZAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowwest uses it for the desk assistant: draft a reply, summarize **Diary · Willowwest**, or turn a local business note into a customer message in the language of South Africa.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Willowwest uses it when a ZAR document has to print in the script Johannesburg actually uses. An invoice prefix `WILL-0999`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Hub stay readable in the local script. A post, a knowledge article, or a record title from **Business Hub** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowwest in Johannesburg
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in ZAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for South Africa and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

