# System Patterns

## Architectural Patterns

### MVC Architecture
- Follows Laravel 12's standard Model-View-Controller pattern
- Clear separation of business logic, presentation, and data layers
- Controllers handle HTTP requests and coordinate between models and views

### Queue Processing Pipeline
The comment system implements a queue-based processing pattern:

1. **Comment Submission** → dispatches `ValidateComment` job to queue
2. **Validation Stage** → validates comment, creates record, dispatches `CommentNotify` job
3. **Notification Stage** → `CommentNotify` sends email notification and dispatches `UserNotified` event
4. **Event Broadcasting** → `UserNotified` event can trigger real-time notifications

### Real-Time Broadcasting (Laravel Reverb)
- **MessageSent** event broadcasts new chat messages to room participants via WebSocket
- **UserNotified** event broadcasts notification events to authenticated users
- Reverb configured with custom app ID/key/secret in `.env`
- Frontend connects via Laravel Echo + Reverb client

### API Design Patterns
- **REST API**: Standard HTTP verbs with proper status codes, sanitization through Form Request validation
- **GraphQL API**: Lighthouse directives (`@find`, `@paginate`, `@all`, `@hasMany`, `@belongsTo`) for flexible data fetching
- **Authentication**: Laravel Sanctum 4.0 for token-based authentication
- **API Resources**: Standard Laravel Resource/Collection classes with Swagger annotations for documentation
- **Authorization**: ChatRoomPolicy governs access to chat room operations

## Data Models & Relationships

### Core Models
- **User**: Authentication, has many ChatRooms (owner), belongs to many ChatRooms (participants), has many ChatMessages
- **Blog**: Has many Comments
- **Comment**: Belongs to Blog
- **News**: Standalone news items
- **Photo**: Photo gallery with media files (albums)
- **ChatRoom**: Chat rooms (private/groups), belongs to owner (User), belongs to many Users (participants), has many ChatMessages
- **ChatMessage**: Individual messages, belongs to ChatRoom and User
- **ChatReadReceipt**: Read status tracking, belongs to ChatMessage and User

### Repository Pattern Implementation
- Models are used as data containers with Eloquent relationships
- Business logic separated into Jobs, Services, and Repositories where appropriate

### Request Validation
- Form Request classes in `app/Http/Requests/Api/` for API endpoint validation
- LoginRequest, RegisterRequest, CreateChatRoomRequest, SendMessageRequest, AddParticipantsRequest, GetOrCreatePrivateChatRequest

## Request Flow Patterns

### Web Routes
- Locale middleware for bilingual support (`/ru/`, `/en/`, and default)
- `/` route serves welcome page
- Content routes: `/blog`, `/news`, `/photo`, `/resume`, `/music`, `/video`
- Blog comment submission via POST `/post/{blog}/comment`

### API Routes (all under `/api/`)
- **Auth**: `/api/auth/register`, `/api/auth/login`, `/api/auth/logout`, `/api/auth/me`
- **Chat**: `/api/chat/rooms`, `/api/chat/rooms/{id}`, `/api/chat/rooms/private`, `/api/chat/rooms/{id}/messages`, `/api/chat/rooms/{id}/participants`
- **Content**: `/api/news`, `/api/blog`, `/api/photos`, `/api/blog/{id}/comments`
- All chat routes require `auth:sanctum` middleware
- Comment submission throttled with `throttle:comments`
- Message sending throttled with `throttle:messages`
- Fallback returns JSON 404 for unmatched routes

### GraphQL Endpoint
- Located at `/graphql`
- Schema defined in `graphql/schema.graphql`
- Supports Blog, News, Photo types with find/paginate/all queries

### Queue Job Pattern
- Jobs dispatched asynchronously for background processing (`ValidateComment`, `CommentNotify`)
- Database queue driver used in production; `sync` driver in tests
- Weekly comment report sent via console command (`SendWeeklyCommentReport`)

### Scheduled Tasks
- `SendWeeklyCommentReport` console command sends email summary of new comments to admin