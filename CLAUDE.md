\# CLAUDE.md — Nautilus Billing MDM



\## Project overview



Internal billing Master Data Management system for Nautilus, a telecom/SaaS company

based in Singapore. The system replaces manual processes across Sales, Billing, Project,

and Support departments for managing customers, contracts, subscriptions, DIDs, and

extensions.



\*\*Status:\*\* Active development — Phase 1 (standalone, no external integrations yet)



\---



\## Tech stack



| Layer | Technology |

|---|---|

| Backend | Laravel 11 (PHP) |

| Frontend | Inertia.js + Vue 3 |

| Database | PostgreSQL — self-managed on a dedicated EC2 instance |

| Queue | Laravel Queues dispatched to AWS SQS |

| File storage | AWS S3 |

| Email / notifications | AWS SES |

| App server | EC2 (Nginx + PHP-FPM) |

| DB server | EC2 (separate instance from app) — never co-locate |



\---



\## UI design

The application uses the \*\*09 — Split Panel\*\* layout concept (`ui-concepts/09-split-panel.jsx`).

Accent colour: `#dc3545` — applied consistently to:
\- Active nav item (left border + text)
\- Primary `+` / action buttons
\- Filter pills (active state)
\- Selected row highlight
\- Avatar / user indicator
\- Revenue / monetary value emphasis
\- All primary action buttons (Save, Submit, Confirm)

Do not substitute the accent colour with any other red or brand colour. All other UI chrome follows the split-panel concept's neutral palette.



\---



\## Architecture rules



\- \*\*Two EC2 instances only\*\* — one for the Laravel app, one for PostgreSQL. Never run the

&#x20; DB on the app server.

\- \*\*No RDS\*\* — PostgreSQL is self-managed on EC2. Backups are handled via `pg\_dump` cron

&#x20; to S3 (daily) and EBS snapshots (weekly).

\- \*\*No managed cache layer in Phase 1\*\* — do not introduce Redis or Memcached without

&#x20; explicit approval.

