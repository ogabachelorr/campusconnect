# CAMPUSCONNECT TEST PLAN AND PROCEDURE

## 1.0 INTRODUCTION

### 1.1 Goals and Objectives
- Verify all user authentication and authorization functions work correctly
- Ensure notice creation, viewing, and notification systems operate as expected
- Validate email delivery and AI integration features
- Confirm data integrity and security measures
- Test system performance under normal and stress conditions

### 1.2 Statement of Scope

**Features to be Tested:**
- User authentication (login/logout) for all roles (Admin, Lecturer, Student)
- Role-based access control and dashboard functionality
- Notice creation, editing, and viewing with search/filter/pagination
- Notification system (create, read, mark as read)
- Email notification delivery
- AI-powered notice improvement and categorization
- Database operations (CRUD operations)
- Session management
- UI/UX responsiveness

**Features NOT to be Tested:**
- Third-party library internals (PHPMailer, OpenAI API)
- XAMPP server configuration
- Browser compatibility beyond Chrome/Firefox/Edge
- Mobile app functionality (web-only)

### 1.3 Major Constraints
- Testing limited to XAMPP/Windows environment
- Email testing requires valid SMTP credentials
- AI testing requires OpenAI API key and credits
- Limited to PHP 8.2.12 and MySQL database
- Testing performed on localhost only

---

## 2.0 TEST PLAN

### 2.1 Software to be Tested
**CampusConnect v1.0** - Campus Notice Management System
- All PHP files in: `/dashboard`, `/notices`, `/notification`, `/campusconnect`
- Database: `campusconnect` (MySQL)
- Configuration files: `/config/db.php`, `/config/email_config.php`, `/config/ai_config.php`

**Exclusions:**
- CSS styling files (visual testing only)
- JavaScript files (functional testing only)

### 2.2 Testing Strategy

#### 2.2.1 Unit Testing
**Components to Test:**
- Authentication functions (login validation, session creation)
- Database connection and query functions
- Email sending functions
- AI API integration functions
- Notification creation and retrieval
- User role validation

**Criteria:**
- Each function tested independently with mock data
- Boundary value analysis for input validation
- Error handling verification

#### 2.2.2 Integration Testing
**Integration Order:**
1. Database + Authentication
2. Authentication + Session Management
3. Notice Creation + Notification System
4. Notification + Email System
5. Notice Creation + AI Module
6. Complete workflow integration

**Focus Areas:**
- Data flow between modules
- Session persistence across pages
- Database transaction integrity

#### 2.2.3 Validation Testing
**Validation Order:**
1. User login and role-based access
2. Notice CRUD operations
3. Notification workflow
4. Email delivery
5. Search and filter functionality
6. AI feature accuracy

**Acceptance Criteria:**
- All user stories completed successfully
- No critical or high-priority bugs
- Performance within acceptable limits

#### 2.2.4 High-Order Testing
**System Testing Types:**
- Security testing (SQL injection, XSS, session hijacking)
- Performance testing (concurrent users, database load)
- Usability testing (UI/UX evaluation)
- Compatibility testing (browser testing)

### 2.3 Testing Resources and Staffing
**Roles:**
- Test Lead: 1 person
- Testers: 2-3 people
- Developer Support: 1 person

**Test Accounts:**
- Admin: admin@test.com / password
- Lecturer: lecturer@test.com / password
- Student: student@test.com / password

### 2.4 Test Work Products
- Test Plan Document (this document)
- Test Case Specifications
- Test Execution Logs
- Bug Reports
- Test Summary Report
- Performance Test Results

### 2.5 Test Record Keeping
**Storage:**
- Test logs: `/tests/logs/`
- Bug reports: Issue tracking system
- Test results: Excel spreadsheet
- Screenshots: `/tests/screenshots/`

**Retention:** 6 months after project completion

### 2.6 Test Metrics
- **Test Coverage:** % of features tested
- **Defect Density:** Bugs per module
- **Pass Rate:** % of test cases passed
- **Defect Resolution Time:** Average time to fix bugs
- **Test Execution Time:** Time per test cycle

### 2.7 Testing Tools and Environment
**Tools:**
- Browser: Chrome, Firefox, Edge
- Database: phpMyAdmin
- API Testing: Postman (for AI/Email APIs)
- Performance: Apache JMeter
- Bug Tracking: Excel/GitHub Issues

**Environment:**
- OS: Windows 10/11
- Server: XAMPP (Apache 2.4.58, PHP 8.2.12, MySQL)
- Database: campusconnect
- URL: http://localhost/CAMPUSCONNECT_PROJECT/

### 2.8 Test Schedule
**Week 1:** Unit Testing
**Week 2:** Integration Testing
**Week 3:** Validation Testing
**Week 4:** System Testing & Bug Fixes
**Week 5:** Regression Testing & Final Report

---

## 3.0 TEST PROCEDURE

### 3.1 Software to be Tested
Same as Section 2.1

### 3.2 Testing Procedure

#### 3.2.1 Unit Test Cases

**Component: Authentication (login.php)**

