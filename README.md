# Docker Codebase — Multi-Container Web System with Microservices

This repo contains the full Docker environment that runs **both**
systems together:

- **System 1 — Student Enrollment (Main CRUD)** → `workspace/main_system/`
  (local copy; canonical source is `YourLastName_System1`)
- **System 2 — Course Directory (Microservice API)** → `workspace/microservice/`
  (local copy; canonical source is `YourLastName_System2`)

Keeping local copies here means `docker compose up` works standalone in
this repo without needing to clone the other two first.

## Services (7 total)

| Service      | Image / Build                        | Port(s)          | Purpose |
|--------------|----------------------------------------|-------------------|---------|
| `nginx`      | `nginx:alpine`                        | 80, 81, 443       | Serves System 1 on :80, System 2 on :81, SSL on :443 |
| `php_main`   | built from `./php` (Devilbox base)    | internal 9000     | PHP-FPM for System 1 |
| `php_micro`  | built from `./php` (Devilbox base)    | internal 9000     | PHP-FPM for System 2 |
| `mysql`      | `mysql:8.0`                           | 3306              | `enrollment_db` + `course_db` |
| `phpmyadmin` | `phpmyadmin/phpmyadmin:latest`        | 8080              | DB management UI |
| `redis`      | `redis:alpine`                        | 6379              | Cache layer |
| `workspace`  | `devilbox/php-fpm:8.2-work`           | n/a               | Dev shell (composer, git, cli) |

## How to run

```bash
docker compose up -d --build
```

- Main System (System 1): http://localhost
- Microservice (System 2): http://localhost:81
- phpMyAdmin: http://localhost:8080 — user `root`, pass `rootpass`

On first boot, `mysql/init/init.sql` automatically creates both
databases and seeds sample courses + students.

## Folder structure

```
DockerCodebase/
├── docker-compose.yml
├── nginx/
│   ├── conf.d/default.conf   # 3 server blocks: :80, :81, :443
│   └── ssl/                  # self-signed cert for local HTTPS
├── php/
│   ├── Dockerfile            # built on devilbox/php-fpm:8.2-work
│   └── conf.d/php.ini
├── mysql/
│   ├── init/init.sql         # creates enrollment_db + course_db, seeds data
│   └── data/                 # runtime volume (gitignored)
├── redis/
│   └── data/                 # runtime volume (gitignored)
└── workspace/
    ├── main_system/          # System 1 code (mirrors YourLastName_System1)
    └── microservice/         # System 2 code (mirrors YourLastName_System2)
```

## Container-to-container integration

`nginx` routes port 80 to `php_main` and port 81 to `php_micro`, both
backed by the same `mysql` container (two separate logical databases).
System 1's `fetch_api.php` reaches System 2 internally via:

```
http://nginx:81/get_courses.php
```

## Notes for the video / submission

- Passwords (`rootpass`, `apppass`) are placeholders for local dev —
  don't reuse them for anything real.
- `nginx/ssl/selfsigned.crt` will trigger a browser warning at
  `https://localhost` — that's expected for a self-signed cert.
- If you regenerate the SSL cert yourself, you can run:
  ```bash
  openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
    -keyout nginx/ssl/selfsigned.key -out nginx/ssl/selfsigned.crt \
    -subj "/C=PH/ST=YourProvince/L=YourCity/O=StudentEnrollment/CN=localhost"
  ```
