# Cindy’s Pastry Shop

A PHP web application for a small pastry business. Customers can browse cookies, brownies and banana bread, then place and track pickup orders. Administrators manage incoming orders.

**Live site:** https://pastry-shop-da-wd.onrender.com/

Joint final group project for **COMP 016 – Web Development** and **COMP 018 – Database Administration**, BSIT 3-1, PUP Biñan Campus (1st Semester, AY 2026–2027).

## Features

### Visitors
- Home, Products, About and Contact pages
- Product catalog with prices, box options and interactive cookie flavor cards
- Responsive layout for desktop and mobile

### Customers
- Registration, login and logout
- Pickup order form (cookies, brownies, banana bread)
- Order history with status tracking
- Cancellation of orders that are still pending

### Administrators
- Role-restricted order dashboard
- Order summary counts
- Search and status filtering
- Order status updates (Pending, Preparing, Ready for Pickup, Completed, Cancelled)
- Order deletion

Online payment is not included.

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.3 with PDO |
| Database | PostgreSQL, hosted on Supabase |
| Frontend | HTML5, CSS3, JavaScript |
| Deployment | Docker on Render |

## Project Structure

```
pastryshop/
├── index.php, products.php, about.php, contact.php   # Public pages
├── signup.php, process_signup.php                    # Registration
├── login.php, process_login.php, logout.php          # Authentication
├── order.php, process_order.php, my_orders.php       # Customer ordering
├── admin.php                                         # Admin dashboard
├── db.php                                            # Database connection
├── css/  js/  images/
└── Dockerfile
```

## Database

PostgreSQL 17 on Supabase, `public` schema.

| Table | Purpose |
|---|---|
| `tblaccount` | Customer and administrator accounts, with bcrypt password hashes |
| `tblorders` | Pickup orders: contact details, items, schedule and status |

- **Relationship:** one account can have many orders (`tblorders.userid` → `tblaccount.userid`). Deleting an account keeps its orders and sets `userid` to `NULL`.
- **Enum types:** `user_category` (`admin`, `user`) and `order_status` (`pending`, `preparing`, `ready_for_pickup`, `completed`, `cancelled`).
- **Row Level Security** is enabled on both tables. The application connects from the server with a database role.

The SQL files are not stored in this repository. They are in the group’s Google Drive submission folder.

| File | Contents |
|---|---|
| `cindys_pastry_schema.sql` | Structure only: types, tables, keys and constraints |
| `cindys_pastry_demo_seed.sql` | Optional demo accounts and sample orders |

## Setup

### Option A: Use the live site

Open https://pastry-shop-da-wd.onrender.com/. No installation is needed. The first visit may take a little longer while the server starts.

### Option B: Run it locally

**1. Clone the repository**
```bash
git clone https://github.com/ranashiii/pastry-shop-da_wd.git
cd pastry-shop-da_wd
```

**2. Prepare the database**

Create a new Supabase project (or another PostgreSQL database that accepts SSL connections). In its SQL editor, run `cindys_pastry_schema.sql`, then optionally `cindys_pastry_demo_seed.sql`.

> Do not run the demo seed on the live database.

**3. Collect the connection settings**

| Variable | Description | Default |
|---|---|---|
| `DB_HOST` | Database host | none |
| `DB_PORT` | Database port | `5432` |
| `DB_NAME` | Database name | `postgres` |
| `DB_USER` | Database user | none |
| `DB_PASSWORD` | Database password | none |

Never commit real credentials.

**4. Run the application using either method**

#### Method 1: PHP (including XAMPP)

Requires PHP 8.3 with the `pdo_pgsql` extension. In XAMPP, remove the `;` before `extension=pdo_pgsql` in `php.ini`.

Windows (PowerShell):
```powershell
$env:DB_HOST="your-host"
$env:DB_USER="your-user"
$env:DB_PASSWORD="your-password"
php -S localhost:8000 -t pastryshop
```

macOS or Linux:
```bash
export DB_HOST="your-host" DB_USER="your-user" DB_PASSWORD="your-password"
php -S localhost:8000 -t pastryshop
```

Open http://localhost:8000. If `php` is not recognized on Windows, use `C:\xampp\php\php.exe`.

#### Method 2: Docker

Create a `.env` file in the repository root (ignored by Git), without quotation marks:
```
DB_HOST=your-host
DB_USER=your-user
DB_PASSWORD=your-password
```

Then build and run:
```bash
docker build -t cindys-pastry ./pastryshop
docker run --env-file .env -p 10000:10000 cindys-pastry
```

Open http://localhost:10000.

## Team — Group 7

| Role | Members |
|---|---|
| Project Manager | Arciaga, Rana Shamel S. |
| Lead Developer | Sochaco, John Brix B. |
| Front-End | Bartolome, Marla Ayezha M.; Garganta, Eunice D. |
| Back-End | Aguilar, Red Louies M.; Santa Rosa, Paul Justin M. |
| Database Engineering | Bas, Chico-sci R.; Mallonga, Krystal Kaye M. |

---

*Developed for academic purposes.*
