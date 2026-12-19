# Online Bookstore Database — Entity-Relationship Diagram (ERD)

- **Course:** INS3064 — Multimedia Design and Web Development
- **Student Name:** Hoang Hoa Binh
- **Student ID:** 23071307
- **Assignment:** Week 06 — Homework 06: Database Design
- **Companion SQL File:** [`bookstore_db.sql`](bookstore_db.sql)

---

## 1. Visual Text-Based ERD (Crow's Foot Notation)

```text
+--------------------+               +---------------------+               +--------------------+
|      authors       |               |    book_authors     |               |       books        |
+--------------------+               +---------------------+               +--------------------+
| PK author_id       | 1           N | PK,FK book_id       | N           1 | PK book_id         |
|    full_name       |---------------| PK,FK author_id     |---------------| UQ isbn (13-digit) |
|    biography       |               +---------------------+               |    title           |
|    nationality     |                                                     | FK publisher_id    |---+
+--------------------+                                                     |    price (> 0)     |   |
                                                                           |    stock (>= 0)    |   |
+--------------------+               +---------------------+               |    publication_date|   |
|     categories     |               |   book_categories   |               |    description     |   |
+--------------------+               +---------------------+               +--------------------+   |
| PK category_id     | 1           N | PK,FK book_id       | N           1 |         |  |           |
| UQ category_name   |---------------| PK,FK category_id   |---------------+         |  |           |
|    description     |               +---------------------+                         |  |           |
| FK parent_cat_id   |--+ (0..1 self-reference: parent -> child categories)          |  |           |
+--------------------+<-+                                                            |  |           |
                                                                                     |  |           |
+--------------------+                                                               |  |           |
|     publishers     | 1                                                           N |  |           |
+--------------------+---------------------------------------------------------------+  |           |
| PK publisher_id    |                                                                  |           |
| UQ publisher_name  |                                                                  |           |
|    address_line    |                                                                  |           |
|    city            |                                                                  |           |
|    country         |                                                                  |           |
|    website         |                                                                  |           |
+--------------------+                                                                  |           |
                                                                                        |           |
+--------------------+               +---------------------+               +--------------------+   |
|     customers      |               |       orders        |               |    order_items     |   |
+--------------------+               +---------------------+               +--------------------+   |
| PK customer_id     | 1           N | PK order_id         | 1           N | PK,FK order_id     |   |
|    full_name       |---------------| FK customer_id      |---------------| PK,FK book_id      |---+
| UQ email           |               |    order_date       |               |    quantity (> 0)  |
|    password_hash   |               |    status (ENUM)    |               |    unit_price (> 0)|
|    address_line    |               |    shipping_address |               +--------------------+
|    city            |               |    shipping_city    |
|    country         |               |    shipping_country |
|    created_at      |               +---------------------+
+--------------------+
         | 1
         |
         | N
+--------------------+
|      reviews       |
+--------------------+
| PK review_id       |
| FK customer_id     | (UNIQUE pair: customer_id, book_id)
| FK book_id         |-----------------------------------------------------> books.book_id (N : 1)
|    rating (1..5)   |
|    comment         |
|    review_date     |
+--------------------+
```

---

## 2. Entity & Attribute Definitions

| Table | Primary Key (PK) | Foreign Keys (FK) | Key Constraints | Purpose |
|---|---|---|---|---|
| `authors` | `author_id` | — | `full_name NOT NULL`, `nationality NOT NULL` | Stores author profiles |
| `publishers` | `publisher_id` | — | `publisher_name UNIQUE`, `country DEFAULT 'Vietnam'` | Stores publishing houses |
| `categories` | `category_id` | `parent_category_id` -> `categories(category_id)` | `category_name UNIQUE`, `ON DELETE RESTRICT` | Supports hierarchical genres & sub-genres |
| `books` | `book_id` | `publisher_id` -> `publishers(publisher_id)` | `isbn UNIQUE` (13 digits), `price > 0`, `stock >= 0` | Main book catalog |
| `book_authors` | `(book_id, author_id)` | `book_id` -> `books`, `author_id` -> `authors` | Composite PK, `ON DELETE CASCADE` | Resolves M:N relationship between books and authors |
| `book_categories` | `(book_id, category_id)` | `book_id` -> `books`, `category_id` -> `categories` | Composite PK, `ON DELETE CASCADE` | Resolves M:N relationship between books and categories |
| `customers` | `customer_id` | — | `email UNIQUE`, `password_hash NOT NULL` | Registered customer accounts |
| `orders` | `order_id` | `customer_id` -> `customers(customer_id)` | `status ENUM(...)`, `ON DELETE RESTRICT` | Order headers with shipping address snapshot |
| `order_items` | `(order_id, book_id)` | `order_id` -> `orders`, `book_id` -> `books` | `quantity > 0`, `unit_price > 0` | Order line items preserving historical price |
| `reviews` | `review_id` | `customer_id` -> `customers`, `book_id` -> `books` | `UNIQUE(customer_id, book_id)`, `CHECK (rating BETWEEN 1 AND 5)` | Customer ratings and comments |

### Derived Reporting Views
- `v_order_items`: Exposes `subtotal = quantity * unit_price` without storing redundant derived values.
- `v_orders`: Exposes `total = SUM(subtotal)` for each order header.

---

## 3. Relationships & Cardinality

| Relationship | Cardinality | Implementation | Referential Action |
|---|---|---|---|
| `publishers` publishes `books` | `1 : N` | `books.publisher_id -> publishers.publisher_id` | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `categories` parent of `categories` | `1 : N` (optional) | `categories.parent_category_id -> categories.category_id` | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `books` written by `authors` | `M : N` | Junction table `book_authors(book_id, author_id)` | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `books` classified in `categories` | `M : N` | Junction table `book_categories(book_id, category_id)` | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `customers` places `orders` | `1 : N` | `orders.customer_id -> customers.customer_id` | `ON DELETE RESTRICT ON UPDATE CASCADE` |
| `orders` contains `books` | `M : N` | Junction table `order_items(order_id, book_id)` | `orders`: `CASCADE`; `books`: `RESTRICT` |
| `customers` writes `reviews` | `1 : N` | `reviews.customer_id -> customers.customer_id` | `ON DELETE CASCADE ON UPDATE CASCADE` |
| `books` receives `reviews` | `1 : N` | `reviews.book_id -> books.book_id` | `ON DELETE CASCADE ON UPDATE CASCADE` |

---

## 4. Third Normal Form (3NF) Justification

1. **First Normal Form (1NF):** Every column holds atomic values. Multi-valued relationships (authors and categories per book) are moved into dedicated junction tables (`book_authors`, `book_categories`). Addresses are decomposed into `address_line`, `city`, and `country`.
2. **Second Normal Form (2NF):** All single-column surrogate-key tables automatically avoid partial dependencies. In composite-key tables, `book_authors` and `book_categories` contain only key columns, and in `order_items`, both `quantity` and `unit_price` depend on the full composite key `(order_id, book_id)`.
3. **Third Normal Form (3NF):** No non-key attribute depends transitively on another non-key attribute. Publisher details live only in `publishers` (not repeated in `books`), customer details live only in `customers`, and derived totals (`subtotal`, `total`) are computed via views (`v_order_items`, `v_orders`) instead of being redundantly stored as editable base columns.
