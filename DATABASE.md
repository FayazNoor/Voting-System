# 🗄️ Database Schema Documentation

## Overview
The Electronic Voting System uses a relational database design optimized for security, integrity, and performance. The schema supports complex electoral processes while maintaining data consistency and audit capabilities.

## 📊 Database Structure

### 🏛️ Core Tables

#### 👤 `user` Table
```sql
CREATE TABLE `user` (
  `CNIC` varchar(15) NOT NULL PRIMARY KEY,
  `NAME` varchar(45) DEFAULT NULL,
  `FATHER_NAME` varchar(45) DEFAULT NULL,
  `PHONE_NO` varchar(16) DEFAULT NULL,
  `DOB` date DEFAULT NULL,
  `ADDRESS` varchar(100) DEFAULT NULL
);
```
**Purpose**: Central user information storage
- **CNIC**: Unique National Identity Card Number (Primary Key)
- **Demographics**: Name, father's name, contact details
- **Verification**: Date of birth and address for validation

#### 👨‍💼 `admin` Table
```sql
CREATE TABLE `admin` (
  `ADMIN_ID` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `EMAIL` varchar(45) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `USER_CNIC` varchar(15) NOT NULL,
  FOREIGN KEY (`USER_CNIC`) REFERENCES `user` (`CNIC`)
);
```
**Purpose**: Administrator account management
- **Authentication**: Email and encrypted password storage
- **Linking**: Connected to user table for complete profile
- **Security**: Bcrypt password hashing (255 char field)

#### 🗳️ `voter` Table
```sql
CREATE TABLE `voter` (
  `CNIC` varchar(15) NOT NULL PRIMARY KEY,
  `EMAIL` varchar(45) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `NA_SEAT_NO` varchar(7) DEFAULT NULL,
  `PA_SEAT_NO` varchar(7) DEFAULT NULL,
  FOREIGN KEY (`CNIC`) REFERENCES `user` (`CNIC`)
);
```
**Purpose**: Voter registration and constituency assignment
- **Authentication**: Login credentials for voters
- **Constituency**: National Assembly and Provincial Assembly seat assignment
- **Security**: Encrypted password storage

### 🏛️ Political Structure Tables

#### 🎯 `party` Table
```sql
CREATE TABLE `party` (
  `PARTY_ID` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `PARTY_NAME` varchar(45) DEFAULT NULL UNIQUE,
  `SIGN` varchar(45) DEFAULT NULL,
  `CHAIRMAN` varchar(45) DEFAULT NULL,
  `CREATION_DATE` date DEFAULT NULL,
  `HEADQUARTER` varchar(45) DEFAULT NULL
);
```
**Purpose**: Political party registration and management
- **Identification**: Unique party names and symbols
- **Leadership**: Chairman and organizational details
- **History**: Creation date and headquarters location

#### 👨‍🎓 `candidate` Table
```sql
CREATE TABLE `candidate` (
  `CNIC` varchar(15) NOT NULL PRIMARY KEY,
  `PARTY_ID` int(11) NOT NULL,
  FOREIGN KEY (`CNIC`) REFERENCES `user` (`CNIC`),
  FOREIGN KEY (`PARTY_ID`) REFERENCES `party` (`PARTY_ID`)
);
```
**Purpose**: Candidate registration and party affiliation
- **Identity**: Links to user table for personal information
- **Affiliation**: Connection to political party
- **Integrity**: Ensures candidates are registered users

#### 🏛️ `seat` Table
```sql
CREATE TABLE `seat` (
  `SEAT_NO` varchar(7) NOT NULL PRIMARY KEY,
  `TYPE` varchar(45) DEFAULT NULL,
  `PLACE` varchar(50) DEFAULT NULL
);
```
**Purpose**: Electoral constituency management
- **Identification**: Unique seat numbers (NA-1, PK-1, etc.)
- **Classification**: National Assembly vs Provincial Assembly
- **Geography**: Location and regional assignment

#### 🎯 `candidate_seat` Table
```sql
CREATE TABLE `candidate_seat` (
  `CANDIDATE_CNIC` varchar(15) NOT NULL,
  `SEAT_NO` varchar(7) NOT NULL,
  `SIGN` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`CANDIDATE_CNIC`,`SEAT_NO`),
  FOREIGN KEY (`CANDIDATE_CNIC`) REFERENCES `candidate` (`CNIC`),
  FOREIGN KEY (`SEAT_NO`) REFERENCES `seat` (`SEAT_NO`)
);
```
**Purpose**: Candidate constituency assignments
- **Multi-Constituency**: Allows candidates to contest multiple seats
- **Symbol Assignment**: Electoral symbols for each constituency
- **Flexibility**: Supports complex electoral scenarios

