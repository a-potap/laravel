# Active Context

## Current Work Focus
- Security/code-quality audit `ревью.MD` (revision 2) triaged into GitHub: issues #12–#36 in `a-potap/laravel`, all added to GitHub Project "Blog" (#1); High → Priority P1 + `bug`, Medium → P2, Low/Tests → no priority
- Done so far: #12 (CommentNotify), #13 (API comment HTML/length validation)
- In progress: #17 — dedicated `throttle:login` (5/min per IP) on `/api/auth/login` and `/api/auth/register`; named `login` limiter in RouteServiceProvider with JSON 429 response; PR #39 open, board item In Progress
- Audit findings: 10 High (2.1–2.10), 6 Medium (3.1–3.6), 4 Low (4.1–4.4), 5 test tasks (section 6)

### Comment Form UX/Validation Update (Nov 2026)
- Web comment form no longer asks for name or CAPTCHA when user is authenticated.
- Guests must provide name (`iduser`) and pass CAPTCHA.
- StoreCommentRequest (web/api) now uses conditional rules based on auth status and validates `blog_id` with `exists:blog,id`.
- BlogController and API CommentsController auto-fill `iduser` from the authenticated user name when omitted.
- Blade `resources/views/blog/form.blade.php` shows name and captcha only for guests; authenticated users pass hidden `iduser`.
- Added Feature test ensuring API sets `iduser` from authenticated user when not provided.

## Recent Changes (Last 10 Commits)
- `dbdf55f` — Refactored weekly comment report command
- `8bc696e` — Fixed report to handle zero comment count
- `872b047` — Added weekly comment report console command + mail
- `700a167` — Added WatchReverb command for monitoring WebSocket server
- `13f9a46` — Merged `api_tests` branch into main
- `562064a` — Fixed query error in tests
- `4068d8c` — Set up Laravel Reverb and upgraded Laravel version
- `a49cefb`, `7e50b11`, `c8bf8d7`, `d2d84de` — Added API feature tests (auth, messages, chat rooms)

## Next Steps
1. Consider expanding API test coverage for edge cases
2. Enhance Swagger/OpenAPI annotations on all API resources and controllers
3. Add integration tests for real-time chat via Reverb
4. Consider adding rate limiting improvements and monitoring

## Active Decisions and Considerations
- Queue connection uses `database` driver (not RabbitMQ) in production
- Test environment uses `sync` queue for predictable test execution
- Broadcasting uses Laravel Reverb with custom app configuration
- API uses Sanctum 4.0 token authentication

## Important Patterns and Preferences
- Using L5-Swagger for OpenAPI documentation generation
- API resources follow standard Laravel Resource/Collection pattern with Swagger annotations
- Chat authorization via ChatRoomPolicy with gate-based access control
- Feature tests extend Tests\TestCase with Laravel's built-in HTTP testing methods

## Learnings and Project Insights
- Laravel was upgraded from 10 → 12; PHP from 8.1 → 8.4
- RabbitMQ was replaced with database queue + Reverb for real-time
- CI/CD runs via GitHub Actions on PHP 8.4 with SQLite
- All major API endpoints have feature test coverage