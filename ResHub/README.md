# ResHub — Student Accommodation Platform

ResHub is a student-accommodation web application built as a team final-year project. It provides accommodation listings, student/provider accounts, saved listings, enquiries, messaging, and an administrator dashboard.

## Technology

- **Frontend:** React, Vite, React Router, Axios
- **Backend:** Python, Flask, Flask-JWT-Extended, SQLAlchemy, Alembic
- **Database:** PostgreSQL in production; SQLite is available for local development
- **Hosting:** Vercel (frontend) + Render (API and PostgreSQL)

## Run locally

### 1. Backend

```bash
cd backend
python -m venv venv
# Windows: venv\Scripts\activate
# macOS/Linux: source venv/bin/activate
pip install -r requirements.txt
copy .env.example .env  # Windows PowerShell: Copy-Item .env.example .env
flask --app run db upgrade
flask --app run seed
python run.py
```

The API runs at `http://localhost:8000`. Without `DATABASE_URL`, local development uses `backend/reshub.db`. Do not use that SQLite file as a production database.

### 2. Frontend

In a second terminal:

```bash
cd frontend
npm ci
npm run dev
```

The Vite development server runs at `http://localhost:5173` and proxies `/api` requests to the local Flask API.

## Administrator setup

For security, the seed command no longer creates a public, hard-coded administrator account. Register your own account in the application and verify its email. Then, from a trusted backend shell connected to the same production database, run:

```bash
flask --app run make-admin your-email@example.com
```

This command promotes only an existing, active, email-verified account. It does not reset or reveal the account password. Sign out and sign in again after promotion so the new JWT contains the administrator role.

Never commit production credentials, `.env` files, database dumps, JWT secrets, email passwords, or user data.

## Production deployment

The frontend's `frontend/vercel.json` sends `/api/*` to the Render API service. The Render Blueprint in `render.yaml` provisions the Flask API and PostgreSQL database. This means the application is not intended to run from a teammate's laptop: the browser calls the hosted API, and the hosted API stores records in PostgreSQL. A laptop being off should not stop the hosted service.

To take ownership of the deployment, deploy the repository under your own GitHub account and connect that repository to your own Vercel and Render accounts. Keep the API and database hosted independently of personal computers. Confirm that Render's `DATABASE_URL` points to PostgreSQL, not a local SQLite path. Set `SECRET_KEY`, `JWT_SECRET_KEY`, `CORS_ORIGINS`, and `FRONTEND_URL` in the Render environment.

**Important:** Render's free PostgreSQL databases expire after 30 days. Use a currently supported persistent database plan/provider and configure backups before treating this as a long-term portfolio/live service. Free web services may also sleep when idle, causing a slow first request; that is different from data loss.

## Project structure

- `backend/` — Flask API, database models, migrations, authentication and admin routes
- `frontend/` — React user interface
- `render.yaml` — Render deployment blueprint

## Portfolio note

This was developed as a team academic project. In your portfolio, clearly identify the parts you personally implemented and the parts completed collaboratively. Do not claim sole authorship of the whole team project.
