# Nimbushouse

Austin is where Nimbushouse put Manufacturing Backup. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Nimbushouse](docs/screenshots/dashboard.svg)

Manufacturing Backup is the manufacturing desk Nimbushouse runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbushouse
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0190`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbushouse and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 290 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbushouse uses Manufacturing Backup to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0190`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbushouse only.

## Books

### Manufacturing Backup

Table `b0190_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manufacturing Backup record 1 · Mateo Cunha Nimbushouse · Nimbushouse · 3650.00
- Manufacturing Backup record 2 · Sofia Duarte Nimbushouse · Nimbushouse · 3674.00
- Manufacturing Backup record 3 · Camila Cunha Nimbushouse · Nimbushouse · 3698.00
- Manufacturing Backup record 4 · Andre Duarte Nimbushouse · Nimbushouse · 3722.00

### Accounts · Manufacturing Backup

Table `b0190_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Manufacturing Backup party 1 · Lucia Cunha Nimbushouse · Nimbushouse · 3661.00
- Manufacturing Backup party 2 · Diego Duarte Nimbushouse · Nimbushouse · 3685.00
- Manufacturing Backup party 3 · Valentina Cunha Nimbushouse · Nimbushouse · 3709.00
- Manufacturing Backup party 4 · Noah Duarte Nimbushouse · Nimbushouse · 3733.00

### Money · Nimbushouse

Table `b0190_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Manufacturing Backup cash 1 · Isabella Cunha Nimbushouse · Nimbushouse · 3672.00
- Manufacturing Backup cash 2 · Leo Duarte Nimbushouse · Nimbushouse · 3696.00
- Manufacturing Backup cash 3 · Maya Cunha Nimbushouse · Nimbushouse · 3720.00
- Manufacturing Backup cash 4 · Owen Duarte Nimbushouse · Nimbushouse · 3744.00

### Crew · Austin

Table `b0190_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manufacturing Backup crew 1 · Mateo Cunha Nimbushouse · Nimbushouse · 3683.00
- Manufacturing Backup crew 2 · Sofia Duarte Nimbushouse · Nimbushouse · 3707.00
- Manufacturing Backup crew 3 · Camila Cunha Nimbushouse · Nimbushouse · 3731.00
- Manufacturing Backup crew 4 · Andre Duarte Nimbushouse · Nimbushouse · 3755.00

### Suppliers · Manufacturing Backup

Table `b0190_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Manufacturing Backup supply 1 · Lucia Cunha Nimbushouse · Nimbushouse · 3694.00
- Manufacturing Backup supply 2 · Diego Duarte Nimbushouse · Nimbushouse · 3718.00
- Manufacturing Backup supply 3 · Valentina Cunha Nimbushouse · Nimbushouse · 3742.00
- Manufacturing Backup supply 4 · Noah Duarte Nimbushouse · Nimbushouse · 3766.00

### Diary · Nimbushouse

Table `b0190_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Backup diary 1 · Isabella Cunha Nimbushouse · Nimbushouse · 3705.00
- Manufacturing Backup diary 2 · Leo Duarte Nimbushouse · Nimbushouse · 3729.00
- Manufacturing Backup diary 3 · Maya Cunha Nimbushouse · Nimbushouse · 3753.00
- Manufacturing Backup diary 4 · Owen Duarte Nimbushouse · Nimbushouse · 3777.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbushouse Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Nimbushouse | manager@manufacturing-backup.test | password | Money, crew, and suppliers |
| Sofia Duarte Nimbushouse | staff@manufacturing-backup.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Backup**. The first sample already there is “Manufacturing Backup record 1 · Mateo Cunha Nimbushouse · Nimbushouse”.
3. The lead checks **Money · Nimbushouse** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Manufacturing Backup**.
5. The day closes with a line on **Diary · Nimbushouse**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbushouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbushouse uses it for the desk assistant: draft a reply, summarize **Diary · Nimbushouse**, or turn a manufacturing note into a customer message in the language of United States.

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

Nimbushouse uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `NIMB-0190`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Backup stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Backup** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbushouse in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

