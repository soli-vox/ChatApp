# ChatApp — Real-Time Messaging Application

A real-time messaging application built with Laravel, PostgreSQL, and Laravel Reverb.

This project is part of a practical learning journey focused on building a scalable chat application using modern backend architecture and real-time communication technologies.

## Project Overview

ChatApp aims to provide a modern messaging experience with support for:

- User registration and authentication.
- One-to-one conversations.
- Group conversations.
- Sending and retrieving messages.
- Replying to messages.
- Editing and deleting messages.
- Read receipts.
- Unread message counts.
- Real-time message delivery.
- Online/offline presence.
- Typing indicators.

Features are being implemented progressively.

## Technology Stack

| Technology | Purpose |
|---|---|
| Laravel 12 | Backend framework |
| PHP 8.2+ | Backend programming language |
| PostgreSQL | Relational database |
| Laravel Sanctum | API authentication |
| Laravel Reverb | Real-time WebSocket communication |
| Eloquent ORM | Database interactions |
| REST API | Client-server communication |

## Current Implementation

### Authentication
- User registration.
- User login.
- Token-based authentication.
- Authenticated user profile.
- Logout and token revocation.

### Conversations
- Create one-to-one conversations.
- Create group conversations.
- List user conversations.
- Retrieve conversation details.
- Manage conversation participants.

### Messaging
- Send messages.
- Retrieve message history.
- Reply to messages.
- Edit messages.
- Soft-delete messages.

### Read Receipts
- Mark conversations as read.
- Track participant last-read timestamps.
- Retrieve unread message counts.

## Project Architecture

The application follows a modular service-oriented structure.

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   ├── Requests/
│   └── Resources/
├── Models/
└── Services/
    ├── Auth/
    ├── Conversation/
    └── Message/

database/
└── migrations/

routes/
└── api.php
```

Controllers handle HTTP requests, Form Requests handle validation, Resources format API responses, and Services contain application business logic.

## Local Development Setup

### Requirements

- PHP 8.2 or later
- Composer
- PostgreSQL
- Git

### 1. Clone the repository

```bash
git clone https://github.com/soli-vox/ChatApp.git
cd ChatApp
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
```

Update your `.env` database configuration:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=chatflow
DB_USERNAME=postgres
DB_PASSWORD=your_database_password
```

Create the PostgreSQL database before running migrations.

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Start Laravel

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register a user |
| POST | `/api/login` | Authenticate a user |
| POST | `/api/logout` | Logout |
| GET | `/api/me` | Get authenticated user |
| GET | `/api/conversations` | List conversations |
| POST | `/api/conversations` | Create conversation |
| GET | `/api/conversations/{id}` | Get conversation |
| GET | `/api/conversations/{conversationId}/messages` | Retrieve messages |
| POST | `/api/conversations/{conversationId}/messages` | Send message |
| PATCH | `/api/conversations/{conversationId}/messages/{messageId}` | Edit message |
| DELETE | `/api/conversations/{conversationId}/messages/{messageId}` | Delete message |
| POST | `/api/conversations/{conversationId}/read` | Mark as read |
| GET | `/api/conversations/{conversationId}/unread-count` | Get unread count |

Authenticated endpoints require a Sanctum Bearer token.

## Development Roadmap

- [x] Laravel project setup.
- [x] PostgreSQL integration.
- [x] Database models and relationships.
- [x] Sanctum authentication.
- [x] Conversation APIs.
- [x] Messaging APIs.
- [x] Message editing and deletion.
- [x] Read receipts and unread counts.
- [ ] Laravel Reverb integration.
- [ ] Real-time message broadcasting.
- [ ] Online/offline presence.
- [ ] Typing indicators.
- [ ] Real-time read receipts.
- [ ] Frontend chat interface.
- [ ] Flutter mobile application.
- [ ] Testing and production optimization.

## Repository

GitHub: https://github.com/soli-vox/ChatApp

## License

This project is currently developed as a learning and development project.
