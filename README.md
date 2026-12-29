# PharmaCare – Pharmacy Inventory Management System

A beginner-friendly PHP and MySQL web application for the IT213 Platform Technologies deployment task.

## Features
- Dashboard with medicine, stock, low-stock, and expired-item counts
- Add, view, search, edit, and delete medicine records
- Medicine category, brand, dosage, quantity, unit price, and expiry date
- MySQL database with sample records
- Dockerfile and Docker Compose configuration

## Requirements
- Docker Desktop with Docker Compose
- A web browser

## Run with Docker Desktop
1. Extract this project ZIP.
2. Open the extracted `pharmacy-management-system` folder in VS Code.
3. Start Docker Desktop and wait until it is running.
4. Open the VS Code terminal in the project folder.
5. Run:

   ```bash
   docker compose up -d --build
   ```

6. Wait for the containers to start, then open:

   http://localhost:8080

## Useful commands

Check running containers:

```bash
docker compose ps
```

View application/database logs:

```bash
docker compose logs
```

Stop the project:

```bash
docker compose down
```

Stop and remove the database volume (this permanently deletes local database data):

```bash
docker compose down -v
```

## Database
- Database: `pharmacy_db`
- Application user: `pharmacy_user`
- Application password: `pharmacy_pass`
- MySQL host from the web container: `db`
- MySQL container port: `3306`
- Host machine port: `3307`

The database is initialized from `database/init.sql` when the MySQL data volume is created for the first time.

If you change `database/init.sql` after the database has already initialized, the changes will not automatically rerun. For a fresh classroom setup, run `docker compose down -v` and then `docker compose up -d --build` (this deletes existing database data).

## Important
This is a classroom demonstration project, not a production pharmacy system. It does not provide user authentication, prescription validation, regulatory compliance, or real payment processing. Do not use it to manage actual patient or pharmacy data.
