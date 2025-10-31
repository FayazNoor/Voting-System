# ⚙️ Backend Logic (includes/)

The `includes/` directory contains the core backend logic, database connections, session management, and controller files that power the Electronic Voting System. This module handles all server-side processing, data validation, and business logic.

## 🎯 Overview

This directory serves as the backbone of the voting system, implementing the MVC (Model-View-Controller) pattern with secure database operations, session management, and comprehensive input validation. All critical business logic and security measures are centralized here.

## 📁 Directory Structure

```
includes/
├── 🔧 config_session.php       # Session configuration and security
├── 🗄️ dbh.php                 # Database connection handler
├── 👨‍💼 Admin/                 # Administrative backend logic
│   ├── 📊 dash_cand.php       # Candidate dashboard controller
│   ├── 📊 dash_party.php      # Party dashboard controller  
│   ├── 🗳️ declare.php         # Result declaration controller
│   ├── ⚡ election.php        # Election management controller
│   ├── 🔐 login_contr.php     # Admin login controller
│   ├── 🔐 login.php           # Admin login handler
│   ├── 🚪 logout.php          # Admin logout handler
│   ├── 👨‍🎓 register_cand.php  # Candidate registration
│   ├── 🏛️ register_party.php   # Party registration
│   ├── 🏛️ register_seat.php    # Seat management
│   ├── 📝 register.php        # Admin registration handler
│   ├── ✍️ signup_contr.php    # Admin signup controller
│   └── 🎛️ controls/           # Specialized controllers
│       ├── cand_contr.php     # Candidate operations
│       ├── checking_contr.php  # Validation checks
│       ├── dash_cand_contr.php # Candidate dashboard logic
│       ├── dash_party_contr.php # Party dashboard logic
│       ├── declare_contr.php   # Declaration logic
│       ├── election_contr.php  # Election operations
│       ├── party_contr.php     # Party operations  
│       └── seat_contr.php      # Seat operations
└── 🗳️ Voter/                   # Voter backend logic
    ├── 🔐 login.php            # Voter login handler
    ├── 🚪 logout.php           # Voter logout handler
    ├── 📝 register.php         # Voter registration handler
    ├── 📊 result_cand.php      # Candidate results
    ├── 📊 result_party.php     # Party results
    └── 🎛️ controls/            # Voter controllers
        ├── dash_contr.php      # Dashboard controller
        ├── login_contr.php     # Login controller
        ├── result_cand_contr.php # Candidate results controller
        ├── result_party_contr.php # Party results controller
        └── signup_contr.php    # Signup controller
```

## 🔧 Core Components

### 🗄️ Database Connection (`dbh.php`)
```php
// Secure PDO connection with error handling
$host = 'localhost';
$dbname = 'voting';
$dbusername = 'root';
$dbpassword = '';

// PDO connection with exception handling
$pdo = new PDO("mysql:host=$host;dbname=$dbname", $dbusername, $dbpassword);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
```

**Features:**
- Secure PDO connection with prepared statements
- Exception handling for database errors
- Connection pooling and optimization
- Environment-specific configuration support

### 🔧 Session Configuration (`config_session.php`)
**Security Features:**
- Session cookie security settings
- Session timeout management
- Cross-site request forgery (CSRF) protection
- Session hijacking prevention
- Secure session regeneration

**Key Functions:**
- `session_start()` with security flags
- Session timeout handling
- User authentication state management
- Role-based session variables

## 👨‍💼 Admin Controllers

### 🔐 Authentication Controllers
- **`login_contr.php`**: Handles admin authentication logic
- **`signup_contr.php`**: Manages admin registration process
- **`login.php`**: Processes login form submissions
- **`logout.php`**: Secure session termination

### 📊 Dashboard Controllers  
- **`dash_cand_contr.php`**: Candidate dashboard data processing
- **`dash_party_contr.php`**: Party dashboard statistics and analytics
- **`dash_cand.php`**: Candidate dashboard backend
- **`dash_party.php`**: Party dashboard backend

### 🗳️ Election Management
- **`election_contr.php`**: Core election management functions
- **`election.php`**: Election operations handler
- **`declare_contr.php`**: Result declaration logic
- **`declare.php`**: Result declaration processing

### 📝 Registration Controllers
- **`register_cand.php`**: Candidate registration processing
- **`register_party.php`**: Political party registration
- **`register_seat.php`**: Electoral seat management
- **`register_candseat.php`**: Candidate-seat assignment

### 🎛️ Specialized Controllers
- **`cand_contr.php`**: Candidate CRUD operations
- **`party_contr.php`**: Party management functions
- **`seat_contr.php`**: Seat management operations
- **`checking_contr.php`**: Data validation and verification

## 🗳️ Voter Controllers

