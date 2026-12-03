# Velvetdock

Accra is where Velvetdock put Wholesale Marketing. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Velvetdock](docs/screenshots/dashboard.svg)

Wholesale Marketing is the wholesale desk Velvetdock runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetdock
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0814`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetdock and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 914 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetdock uses Wholesale Marketing to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0814`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetdock only.

## Books

### Wholesale Marketing

Table `b0814_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Channel** (`channel_name`, string)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Wholesale Marketing record 1 · Amara Abebe Velvetdock · Velvetdock · 1106.00
- Wholesale Marketing record 2 · Chika Adebayo Velvetdock · Velvetdock · 1130.00
- Wholesale Marketing record 3 · Kwame Abebe Velvetdock · Velvetdock · 1154.00
- Wholesale Marketing record 4 · Amina Adebayo Velvetdock · Velvetdock · 1178.00

### Accounts · Wholesale Marketing

Table `b0814_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Wholesale Marketing party 1 · Jelani Abebe Velvetdock · Velvetdock · 1117.00
- Wholesale Marketing party 2 · Zuri Adebayo Velvetdock · Velvetdock · 1141.00
- Wholesale Marketing party 3 · Kofi Abebe Velvetdock · Velvetdock · 1165.00
- Wholesale Marketing party 4 · Ayo Adebayo Velvetdock · Velvetdock · 1189.00

### Money · Velvetdock

Table `b0814_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Wholesale Marketing cash 1 · Imani Abebe Velvetdock · Velvetdock · 1128.00
- Wholesale Marketing cash 2 · Thabo Adebayo Velvetdock · Velvetdock · 1152.00
- Wholesale Marketing cash 3 · Nia Abebe Velvetdock · Velvetdock · 1176.00
- Wholesale Marketing cash 4 · Sefu Adebayo Velvetdock · Velvetdock · 1200.00

### Crew · Accra

Table `b0814_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale Marketing crew 1 · Amara Abebe Velvetdock · Velvetdock · 1139.00
- Wholesale Marketing crew 2 · Chika Adebayo Velvetdock · Velvetdock · 1163.00
- Wholesale Marketing crew 3 · Kwame Abebe Velvetdock · Velvetdock · 1187.00
- Wholesale Marketing crew 4 · Amina Adebayo Velvetdock · Velvetdock · 1211.00

### Suppliers · Wholesale Marketing

Table `b0814_supply`.

- **Ships from** (`warehouse_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Wholesale Marketing supply 1 · Jelani Abebe Velvetdock · Velvetdock · 1150.00
- Wholesale Marketing supply 2 · Zuri Adebayo Velvetdock · Velvetdock · 1174.00
- Wholesale Marketing supply 3 · Kofi Abebe Velvetdock · Velvetdock · 1198.00
- Wholesale Marketing supply 4 · Ayo Adebayo Velvetdock · Velvetdock · 1222.00

### Diary · Velvetdock

Table `b0814_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Wholesale Marketing diary 1 · Imani Abebe Velvetdock · Velvetdock · 1161.00
- Wholesale Marketing diary 2 · Thabo Adebayo Velvetdock · Velvetdock · 1185.00
- Wholesale Marketing diary 3 · Nia Abebe Velvetdock · Velvetdock · 1209.00
- Wholesale Marketing diary 4 · Sefu Adebayo Velvetdock · Velvetdock · 1233.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetdock Owner | admin@example.com | password | Every book, settings, and users |
| Amara Abebe Velvetdock | manager@wholesale-marketing.test | password | Money, crew, and suppliers |
| Chika Adebayo Velvetdock | staff@wholesale-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Marketing**. The first sample already there is “Wholesale Marketing record 1 · Amara Abebe Velvetdock · Velvetdock”.
3. The lead checks **Money · Velvetdock** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Wholesale Marketing**.
5. The day closes with a line on **Diary · Velvetdock**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetdock uses it for the desk assistant: draft a reply, summarize **Diary · Velvetdock**, or turn a wholesale note into a customer message in the language of Ghana.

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

Velvetdock uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `VELV-0814`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetdock in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

