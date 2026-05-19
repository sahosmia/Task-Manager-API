## API Endpoints

## Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register a new user |
| POST | `/api/login` | Authenticate user and receive token |
| POST | `/api/logout` | Revoke user token (Auth required) |

### Tasks (Auth Required)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks (supports `status` and `priority` filters) |
| POST | `/api/tasks` | Create a new task |
| GET | `/api/tasks/{id}` | Retrieve a specific task |
| PUT/PATCH | `/api/tasks/{id}` | Update task details |
| PATCH | `/api/tasks/{id}/status` | Update task status specifically |
| DELETE | `/api/tasks/{id}` | Remove a task (Soft delete) |