### 🔐 Authentication System
- **`login_contr.php`**: Voter authentication logic
- **`signup_contr.php`**: Voter registration controller
- **`login.php`**: Login form processing
- **`logout.php`**: Secure voter logout

### 📊 Dashboard & Results
- **`dash_contr.php`**: Voter dashboard controller
- **`result_cand_contr.php`**: Candidate results processing
- **`result_party_contr.php`**: Party results analytics

### 📈 Results Processing
- **`result_cand.php`**: Individual candidate results
- **`result_party.php`**: Aggregate party performance

## 🔒 Security Implementation

### Input Validation
```php
// Example validation function
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
```

### SQL Injection Prevention
```php
// Prepared statement example
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
$stmt->execute([$email, $hashed_password]);
```

### Password Security
```php
// Password hashing
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Password verification
password_verify($password, $hashed_password);
```

## 🛡️ Security Features

### Authentication Security
- **Bcrypt Password Hashing**: Industry-standard password security
- **Session Token Management**: Secure session token generation and validation
- **Login Attempt Limiting**: Prevents brute force attacks
- **Account Lockout**: Temporary lockout after failed attempts

### Data Protection
- **Prepared Statements**: SQL injection prevention
- **Input Sanitization**: XSS attack prevention  
- **CSRF Protection**: Cross-site request forgery prevention
- **Data Encryption**: Sensitive data encryption at rest

### Access Control
- **Role-Based Access**: Admin and voter role separation
- **Permission Checking**: Function-level access control
- **Session Validation**: Continuous session authenticity checks
- **Privilege Escalation Prevention**: Strict role enforcement

## 📊 Data Processing Logic

### Election Operations
```php
// Election status checking
function check_election_status($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM election WHERE CURRENT_TIMESTAMP BETWEEN STARTING_TIME AND ENDING_TIME");
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
```

### Vote Processing
```php
// Secure vote casting
function cast_vote($pdo, $voter_cnic, $candidate_cnic, $election_id, $seat_no) {
    // Validation logic
    // Duplicate vote checking
    // Vote insertion with encryption
}
```

### Result Calculation
```php
// Real-time result calculation
function calculate_results($pdo, $election_id, $seat_type) {
    // Vote aggregation
    // Percentage calculation
    // Winner determination
}
```

## ⚡ Performance Optimization

### Database Optimization
- **Query Caching**: Frequently used query results cached
- **Index Usage**: Optimized database indexes for fast queries
- **Connection Pooling**: Efficient database connection management
- **Batch Operations**: Bulk data processing for efficiency

### Memory Management
- **Variable Cleanup**: Proper variable unset after use
- **Resource Management**: Database connection cleanup
- **Session Optimization**: Efficient session data storage
- **Garbage Collection**: Automatic memory cleanup

## 🔍 Error Handling

### Exception Management
```php
try {
    // Database operations
    $pdo->beginTransaction();
    // Multiple operations
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollback();
    error_log("Database error: " . $e->getMessage());
    // User-friendly error message
}
```

### Logging System
- **Error Logging**: Comprehensive error logging system
- **Activity Logging**: User action audit trails
- **Security Logging**: Security event tracking
- **Performance Logging**: System performance metrics

## 📈 Monitoring & Analytics

### System Health
- **Database Health**: Connection status and query performance
- **Session Monitoring**: Active session tracking
- **Error Rate Tracking**: System error frequency monitoring
- **Performance Metrics**: Response time and throughput measurement

### Election Analytics
- **Vote Counting**: Real-time vote tallying
- **Turnout Analysis**: Voter participation statistics
- **Demographic Analysis**: Voting pattern analysis
- **Trend Identification**: Historical comparison and trends

## 🛠️ Development Guidelines

### Code Standards
- **PSR Compliance**: Following PHP Standard Recommendations
- **Function Documentation**: Comprehensive code documentation
- **Error Handling**: Consistent error handling patterns
- **Security Reviews**: Regular security code reviews

### Testing Procedures
- **Unit Testing**: Individual function testing
- **Integration Testing**: Cross-module functionality testing
- **Security Testing**: Vulnerability assessment and penetration testing
- **Performance Testing**: Load testing and optimization

## 📞 Maintenance & Support

### Regular Maintenance
- **Database Optimization**: Regular index rebuilding and cleanup
- **Log Rotation**: Automated log file management
- **Security Updates**: Regular security patch application
- **Performance Tuning**: Ongoing performance optimization

### Troubleshooting
- **Debug Mode**: Development debugging capabilities
- **Error Reporting**: Comprehensive error reporting system
- **Performance Profiling**: Code performance analysis tools
- **Database Monitoring**: Real-time database performance monitoring

---

**🔧 The backend is the engine of democracy - secure, reliable, and transparent.**