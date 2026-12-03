# Boldloft

Salon Marketing at Boldloft is how a Riyadh salon opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Boldloft](docs/screenshots/dashboard.svg)

Salon Marketing is the salon and wellness desk Boldloft runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldloft
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0716`
- Three roles: owner, lead, and floor
- Sample rows that name Boldloft and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 816 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldloft uses Salon Marketing to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0716`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldloft only.

## Books

### Salon Marketing

Table `b0716_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Salon Marketing record 1 · Omar Qureshi Boldloft · Boldloft · 4044.00
- Salon Marketing record 2 · Layla Haddad Boldloft · Boldloft · 4068.00
- Salon Marketing record 3 · Hassan Qureshi Boldloft · Boldloft · 4092.00
- Salon Marketing record 4 · Yara Haddad Boldloft · Boldloft · 4116.00

### Accounts · Salon Marketing

Table `b0716_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Salon Marketing party 1 · Karim Qureshi Boldloft · Boldloft · 4055.00
- Salon Marketing party 2 · Hiba Haddad Boldloft · Boldloft · 4079.00
- Salon Marketing party 3 · Samir Qureshi Boldloft · Boldloft · 4103.00
- Salon Marketing party 4 · Dina Haddad Boldloft · Boldloft · 4127.00

### Money · Boldloft

Table `b0716_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Salon Marketing cash 1 · Rashid Qureshi Boldloft · Boldloft · 4066.00
- Salon Marketing cash 2 · Salma Haddad Boldloft · Boldloft · 4090.00
- Salon Marketing cash 3 · Farid Qureshi Boldloft · Boldloft · 4114.00
- Salon Marketing cash 4 · Amira Haddad Boldloft · Boldloft · 4138.00

### Crew · Riyadh

Table `b0716_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Salon Marketing crew 1 · Omar Qureshi Boldloft · Boldloft · 4077.00
- Salon Marketing crew 2 · Layla Haddad Boldloft · Boldloft · 4101.00
- Salon Marketing crew 3 · Hassan Qureshi Boldloft · Boldloft · 4125.00
- Salon Marketing crew 4 · Yara Haddad Boldloft · Boldloft · 4149.00

### Suppliers · Salon Marketing

Table `b0716_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Salon Marketing supply 1 · Karim Qureshi Boldloft · Boldloft · 4088.00
- Salon Marketing supply 2 · Hiba Haddad Boldloft · Boldloft · 4112.00
- Salon Marketing supply 3 · Samir Qureshi Boldloft · Boldloft · 4136.00
- Salon Marketing supply 4 · Dina Haddad Boldloft · Boldloft · 4160.00

### Diary · Boldloft

Table `b0716_diary`.

- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Salon Marketing diary 1 · Rashid Qureshi Boldloft · Boldloft · 4099.00
- Salon Marketing diary 2 · Salma Haddad Boldloft · Boldloft · 4123.00
- Salon Marketing diary 3 · Farid Qureshi Boldloft · Boldloft · 4147.00
- Salon Marketing diary 4 · Amira Haddad Boldloft · Boldloft · 4171.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldloft Owner | admin@example.com | password | Every book, settings, and users |
| Omar Qureshi Boldloft | manager@salon-marketing.test | password | Money, crew, and suppliers |
| Layla Haddad Boldloft | staff@salon-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Marketing**. The first sample already there is “Salon Marketing record 1 · Omar Qureshi Boldloft · Boldloft”.
3. The lead checks **Money · Boldloft** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Salon Marketing**.
5. The day closes with a line on **Diary · Boldloft**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldloft uses it for the desk assistant: draft a reply, summarize **Diary · Boldloft**, or turn a salon and wellness note into a customer message in the language of Saudi Arabia.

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

Boldloft uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `BOLD-0716`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Salon Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldloft in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