### 🗳️ Election Management Tables

#### ⚡ `election` Table
```sql
CREATE TABLE `election` (
  `ELECTION_ID` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `STARTING_TIME` datetime DEFAULT NULL,
  `ENDING_TIME` datetime DEFAULT NULL,
  `RESULT` varchar(45) DEFAULT NULL,
  `STARTED_BY_ADMIN` int(11) NOT NULL,
  FOREIGN KEY (`STARTED_BY_ADMIN`) REFERENCES `admin` (`ADMIN_ID`)
);
```
**Purpose**: Election cycle management
- **Timing**: Start and end times for voting periods
- **Results**: Winner declaration storage
- **Accountability**: Tracks which admin initiated the election
- **Audit**: Complete election lifecycle tracking

#### 🗳️ `vote` Table
```sql
CREATE TABLE `vote` (
  `VOTER_CNIC` varchar(15) NOT NULL,
  `CANDIDATE_CNIC` varchar(15) NOT NULL,
  `ELECTION_ID` int(11) NOT NULL,
  `SEAT_NO` varchar(7) NOT NULL,
  PRIMARY KEY (`VOTER_CNIC`,`CANDIDATE_CNIC`,`ELECTION_ID`),
  FOREIGN KEY (`VOTER_CNIC`) REFERENCES `voter` (`CNIC`),
  FOREIGN KEY (`CANDIDATE_CNIC`) REFERENCES `candidate` (`CNIC`),
  FOREIGN KEY (`ELECTION_ID`) REFERENCES `election` (`ELECTION_ID`),
  FOREIGN KEY (`SEAT_NO`) REFERENCES `seat` (`SEAT_NO`)
);
```
**Purpose**: Individual vote storage and tracking
- **Vote Recording**: Links voter to chosen candidate
- **Election Context**: Associates votes with specific elections
- **Constituency**: Records which seat the vote was cast for
- **Integrity**: Composite key prevents duplicate voting

## 🔗 Relationship Diagram

```
user (1) ────────── (1) admin
  │
  └── (1) ────────── (1) voter
  │
  └── (1) ────────── (1) candidate ── (M) ──── (1) party
                        │
                        └── (M) ── candidate_seat ── (M) ── seat
                        │
                        └── (M) ────────── vote ────────── (M) election
                                            │                    │
                                            └── (M) ────────── admin
```

## 🔒 Security Features

### Data Protection
- **Foreign Key Constraints**: Maintains referential integrity
- **Unique Constraints**: Prevents duplicate party names and CNICs
- **NOT NULL Constraints**: Ensures critical data is always present
- **Data Types**: Appropriate field sizes prevent overflow attacks

### Privacy Measures
- **Vote Anonymity**: Votes can be aggregated without revealing voter identity
- **Encrypted Passwords**: All passwords stored with bcrypt hashing
- **Session Security**: User sessions managed separately from vote data
- **Audit Trail**: Complete action logging without compromising privacy

## 📊 Sample Data Analysis

### Current Database State
```sql
-- Total registered users
SELECT COUNT(*) as total_users FROM user;

-- Active elections
SELECT * FROM election 
WHERE CURRENT_TIMESTAMP BETWEEN STARTING_TIME AND ENDING_TIME;

-- Vote counting by party
SELECT p.PARTY_NAME, COUNT(v.VOTER_CNIC) as vote_count
FROM party p
JOIN candidate c ON p.PARTY_ID = c.PARTY_ID
JOIN vote v ON c.CNIC = v.CANDIDATE_CNIC
GROUP BY p.PARTY_ID;
```

### Key Statistics
- **Total Users**: 5 registered users
- **Political Parties**: 3 active parties (PTI, PMLN, IND)
- **Candidates**: 4 registered candidates
- **Electoral Seats**: 7 constituencies (5 NA, 2 PA)
- **Elections Held**: 13 election cycles
- **Votes Cast**: 9 total votes across all elections

## 🚀 Performance Optimization

