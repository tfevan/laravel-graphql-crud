# Laravel GraphQL CRUD

A small full-stack application with a **Laravel 13** GraphQL API and a **Vue 3** (TypeScript) single-page frontend, both living in one repository. Users can register, sign in, and manage their own items from a dashboard.

The goal of this project is to show a clean, conventional setup: thin GraphQL resolvers, business logic in Action classes, cookie-based SPA authentication with Laravel Sanctum, and a typed Vue frontend.

## Features

- Register, log in and log out with Laravel Sanctum SPA (cookie) authentication
- Full CRUD for items: list, create, edit and delete
- Every item belongs to one user. Users can never read or change each other's items
- Server-side validation, with errors shown next to the form fields
- Login attempts are throttled
- Feature tests for authentication and the item CRUD flow

## Tech stack

| Layer | Technology | Version |
| --- | --- | --- |
| Backend framework | [Laravel](https://laravel.com) | 13.x |
| GraphQL server | [Lighthouse](https://lighthouse-php.com) (`nuwave/lighthouse`) | 6.x |
| Authentication | [Laravel Sanctum](https://laravel.com/docs/13.x/sanctum) (SPA mode) | installed via `php artisan install:api` |
| Language (backend) | PHP | 8.3+ |
| Frontend framework | [Vue](https://vuejs.org) (Composition API, `<script setup>`) | 3.5.x |
| Language (frontend) | TypeScript | 6.0.x |
| GraphQL client | [Apollo Client](https://www.apollographql.com/docs/react) | 4.3.x |
| Vue integration | `@vue/apollo-composable` | 5.0.0-beta |
| GraphQL tooling | `graphql` | 16.x |
| State management | [Pinia](https://pinia.vuejs.org) | 4.x |
| Routing | [Vue Router](https://router.vuejs.org) | 5.x |
| Styling | [Tailwind CSS](https://tailwindcss.com) | 4.x |
| Build tool | [Vite](https://vite.dev) | 8.x |
| Tests | PHPUnit via `php artisan test` | |

To print the exact versions installed in your copy:

```bash
php artisan --version
composer show nuwave/lighthouse laravel/sanctum
npm ls vue @apollo/client @vue/apollo-composable
```

## Requirements

- PHP 8.3 or newer, with the extensions Laravel requires
- [Composer](https://getcomposer.org) 2
- Node.js 22 or newer and npm
- SQLite (the default), or any database supported by Laravel

## Installation

1. **Clone the repository**

   ```bash
   git clone https://github.com/<your-username>/laravel-graphql-crud.git
   cd laravel-graphql-crud
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**

   ```bash
   npm install
   ```

4. **Create the environment file and application key**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell use `copy .env.example .env`.

5. **Configure the environment**

   Open `.env` and make sure these values match the URL you will open in the browser. Sanctum only treats requests from the listed hosts as first-party SPA requests, so a mismatch causes `419` or "Session store not set on request" errors.

   ```dotenv
   APP_URL=http://localhost:8000
   SANCTUM_STATEFUL_DOMAINS=localhost:8000,127.0.0.1:8000
   ```

   The default database is SQLite. To use MySQL or PostgreSQL instead, change the `DB_*` values in `.env`.

6. **Run the migrations**

   ```bash
   php artisan migrate
   ```

   With SQLite, Laravel creates `database/database.sqlite` for you if it does not exist.

## Running the project

Start everything with one command:

```bash
composer run dev
```

This starts the Laravel development server and the Vite dev server together. Then open [http://localhost:8000](http://localhost:8000), create an account and add your first item.

To run the two servers separately instead:

```bash
php artisan serve
npm run dev
```

## Running the tests

```bash
php artisan test
```

The suite covers registration, login, logout, the `me` query, and the item CRUD rules, including the check that one user cannot touch another user's items.

To validate the GraphQL schema:

```bash
php artisan lighthouse:validate-schema
```

## Building for production

```bash
npm run build
```

This type-checks the frontend with `vue-tsc` and writes the production assets to `public/build`.

## GraphQL API

The endpoint is `POST /graphql`. Requests from the SPA are authenticated with the Sanctum session cookie and must include the CSRF token (the frontend handles this automatically).

```graphql
type Query {
  me: User
  items: [Item!]!
}

type Mutation {
  register(input: RegisterInput!): User!
  login(input: LoginInput!): User!
  logout: Boolean!
  createItem(input: ItemInput!): Item!
  updateItem(id: ID!, input: ItemInput!): Item!
  deleteItem(id: ID!): Boolean!
}
```

Example:

```graphql
mutation {
  createItem(input: { title: "Write the README", status: ACTIVE }) {
    id
    title
    status
  }
}
```

Item statuses are `DRAFT`, `ACTIVE` and `ARCHIVED`. The full schema lives in [`graphql/schema.graphql`](graphql/schema.graphql) and [`graphql/item.graphql`](graphql/item.graphql).

## Project structure

```text
app/
  Actions/            Business logic (Auth/, Items/)
  Exceptions/         Client-safe GraphQL exceptions
  GraphQL/
    Mutations/        Thin resolvers that call Actions
    Queries/
  Models/
graphql/
  schema.graphql      Root schema, auth types, imports item.graphql
  item.graphql        Item type, input and operations
resources/
  js/
    components/       Reusable Vue components
    composables/      Shared Vue logic
    constants/        Static values such as item statuses
    graphql/          GraphQL documents used by the client
    lib/              Apollo client and CSRF helpers
    pages/            Route-level views
    router/           Routes and auth guards
    stores/           Pinia stores
    types/            TypeScript types
    utils/            Small helpers
  views/app.blade.php Single HTML shell for the SPA
tests/
  Concerns/           Shared test helpers
  Feature/            Auth and Item tests
```

## Design notes

- **Thin resolvers, logic in Actions.** Each GraphQL mutation resolver only reads the arguments and calls one Action class.
- **Ownership by query scope.** Actions look items up through the signed-in user (`$user->items()->find($id)`). An item that belongs to someone else behaves exactly like a missing one, so item IDs are not leaked.
- **Validation in the schema.** Input rules are declared with Lighthouse's `@rules` directive next to the fields they protect.
- **Cookie auth, no tokens in the browser.** The SPA uses Sanctum's session-cookie flow, so no access token is stored in JavaScript.

## Troubleshooting

| Problem | What to check |
| --- | --- |
| `419` response or "Session store not set on request" | `APP_URL` and `SANCTUM_STATEFUL_DOMAINS` must match the URL in your browser, including the port. Run `php artisan config:clear` after changing `.env`. |
| Page loads but GraphQL requests fail | Confirm `composer run dev` is running and `POST /graphql` is reachable. |
| Blank page on first load | Make sure `npm run dev` (or `npm run build`) has run so Vite assets exist. |

## License

Released under the [MIT license](LICENSE).

---

Created by [Talha F.](https://talhaf.com/?ref=github.com-laravel-graphql-crud)