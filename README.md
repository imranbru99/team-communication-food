# Umberdesk

Umberdesk keeps Team Communication Food on one screen so a restaurant team in Sao Paulo can see jobs, stock, and cash together.

![Dashboard of Umberdesk](docs/screenshots/dashboard.svg)

Team Communication Food is the restaurant desk Umberdesk runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umberdesk
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0147`
- Three roles: owner, lead, and floor
- Sample rows that name Umberdesk and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 247 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umberdesk uses Team Communication Food to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0147`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umberdesk only.

## Books

### Team Communication Food

Table `b0147_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Team Communication Food record 1 · Mateo Almeida Umberdesk · Umberdesk · 2833.00
- Team Communication Food record 2 · Sofia Costa Umberdesk · Umberdesk · 2857.00
- Team Communication Food record 3 · Camila Almeida Umberdesk · Umberdesk · 2881.00
- Team Communication Food record 4 · Andre Costa Umberdesk · Umberdesk · 2905.00

### Accounts · Team Communication Food

Table `b0147_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Team Communication Food party 1 · Lucia Almeida Umberdesk · Umberdesk · 2844.00
- Team Communication Food party 2 · Diego Costa Umberdesk · Umberdesk · 2868.00
- Team Communication Food party 3 · Valentina Almeida Umberdesk · Umberdesk · 2892.00
- Team Communication Food party 4 · Noah Costa Umberdesk · Umberdesk · 2916.00

### Money · Umberdesk

Table `b0147_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Team Communication Food cash 1 · Isabella Almeida Umberdesk · Umberdesk · 2855.00
- Team Communication Food cash 2 · Leo Costa Umberdesk · Umberdesk · 2879.00
- Team Communication Food cash 3 · Maya Almeida Umberdesk · Umberdesk · 2903.00
- Team Communication Food cash 4 · Owen Costa Umberdesk · Umberdesk · 2927.00

### Crew · Sao Paulo

Table `b0147_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Team Communication Food crew 1 · Mateo Almeida Umberdesk · Umberdesk · 2866.00
- Team Communication Food crew 2 · Sofia Costa Umberdesk · Umberdesk · 2890.00
- Team Communication Food crew 3 · Camila Almeida Umberdesk · Umberdesk · 2914.00
- Team Communication Food crew 4 · Andre Costa Umberdesk · Umberdesk · 2938.00

### Suppliers · Team Communication Food

Table `b0147_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Team Communication Food supply 1 · Lucia Almeida Umberdesk · Umberdesk · 2877.00
- Team Communication Food supply 2 · Diego Costa Umberdesk · Umberdesk · 2901.00
- Team Communication Food supply 3 · Valentina Almeida Umberdesk · Umberdesk · 2925.00
- Team Communication Food supply 4 · Noah Costa Umberdesk · Umberdesk · 2949.00

### Diary · Umberdesk

Table `b0147_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Team Communication Food diary 1 · Isabella Almeida Umberdesk · Umberdesk · 2888.00
- Team Communication Food diary 2 · Leo Costa Umberdesk · Umberdesk · 2912.00
- Team Communication Food diary 3 · Maya Almeida Umberdesk · Umberdesk · 2936.00
- Team Communication Food diary 4 · Owen Costa Umberdesk · Umberdesk · 2960.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umberdesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Umberdesk | manager@team-communication-food.test | password | Money, crew, and suppliers |
| Sofia Costa Umberdesk | staff@team-communication-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Team Communication Food**. The first sample already there is “Team Communication Food record 1 · Mateo Almeida Umberdesk · Umberdesk”.
3. The lead checks **Money · Umberdesk** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Team Communication Food**.
5. The day closes with a line on **Diary · Umberdesk**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umberdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umberdesk uses it for the desk assistant: draft a reply, summarize **Diary · Umberdesk**, or turn a restaurant note into a customer message in the language of Brazil.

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

Umberdesk uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `UMBE-0147`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Team Communication Food stay readable in the local script. A post, a knowledge article, or a record title from **Team Communication Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umberdesk in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