\- \*\*S3 only for file storage\*\* — never store uploaded files (contracts, quotations, order

&#x20; forms) on the EC2 filesystem.

\- All background jobs (email notifications, renewal reminders) must go through

&#x20; \*\*Laravel Jobs dispatched to SQS\*\*, never synchronous execution.



\---



\## Application behaviour



\### Multi-stage customer onboarding



Customer records are created across three stages by different departments. Incomplete

records are valid — a customer can exist in Draft state until all stages are complete.



| Stage | Department | Data entered |

|---|---|---|

| 1 | Sales | Organization info, billing entity, contacts |

| 2 | Billing | Contract details, subscription plan, pricing, contract dates |

| 3 | Project / Billing | DIDs, extensions, agents, order form attachment |



\- Completing Stage 1 triggers: Customer ID generation + email notification to Billing.

\- A record must never block creation simply because later stages are incomplete.

\- Each stage has a `status` field: `draft`, `complete`.



\### Roles and access



Five roles. No sub-roles in Phase 1.



| Role | Permissions |

|---|---|

| `admin` | Full access to all modules including user management |

| `billing` | Full access to subscriptions, contracts, pricing, all customers |

| `sales` | Create customers (Stage 1 only), view customer list, no billing data |

| `project` | Stage 3 data entry (DIDs, extensions, agents), view assigned customers |

| `support` | Read-only access to customer records and DID/extension info |



Enforce using \*\*Laravel Gates and Policies\*\*. Never use raw role string checks in

controllers — always use `$this->authorize()` or `can()`.



\### Pricing rules



\- The price table (seeded from `Billing\_System\_Price\_Table.xlsx`) is stored in a

&#x20; `price\_items` table and managed by admin users.

\- When a subscription is created, the price at time of sale is stored directly on the

&#x20; `subscriptions` table (`unit\_price` column).

\- \*\*Never reference the current `price\_items` price for historical subscription records.\*\*

&#x20; Prices change; subscription records must reflect what was actually agreed.



\---



\## Database conventions



\- \*\*Soft deletes on all core models\*\*: `Customer`, `Contract`, `Subscription`, `DID`,

&#x20; `Extension`, `Agent`. Use Laravel's `SoftDeletes` trait.

\- \*\*JSONB for change tracking\*\*: `old\_values` and `new\_values` on `audit\_logs` are

&#x20; JSONB columns, not text. Use PostgreSQL JSONB, not MySQL JSON.

\- \*\*UUIDs as primary keys\*\* on customer-facing records (`customers`, `contracts`).

&#x20; Internal join tables use auto-increment integers.

\- All migrations go in `database/migrations/`. Never modify the DB schema directly on

&#x20; the server.

\- Run `php artisan migrate` only — never raw `psql` DDL in production.



\### Core tables (reference)



```

customers           — UUID, org name, billing entity, status, stage\_status

contacts            — belongs to customer, role (org/billing/additional)

contracts           — belongs to customer, contract\_no, type, dates, status

subscriptions       — belongs to contract, price\_item\_id, unit\_price (at sale), qty

price\_items         — product catalog seeded from xlsx

dids                — belongs to customer, country, number, status

extensions          — belongs to subscription, ext\_number, status

agents              — belongs to subscription, name/number, status

audit\_logs          — user\_id, action, entity\_type, entity\_id, old\_values, new\_values

users               — name, email, role (enum), status

notifications       — Laravel notifications table

```



\---



\## Code conventions



\### Laravel



\- \*\*Thin controllers\*\* — controllers handle HTTP only (validate, authorize, call service,

&#x20; return response). Business logic goes in `App\\Services\\`.

\- \*\*Form Requests\*\* for all validation — never validate in the controller body.

\- \*\*Policies\*\* for all authorization — one Policy per model.

\- \*\*Service classes\*\* in `App\\Services\\` — one service per domain

&#x20; (e.g. `CustomerService`, `ContractService`, `NotificationService`).

\- \*\*Events and Listeners\*\* for side effects (e.g. `CustomerCreated` → send email to

&#x20; billing). Do not put side effects directly in services.

\- Check if a Service, helper, or trait already exists before writing new logic.



\### Vue / Inertia



\- Inertia pages go in `resources/js/Pages/` — mirror the route structure.

\- Reusable components go in `resources/js/Components/`.

\- No raw `axios` calls in pages — use Inertia's `router` or `useForm` for all data

&#x20; mutations.

\- Props should be typed using `defineProps` with explicit types.



\### Naming



| Thing | Convention |

|---|---|

| Controllers | `CustomerController`, `ContractController` |

| Services | `CustomerService`, `SubscriptionService` |

| Policies | `CustomerPolicy`, `ContractPolicy` |

| Jobs | `SendContractRenewalReminder`, `NotifyBillingOfNewCustomer` |

| Events | `CustomerCreated`, `ContractExpired`, `SubscriptionUpdated` |

| Migrations | `create\_customers\_table`, `add\_stage\_status\_to\_customers` |



\---



\## Audit logging



\*\*Every create, update, and delete on core models must be logged to `audit\_logs`.\*\*



Log entry must include:

\- `user\_id` — who made the change

\- `action` — `created`, `updated`, `deleted`

\- `entity\_type` — model name (e.g. `Customer`, `DID`)

\- `entity\_id` — the record's primary key

\- `old\_values` — JSONB snapshot of changed fields before update (null for creates)

\- `new\_values` — JSONB snapshot of changed fields after update (null for deletes)

\- `created\_at` — timestamp



Implement using a trait `App\\Traits\\Auditable` applied to all core models, hooking into

Eloquent model events (`created`, `updated`, `deleted`).



\---



\## Notifications and reminders



The following automated notifications must be implemented as Laravel Jobs on SQS:



| Trigger | Recipients | Channel |

|---|---|---|

| Stage 1 complete (new customer) | Billing team | Email (SES) |

| Contract expiring in 30 days | Billing team | Email + in-app |

| Contract expiring in 7 days | Billing team + Sales | Email + in-app |

| Contract expired | Billing team + Sales | Email + in-app |

| Incomplete record (48hrs after Stage 1) | Billing team | In-app |

| DID / extension changed | Billing admin | In-app |



Reminder jobs are scheduled via Laravel Scheduler (`app/Console/Kernel.php`) running

daily. The scheduler must run on the app EC2 via cron:

```

\* \* \* \* \* cd /var/www/html \&\& php artisan schedule:run >> /dev/null 2>\&1

```



\---



\## File attachments



Files uploaded through the app (quotations, POFs, order forms, contracts) must:

\- Upload directly to S3 via Laravel's S3 filesystem driver

\- Never land on the EC2 filesystem

\- Be referenced in the DB by S3 key, not full URL

\- Use the path pattern: `attachments/{entity\_type}/{entity\_id}/{filename}`



\---



\## What not to do



\- Do not store files on EC2 disk

\- Do not run DB and app on the same instance

\- Do not hardcode prices — always reference `price\_items` for the catalog, but store

&#x20; agreed price on the subscription record at time of sale

\- Do not check roles with raw strings in controllers (`if $user->role === 'admin'`) —

&#x20; use Policies

\- Do not write business logic in controllers or Vue components

\- Do not introduce new dependencies (packages, services, infrastructure) without

&#x20; documenting the reason here

\- Do not run migrations directly on the DB server — always via `php artisan migrate`

\- Do not bypass soft deletes — never use hard `delete()` on core models



\---



\## Assumptions (state before proceeding if different)



\- Singapore timezone (`Asia/Singapore`) is the default for all date/time storage and

&#x20; display

\- Currency is SGD unless a customer record specifies otherwise

\- Contract renewal logic: renewal date = contract end date minus 30 days (configurable

&#x20; per customer in Phase 2)

\- Phase 1 has no Xero, FreePBX, or A2B integration — these are Phase 2 scope

\- Email sender identity for SES: `billing@nautilus.sg` (to be verified in SES before

&#x20; deployment)



\---



\## When requirements are ambiguous



State your assumption explicitly in a code comment before writing the implementation.

Do not ask multiple clarifying questions — pick the most reasonable interpretation,

document it, and proceed. Flag it in the PR description for review.

