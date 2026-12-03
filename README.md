# Pioneeryard

Penang is where Pioneeryard put Quote Construction. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Pioneeryard](docs/screenshots/dashboard.svg)

Quote Construction is the construction desk Pioneeryard runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneeryard
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0270`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneeryard and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 370 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneeryard uses Quote Construction to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0270`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneeryard only.

## Books

### Quote Construction

Table `b0270_record`.

- **Quote number** (`quote_no`, string)
- **Prospect** (`prospect_name`, string)
- **Valid until** (`valid_until`, date)
- **Owner** (`owner_name`, string)
- **Quantity** (`quantity_count`, int)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Quote Construction record 1 · Hana Pham Pioneeryard · Pioneeryard · 370.00
- Quote Construction record 2 · Kenji Tan Pioneeryard · Pioneeryard · 394.00
- Quote Construction record 3 · Mei Pham Pioneeryard · Pioneeryard · 418.00
- Quote Construction record 4 · Sora Tan Pioneeryard · Pioneeryard · 442.00

### Accounts · Quote Construction

Table `b0270_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quote Construction party 1 · Minh Pham Pioneeryard · Pioneeryard · 381.00
- Quote Construction party 2 · Aya Tan Pioneeryard · Pioneeryard · 405.00
- Quote Construction party 3 · Wei Pham Pioneeryard · Pioneeryard · 429.00
- Quote Construction party 4 · Haruto Tan Pioneeryard · Pioneeryard · 453.00

### Money · Pioneeryard

Table `b0270_cash`.

- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Quote Construction cash 1 · Linh Pham Pioneeryard · Pioneeryard · 392.00
- Quote Construction cash 2 · Jiwoo Tan Pioneeryard · Pioneeryard · 416.00
- Quote Construction cash 3 · An Pham Pioneeryard · Pioneeryard · 440.00
- Quote Construction cash 4 · Riku Tan Pioneeryard · Pioneeryard · 464.00

### Crew · Penang

Table `b0270_crew`.

- **Role title** (`role_title`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Quote Construction crew 1 · Hana Pham Pioneeryard · Pioneeryard · 403.00
- Quote Construction crew 2 · Kenji Tan Pioneeryard · Pioneeryard · 427.00
- Quote Construction crew 3 · Mei Pham Pioneeryard · Pioneeryard · 451.00
- Quote Construction crew 4 · Sora Tan Pioneeryard · Pioneeryard · 475.00

### Suppliers · Quote Construction

Table `b0270_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Quote Construction supply 1 · Minh Pham Pioneeryard · Pioneeryard · 414.00
- Quote Construction supply 2 · Aya Tan Pioneeryard · Pioneeryard · 438.00
- Quote Construction supply 3 · Wei Pham Pioneeryard · Pioneeryard · 462.00
- Quote Construction supply 4 · Haruto Tan Pioneeryard · Pioneeryard · 486.00

### Diary · Pioneeryard

Table `b0270_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Quote Construction diary 1 · Linh Pham Pioneeryard · Pioneeryard · 425.00
- Quote Construction diary 2 · Jiwoo Tan Pioneeryard · Pioneeryard · 449.00
- Quote Construction diary 3 · An Pham Pioneeryard · Pioneeryard · 473.00
- Quote Construction diary 4 · Riku Tan Pioneeryard · Pioneeryard · 497.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneeryard Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Pioneeryard | manager@quote-construction.test | password | Money, crew, and suppliers |
| Kenji Tan Pioneeryard | staff@quote-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Quote Construction**. The first sample already there is “Quote Construction record 1 · Hana Pham Pioneeryard · Pioneeryard”.
3. The lead checks **Money · Pioneeryard** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Quote Construction**.
5. The day closes with a line on **Diary · Pioneeryard**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneeryard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneeryard uses it for the desk assistant: draft a reply, summarize **Diary · Pioneeryard**, or turn a construction note into a customer message in the language of Malaysia.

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

Pioneeryard uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `PION-0270`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Quote Construction stay readable in the local script. A post, a knowledge article, or a record title from **Quote Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneeryard in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