**Test Case 1.1: Valid Login**
- Input: Valid email and password
- Expected: Redirect to role-specific dashboard, session created
- Pass/Fail: ___

**Test Case 1.2: Invalid Credentials**
- Input: Wrong email or password
- Expected: Error message displayed, no session created
- Pass/Fail: ___

**Test Case 1.3: Inactive Account**
- Input: Valid credentials, status='inactive'
- Expected: Login denied with message
- Pass/Fail: ___

**Component: Notice Creation (create.php)**

**Test Case 2.1: Create Valid Notice**
- Input: Title, content, category, department, course
- Expected: Notice saved, notifications created, emails sent
- Pass/Fail: ___

**Test Case 2.2: Empty Title/Content**
- Input: Missing required fields
- Expected: Error message, notice not created
- Pass/Fail: ___

**Component: Notification System**

**Test Case 3.1: Mark Notification as Read**
- Input: notification_id, user_id
- Expected: is_read=1, badge count decreases
- Pass/Fail: ___

**Test Case 3.2: Fetch Unread Count**
- Input: user_id
- Expected: Correct count of unread notifications
- Pass/Fail: ___

#### 3.2.2 Integration Testing

**Test Case INT-1: Login to Dashboard Flow**
1. Login as student
2. Verify redirect to student dashboard
3. Check notification badge displays
4. Verify session persists across pages
- Expected: Seamless flow, correct data displayed
- Pass/Fail: ___

**Test Case INT-2: Notice Creation to Email Flow**
1. Login as lecturer
2. Create notice with target students
3. Verify notice saved in database
4. Check notifications created for students
5. Verify emails sent
- Expected: Complete workflow executes successfully
- Pass/Fail: ___

**Test Case INT-3: Search and Filter Integration**
1. Create multiple notices with different categories
2. Use search functionality
3. Apply category filter
4. Test pagination
- Expected: Correct results displayed, pagination works
- Pass/Fail: ___

#### 3.2.3 Validation Testing

**Test Case VAL-1: User Role Access Control**
- Procedure: Attempt to access admin pages as student
- Expected: Redirect to login or access denied
- Pass/Fail Criterion: No unauthorized access allowed

**Test Case VAL-2: Notice Visibility**
- Procedure: Create notice for specific department/course
- Expected: Only targeted students receive notifications
- Pass/Fail Criterion: Correct targeting, no data leakage

**Test Case VAL-3: Email Delivery**
- Procedure: Create notice, check student email
- Expected: Email received with correct content and formatting
- Pass/Fail Criterion: Email delivered within 2 minutes

#### 3.2.4 High-Order Testing

**3.2.4.1 Security Testing**

**Test Case SEC-1: SQL Injection**
- Input: `' OR '1'='1` in login fields
- Expected: Input sanitized, login fails
- Pass/Fail: ___

**Test Case SEC-2: XSS Attack**
- Input: `<script>alert('XSS')</script>` in notice content
- Expected: Script tags escaped, not executed
- Pass/Fail: ___

**Test Case SEC-3: Session Hijacking**
- Procedure: Copy session ID, use in different browser
- Expected: Session invalidated or access denied
- Pass/Fail: ___

**3.2.4.2 Performance Testing**

**Test Case PERF-1: Concurrent Users**
- Procedure: Simulate 50 concurrent logins
- Expected: All users login successfully within 5 seconds
- Pass/Fail: ___

**Test Case PERF-2: Database Load**
- Procedure: Create 1000 notices, query with filters
- Expected: Query response time < 2 seconds
- Pass/Fail: ___

**3.2.4.3 Stress Testing**

**Test Case STRESS-1: Maximum Notices**
- Procedure: Create 10,000 notices
- Expected: System remains responsive, no crashes
- Pass/Fail: ___

**3.2.4.4 Usability Testing**

**Test Case USE-1: Navigation**
- Procedure: User completes common tasks without help
- Expected: Intuitive navigation, < 3 clicks to any feature
- Pass/Fail: ___

### 3.3 Testing Resources and Staffing
Same as Section 2.3

### 3.4 Test Work Products
- Completed test case results
- Bug reports with screenshots
- Performance metrics report
- Security audit report

### 3.5 Test Record Keeping and Test Log

**Test Log Format:**
| Date | Tester | Test Case ID | Result | Notes | Bug ID |
|------|--------|--------------|--------|-------|--------|
|      |        |              |        |       |        |

**Log Location:** `/tests/test_log.xlsx`

---

## APPENDIX A: TEST DATA

**Test Users:**
- admin@test.com / password (Admin)
- lecturer@test.com / password (Lecturer)
- student@test.com / password (Student)

**Test Notices:**
- Sample academic notice
- Sample event notice
- Sample examination notice

**Database Backup:** Create before testing, restore after each test cycle

---

## APPENDIX B: BUG SEVERITY LEVELS

- **Critical:** System crash, data loss, security breach
- **High:** Major feature broken, no workaround
- **Medium:** Feature partially broken, workaround exists
- **Low:** Minor UI issue, cosmetic problem

---

**Document Version:** 1.0
**Last Updated:** [Current Date]
**Approved By:** _______________
