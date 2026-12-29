# CI4 Helpdesk

A simple helpdesk and ticketing system built with CodeIgniter 4.

## Features
- Login with roles: admin, agent, requester
- Requesters create tickets and comment on their own tickets
- Agents see all tickets, change status and assign tickets
- Filter tickets by status and priority
- CSRF protection and output escaping

## Requirements
- PHP 8.2+ with intl and mbstring
- MySQL or MariaDB
- Composer

## Setup
```
composer install
copy env .env
```
Set the database values in `.env`, then:
```
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```
Open http://localhost:8080

## Demo accounts (password: password123)
- admin@helpdesk.test (admin)
- agent@helpdesk.test (agent)
- pedro@helpdesk.test (requester)
- ana@helpdesk.test (requester)

## License
MIT