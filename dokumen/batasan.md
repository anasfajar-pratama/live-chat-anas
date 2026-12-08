# allowed broadcast teknologi
- laravel reverb
- laravel websocket
- Soketi
- Pusher
- Redis Pub/Sub
- Ratchet
- Socket.IO bridge
- Other equivalent solution

# Mandatory Stack
- PHP 8.2+
- Laravel 11 or Latest stable version
- MySql/postgre/sqLite
- Rest API Architecture
- Git version control

# Minimum Features
- create user API
- create room API
- Send MEssage API
- retrieve room messages API
- Realtime broadcasting
- Multiple clients can receive broadcasted event

# Suggest API Endpoint
- api/user : create user,list user, 
- api/rooms : create room, list room, 
- api/message : send message, 
- api/rooms/{id}/messages : get room message,
- ws/chat/{roomId} : Realtime room subscription

# realtime / websocket testing
- candidate must demonstrate realtime brodcasting functionality
- multiple clients should connect simultaneously
- message sent from one client must be received instanly by other connected client 
- screenshot or recording must be included in teh documentation pdf

# accepted websocket testing methods
- postman websocket client
- simple HTML/Javascript frontend
- vue or react frontend
- wscat CLI tool
- laravel echo client
- other equivalent methods

# Recommended Architecture
- Candidates are encouraged to use laravel events and broadcasting properly instead of manually handling raw websockets communication. using laravel Reverb, events, Broadcasting, and Queues is considered a plus.

# Deliverables
- Github/Gitlab/BitBUcket repository
- Documentation PDF
- Postman or insomnia collection
- Database Export if necesary
- Deployment/demo URL (optional)

# Documentation PDF Requirements
- Project overview and architecture explanation
- Installation and setup guide
- Environment configuration
- Database migration instruction
- Broadcasting /Websocket Setup
- API documentation with request and response examples
- Database schema explanation
- Realtime testing screenshots
- Assumptions and future improvements

# evaluation Criteria
- code structure and architecture - 25%
- API design quality - 20%
- Realtime implementation - 25%
- Validation & Error Handling - 10 %
- Documentation quality - 15%
- Git Usage & organization - 5%

# Bonus Point
- Docker Setup
- JWT/Sanctum authentication
- Queue implementation
- Unit or feature testing
- CI/CD pipeline
- Cloud/VPS deployment
- Frontend demo page
- Typing indicators
- Presence or online status

