# Web_Application

School project for ZWA (basics of web applications): a site in Czech where people register, sign in, publish articles
and comment on them. PHP, MariaDB, Bootstrap, jQuery.

## Run

```bash
DB_PASSWORD=pick-one docker compose up --build
```

Open http://localhost:8080. The tables are created on the first start (`db/schema.sql`).

The contact form sends mail with PHP `mail()`; it works only on a server that can send mail and otherwise says so.

## Check

```bash
sh tests/smoke.sh
```

Passwords are stored with `password_hash`, sign-in is a server session, everything written by people is escaped
when shown, database queries are prepared.