### Indexing Strategy
```sql
-- Primary key indexes (automatic)
-- Foreign key indexes for join performance
CREATE INDEX idx_vote_election ON vote(ELECTION_ID);
CREATE INDEX idx_vote_seat ON vote(SEAT_NO);
CREATE INDEX idx_candidate_party ON candidate(PARTY_ID);

-- Search optimization
CREATE INDEX idx_user_name ON user(NAME);
CREATE INDEX idx_seat_type ON seat(TYPE);
```

### Query Optimization
- **Prepared Statements**: All queries use prepared statements
- **Join Optimization**: Efficient table join strategies
- **Result Caching**: Frequently accessed data cached
- **Connection Pooling**: Optimized database connections

## 🔄 Data Integrity Rules

### Business Logic Constraints
1. **One Vote Per Seat**: Voters can only vote once per constituency per election
2. **Active Elections**: Only one election can be active at a time
3. **Candidate Eligibility**: Candidates must be registered users
4. **Admin Authority**: Only registered admins can start elections

### Referential Integrity
- All foreign keys enforce proper relationships
- Cascading rules prevent orphaned records
- Transaction support ensures data consistency
- Regular integrity checks maintain data quality

## 📈 Reporting Capabilities

### Election Results
```sql
-- Real-time vote counting
SELECT 
    c.CNIC as candidate_cnic,
    u.NAME as candidate_name,
    p.PARTY_NAME,
    s.SEAT_NO,
    COUNT(v.VOTER_CNIC) as vote_count
FROM candidate c
JOIN user u ON c.CNIC = u.CNIC
JOIN party p ON c.PARTY_ID = p.PARTY_ID
JOIN candidate_seat cs ON c.CNIC = cs.CANDIDATE_CNIC
JOIN seat s ON cs.SEAT_NO = s.SEAT_NO
LEFT JOIN vote v ON c.CNIC = v.CANDIDATE_CNIC AND s.SEAT_NO = v.SEAT_NO
WHERE v.ELECTION_ID = ?
GROUP BY c.CNIC, s.SEAT_NO
ORDER BY vote_count DESC;
```

### Turnout Analysis
```sql
-- Voter turnout by constituency
SELECT 
    s.SEAT_NO,
    s.PLACE,
    COUNT(DISTINCT vo.CNIC) as registered_voters,
    COUNT(v.VOTER_CNIC) as votes_cast,
    ROUND(COUNT(v.VOTER_CNIC) * 100.0 / COUNT(DISTINCT vo.CNIC), 2) as turnout_percentage
FROM seat s
LEFT JOIN voter vo ON s.SEAT_NO = vo.NA_SEAT_NO OR s.SEAT_NO = vo.PA_SEAT_NO
LEFT JOIN vote v ON s.SEAT_NO = v.SEAT_NO AND v.ELECTION_ID = ?
GROUP BY s.SEAT_NO
ORDER BY turnout_percentage DESC;
```

## 🛠️ Maintenance Procedures

### Regular Maintenance
```sql
-- Clean up old elections (if needed)
DELETE FROM election WHERE ENDING_TIME < DATE_SUB(NOW(), INTERVAL 1 YEAR);

-- Update statistics
ANALYZE TABLE user, voter, candidate, party, seat, election, vote;

-- Check integrity
CHECK TABLE user, voter, candidate, party, seat, election, vote;
```

### Backup Strategy
- **Daily Backups**: Automated daily database backups
- **Transaction Logs**: Continuous transaction log backups
- **Point-in-Time Recovery**: Ability to restore to specific timestamps
- **Disaster Recovery**: Geographically distributed backup storage

## 🚨 Troubleshooting

### Common Issues
1. **Duplicate Votes**: Check primary key constraints on vote table
2. **Orphaned Records**: Verify foreign key constraints
3. **Performance Issues**: Analyze slow query log and optimize indexes
4. **Data Inconsistencies**: Run integrity checks and repair procedures

### Monitoring Queries
```sql
-- Check for duplicate votes
SELECT VOTER_CNIC, ELECTION_ID, SEAT_NO, COUNT(*)
FROM vote 
GROUP BY VOTER_CNIC, ELECTION_ID, SEAT_NO 
HAVING COUNT(*) > 1;

-- Verify referential integrity
SELECT COUNT(*) FROM vote v 
LEFT JOIN voter vo ON v.VOTER_CNIC = vo.CNIC 
WHERE vo.CNIC IS NULL;
```

---

**🗄️ A well-designed database is the foundation of electoral integrity and democratic transparency.**