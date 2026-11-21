Part 1: Generate the Lab 7 Application

	1 generate code for all user management use cases UM-01 through UM-10 in the User Management Design Document.

    Use the Application Builder, Test Harness Generator, and Traceability Auditor documents as implementation guidance. Follow the authentication, authorization, session management, password hashing, CSRF protection, and role based access practices in the Authentication Reading Handout.

    Use lab6.zip as the existing Peer Tutoring Hub application to extend. Preserve the Lab 6 three tier architecture and update the application as needed to support user registration, login, logout, profile management, administrator access, and protected tutoring request workflows.

    Return a complete Lab 7 application package with all updated and new files. 

	2 IS6465_Authentication_Reading_Handout_v1.2.pdf, lab6.zip, skillspack.zip, Peer_Tutoring_Hub_User_Management_With_Diagrams.pdf

	3 Lab 6 was important because it added the database integration to the peer tutoring hub application. This made it so the peer tutoring hub will save and retreive tutoring requests. Lab 7 extends the lab 6 content by adding Authentication and Authorization to the application. This looks like adding users to the database and then provisioning user accounts to have access to specific resources on the website (a students view looks different than a teachers view).

	4 The register.php page was created by Google Gemini in accordance to use case UM-01. This use case is for creating new users according to their role (students and users). I verified this use case is functional by creating a student user with the name of Bob John.

Part 2: Set Up the Database

    1 sqlite3 tutoring.db < setup-database.sql
      sqlite3 tutoring.db < migrate-add-user.sql

    2 after entering the database via "sqlite3 tutoring.db" the command ".tables" output all current tables in the database. 

    The output: students           tutoring_requests  users 

    3 
![Submission Proof](images4notes/part2.3.png)

Part 3: Create an Administrator Account

    1 php create-admin.php "Admin" admin@admin.com "___password___"

    2 I received an "Account has been created" message after running script. If I run a select * from users; statement, the first line output is: 
        1|Admin|admin@admin.com|$2y$10$.ViIxJm6TpzrVbKeoF3youK6hHakAbYD1z4Nm8Fqq7WaOnHlqFTIu|Administrator|Active|2026-11-18 23:36:20
    Which confirms that the Admin user was succesffully added to the user table of the database.

    3 admin@admin.com

    4 Administrator

Part 4: Run the Application

    1 https://zany-memory-gxrp4g5r4r75hwvv6-8000.app.github.dev/php/login.php
     
    2 After running the command "php -S 0.0.0.0:8000" the github app immediately had a pop up asking if I wanted to launch the url in a new tab. I clicked accept and was taken to a new chrome tab with the test web application.

    3 When I first opened the development server URL, I was immediately redirected to the login.php page which has the option to input current credentials or to register for a new account.


Part 5: Test the Student Workflow

![Test Flow Table](images4notes/part5.1.png)
![Requests Screenshot](images4notes/part5.2.png)

Part 6: Test the Administrator Workflow

    1 The authentication in this application is the logins created in the user table of the database. When a user is created they put in a username and a password which serve as their credentials for the system. Only people with a user acount are able to view the pages of the web application.

    2 The authorization in this applicaiton is determined by what role each user has. The authorization you have limits the pages that you are able to view and what functions are available on the page. For example a student has different authorization than an administrator because they can only view requests they have submitted (not of other students). Also, only users with an administrator role are able to see the full list of users utilizing the web applicaiton.

    3 An administrator is able to see all requests made by any student as well as all of the user accounts on the web application. A student has less access than an administrator because they can NOT see the full list of users on the application and they can only review tutoring requests they have created.

    4 The biggest function that should be limited to administrators is viewing user accounts, especially updating a users account. This includes the manage-users.php and manage-user.php pages.

    5 If an administrator tries to view a protected page (like manage-users.php) after logging out of the system, they ar immeditately redirected back to the login.php. This is exactly how we want the web applicaiton to work because it is only allowing confirmed authroized users to view protected pages.


![Requests Screenshot](images4notes/part6.6.png)

Part 7: Trace Registration and Login

    Student registration workflow
    1 php/register.php
    2 php/register.php
    3 includes/auth.php is the file that the4 csrfToken() function is used to generate the CSRF token and then the verifyCsrfToken() function verifies.
    4 services/userService.php & includes/userValidation.php
    5 services/userService.php file using the password_hash($password, PASSWORD_DEFAULT) function.
    6 USER: repositories/userPDO.php STUDENT: repositories/studentPDO.php using the insertUser() and insertLinkedStudent() functions.
    7 both USERS table and STUDENTS table recieves records when a student registers.
    
    User login workflow
    1 php/login.php
    2 php/login.php
    3 repositories/userPDO.php
    4 In the services/userService.php file using the password_verify() function inside of the authenticateUser() function
    5 Four major actions occur. Regeneration of the session ID, clearing previous session data, user attributes are stored in session, and a new CSRF token is generated or refreshed.
    6 This prevents session fixation which is where an attacker generates a session ID, forces a user to use it, then hijacks the session later. If a new session is created after login then this attack is prevented.
    7 It does this by checking the role of the user inside of the database. Done via requireLogin() and findUserById() functions and evaluating if $user['role'] === 'student' or 'administrator'.
    
    The primary reason password hashing and verification should occur in the application layer is to maintain a clean seperation of concerns. First, it ensures that the code is easier to maintain because the presentation layer focuses on page design and structure while the appliation layer can focus on functions. Second, it helps ensure more secure operations. Seperating the the password hashing to the application layer decreases the chances of raw inputs, password hashes, and database connection objects from being unintentionally exposed.
    


Part 8: Run the Automated Tests

    validation-tests.php
    Ouput: <p>Valid time: PASS</p><p>Missing time: PASS</p><p>Altered value: PASS</p><p>Multiple valid topics: PASS</p><p>Missing topics: PASS</p><p>Altered topic: PASS</p><p>Minimum length: PASS</p><p>Maximum length: PASS</p><p>Too short: PASS</p><p>Too long

    Results: PASS

    1 No test failed
    2 N/A
    3 Due to all passing tests, further investigation not required.
    


    user-management-test.php
    Output:== UM-01 Create User Account ==
    PASS: UM-01-T01 Student registration creates an Active Student user
    PASS: UM-01-T02 Only a password hash is stored (not plaintext)
    PASS: UM-01-T03 Student account is linked to a students row (user_id FK)
    PASS: UM-01-T04 Tutor registration creates an Active Tutor user
    PASS: UM-01-T05 Tutor registration creates no students row
    PASS: UM-01-T06 Duplicate email is rejected
    PASS: UM-01-T07 Duplicate email is rejected regardless of case/whitespace
    PASS: UM-01-T08 Duplicate attempts add no users
    PASS: UM-01-T09 Registering as Administrator is denied
    PASS: UM-01-T10 Denied Administrator registration changes nothing
    PASS: UM-01-T11 Missing role is a validation error
    PASS: UM-01-T12 Unknown role is a validation error
    PASS: UM-01-T13 Password/confirmation mismatch is rejected
    PASS: UM-01-T14 Password shorter than 8 characters is rejected
    PASS: UM-01-T15 Invalid email is rejected
    PASS: UM-01-T16 Blank name is rejected
    PASS: UM-01-T17 Rejected registrations leave no user row
    PASS: UM-01-T18 Quotes and markup in the name are stored verbatim (encoded only on output)
    PASS: UM-01-T19 Registering adopts an existing unlinked student row and keeps its requests
    PASS: UM-01-T20 Failure after the user insert rolls back (no partial write)
    == UM-02 View Own Account ==
    PASS: UM-02-T01 Own profile shows name, email, role and status
    PASS: UM-02-T02 Profile data never includes the password hash
    PASS: UM-02-T03 Each user sees only their own record
    PASS: UM-02-T04 A Student cannot open another user's account
    PASS: UM-02-T05 Unknown/expired identity is denied
    PASS: UM-02-T06 Missing identity is denied
    == UM-03 View and Search User Accounts ==
    PASS: UM-03-T01 Admin with no criteria sees all accounts
    PASS: UM-03-T02 Search by name fragment returns matching account
    PASS: UM-03-T03 Search by email fragment returns matching account
    PASS: UM-03-T04 Role filter returns only that role (Taylor, Sam)
    PASS: UM-03-T05 Status filter with no matches returns an empty list
    PASS: UM-03-T06 Combined search+role+status filters (Alex, Jordan, Maria)
    PASS: UM-03-T07 No matches returns an empty result
    PASS: UM-03-T08 A literal % does not act as a wildcard
    PASS: UM-03-T09 SQL injection text is treated as data
    PASS: UM-03-T10 Student cannot search accounts (unauthorized denied)
    PASS: UM-03-T10 Tutor cannot search accounts (unauthorized denied)
    PASS: UM-03-T11 Invalid role filter is rejected
    PASS: UM-03-T12 Search results never include password hashes
    PASS: UM-03-T13 Account details include the related request count
    PASS: UM-03-T14 Unknown account id is Not Found
    == UM-04 Update Own Account ==
    PASS: UM-04-T01 Name and email update succeeds (email normalized)
    PASS: UM-04-T02 The linked students row is kept in step
    PASS: UM-04-T03 No other account changed
    PASS: UM-04-T04 Role modification through the profile is denied
    PASS: UM-04-T05 Role is unchanged after the denied attempt
    PASS: UM-04-T06 Status modification through the profile is denied
    PASS: UM-04-T07 Duplicate email is rejected and nothing changes
    PASS: UM-04-T08 Invalid email is rejected
    PASS: UM-04-T09 Blank name is rejected
    PASS: UM-04-T10 Re-saving your own current email is not a duplicate
    PASS: UM-04-T11 Update without a valid identity is denied
    == UM-05 Change Password ==
    PASS: UM-05-T01 Correct current password and valid new password succeeds
    PASS: UM-05-T02 The new password works for login
    PASS: UM-05-T03 The old password no longer works
    PASS: UM-05-T04 A new hash (not plaintext) is stored
    PASS: UM-05-T05 Incorrect current password is rejected, hash unchanged
    PASS: UM-05-T06 New/confirm mismatch is rejected, hash unchanged
    PASS: UM-05-T07 A too-short new password is rejected
    PASS: UM-05-T08 Another user's password is unaffected
    == UM-06 Update User Role ==
    PASS: UM-06-T01 Admin changes Tutor to Student (and a students row exists)
    PASS: UM-06-T02 Admin changes Student back to Tutor (students row and history retained)
    PASS: UM-06-T03 A Student cannot change a role (unauthorized change denied)
    PASS: UM-06-T04 A Student cannot promote themselves
    PASS: UM-06-T05 A Tutor cannot promote themselves
    PASS: UM-06-T06 Denied attempts changed no roles
    PASS: UM-06-T07 An unconfirmed change is not applied
    PASS: UM-06-T08 An unknown role value is rejected
    PASS: UM-06-T09 Setting the role it already has is a prohibited no-op
    PASS: UM-06-T10 The last active administrator cannot be demoted
    PASS: UM-06-T11 Unknown account is Not Found
    PASS: UM-06-T12 Admin can promote a user to Administrator
    PASS: UM-06-T13 With two active administrators one may be demoted
    PASS: UM-06-T14 An inactive actor is denied (fresh status check)
    == UM-07 Activate or Deactivate Account ==
    PASS: UM-07-T01 Admin deactivates an account
    PASS: UM-07-T02 An inactive user cannot log in
    PASS: UM-07-T03 An inactive user's existing identity is refused by the services
    PASS: UM-07-T04 Reactivation restores login
    PASS: UM-07-T05 A non-administrator cannot change status
    PASS: UM-07-T06 Activating an Active account is an invalid transition
    PASS: UM-07-T07 An unknown status value is rejected
    PASS: UM-07-T08 An unconfirmed status change is not applied
    PASS: UM-07-T09 The last active administrator cannot be deactivated
    PASS: UM-07-T10 Unknown account is Not Found
    == UM-08 Delete User Account ==
    PASS: UM-08-T01 Deletion is blocked when the account has tutoring requests
    PASS: UM-08-T02 Blocked deletion removes no user, student or request rows
    PASS: UM-08-T03 An unconfirmed (cancelled) deletion changes nothing
    PASS: UM-08-T04 A non-administrator cannot delete accounts
    PASS: UM-08-T05 An administrator cannot delete their own account
    PASS: UM-08-T06 An account with no related requests can be deleted
    PASS: UM-08-T07 The empty students row goes with it; no requests are removed
    PASS: UM-08-T08 A Tutor account with no records can be deleted
    PASS: UM-08-T09 Unrelated accounts are unchanged
    PASS: UM-08-T10 Deleting an unknown account is Not Found
    PASS: UM-08-T11 An inactive administrator cannot act, so cannot delete the last active admin
    PASS: UM-08-T12 A second administrator can be deleted while another active one remains
    PASS: UM-08-T13 Foreign key prevents orphaning students.user_id
    == UM-09 Log In (credential verification) ==
    PASS: UM-09-T01 Valid credentials return the account
    PASS: UM-09-T02 The returned account has no password hash
    PASS: UM-09-T03 Wrong password is rejected
    PASS: UM-09-T04 Unknown email is rejected
    PASS: UM-09-T05 Email matching ignores case and whitespace
    PASS: UM-09-T06 Inactive account cannot log in even with the right password
    PASS: UM-09-T07 SQL injection in credentials does not authenticate
    PASS: UM-09-T08 An empty password is rejected
    PASS: UM-09-T09 A weaker legacy hash is upgraded after a successful login

    Results: 106 passed, 0 failed

    1 No test failed
    2 N/A
    3 Due to all passing tests, further investigation not required.

    integration-tests.php
    Output:PASS: UC01 create and Open
    PASS: Lab 4 checkbox values preserved
    PASS: Duplicate email reuses student
    PASS: UC02 course and status filter
    PASS: Invalid reason rejected
    PASS: Invalid submission writes nothing
    PASS: Edit Open request
    PASS: Updated reason persisted
    PASS: Cancel Open request
    PASS: Cancelled row retained
    PASS: Second cancellation rejected
    PASS: Unrelated request unchanged
    PASS: FK enforced
    PASS: UC02 empty filter result

    Results: 14 passed, 0 failed
   
    1 No test failed
    2 N/A
    3 Due to all passing tests, further investigation not required.



Part 9: Use the AI Skills Pack Process

    Appliction Builder

    PROMPT: Explain how a student registration request moves from register.php through authentication checks, PHP services, repositories, PDO, and SQLite in the Peer Tutoring Hub application. Identify the responsibility of each file or layer.

    RESPONSE:
        Step-by-Step Registration Workflow
        Browser & Entry Point (lab7/php/register.php)

        Role: Presentation / Self-Processing Script

        Action: The browser sends an HTTP POST request with the student's registration details (name, email, password, etc.) back to register.php (which also handles the initial GET request to display the form). It collects user input and passes it into the application workflow.

        Authentication & Security Checks (lab7/includes/auth.php)

        Role: Security Middleware

        Action: Before processing the data, the application checks security tokens—specifically validating the CSRF (Cross-Site Request Forgery) token to ensure the request originated from the legitimate form and not an external malicious site.

        Validation & Business Logic (lab7/includes/userValidation.php & lab7/services/userService.php)

        Role: Validation & Service Layer

        Action:

        userValidation.php checks inputs for structural correctness (e.g., valid email format, matching passwords, required fields).

        userService.php executes core business rules. It checks if the email already exists, and if valid, securely hashes the plain-text password using PHP’s password_hash() function so raw passwords are never stored.

        Repositories (lab7/repositories/userPDO.php & lab7/repositories/studentPDO.php)

        Role: Data Access Layer

        Action: These repository files translate the business data into database operations.

        userPDO.php handles database queries related to core user accounts (saving credentials, emails, and roles).

        studentPDO.php manages student-specific attributes and links them to the newly created user record.

        PDO & SQLite Database (users and students tables)

        Role: Persistence Layer

        Action: PDO (PHP Data Objects) uses secure, parameterized prepared statements to execute SQL commands against the file-based SQLite database, safely persisting the new records into the users and students tables.
    --    
    
    1) One of the true statements the AI pointed out is that the invludes/userValidation.php page checks the correcteness of the input for the registration page. Ensuring that everything submitted makes sense in the context of the application business rules. For example there is a line of code "function selfRegistrationRoles() { return ['Student', 'Tutor']; } " which ensures that someone self registering for the course could not register as an Administrator even if they bypasses the forms input validation.



    Traceability Auiditor
    
    PROMPT: Trace the requirement “a student can register, log in, create a tutoring request, and log out” through the presentation pages, authentication code, services, repositories, SQLite tables, and automated tests in this project.

    RESPONSE:
        Here is a complete, end-to-end trace of the requirement—"a student can register, log in, create a tutoring request, and log out"—mapped across every layer of the Peer Tutoring Hub application architecture.

        1. Student Registration Workflow
        Presentation Page: lab7/php/register.php renders the registration form view and receives the initial HTTP POST submission containing the student's name, email, and password.

        Authentication Code: lab7/includes/auth.php validates the incoming CSRF token to protect against cross-site request forgery attacks.

        Services: lab7/services/userService.php (along with userValidation.php) validates input formatting, checks for duplicate email addresses, and securely hashes the plain-text password using password_hash().

        Repositories: lab7/repositories/userPDO.php and lab7/repositories/studentPDO.php execute SQL commands to insert the core user credentials and student-specific attributes.

        SQLite Tables: Persisted into the users and students tables.

        Automated Tests: Covered by PHPUnit tests in the tests/ directory (e.g., verifying user creation and duplicate email rejections).

        2. User Login Workflow
        Presentation Page: lab7/php/login.php renders the login form and captures the user's submitted email and password via HTTP POST.

        Authentication Code: lab7/includes/auth.php verifies CSRF protection, starts a secure session, and executes session_regenerate_id(true) to prevent session fixation.

        Services: lab7/services/userService.php calls authenticateUser(), using password_verify() to match the submitted password against the stored database hash.

        Repositories: lab7/repositories/userPDO.php retrieves the user record and password hash by email using parameterized queries (findUserWithHashByEmail()).

        SQLite Tables: Reads from the users table.

        Automated Tests: Tested via authentication test suites confirming valid login success, invalid password rejection, and proper session initialization.

        3. Creating a Tutoring Request Workflow
        Presentation Page: lab7/php/create_request.php (or the corresponding request submission view) displays the form for entering subject details, description, and preferred times, then handles the form submission.

        Authentication Code: lab7/includes/auth.php invokes access control checks like requireLogin() and requireStudent() to ensure only authenticated students can create requests.

        Services: lab7/services/requestService.php validates request inputs (e.g., ensuring required fields are non-empty and subjects are valid).

        Repositories: lab7/repositories/requestPDO.php encapsulates the SQL insertion logic to link the new tutoring request to the logged-in student's user_id.

        SQLite Tables: Persisted into the requests (or tutoring_requests) table.

        Automated Tests: Validated by service and repository unit tests ensuring requests are correctly associated with students and stored with correct status fields.

        4. User Logout Workflow
        Presentation Page / Endpoint: lab7/php/logout.php serves as the termination endpoint triggered when the user clicks the logout button.

        Authentication Code: lab7/includes/auth.php executes session cleanup functions (clearing $_SESSION = [], destroying session data via session_destroy(), and unsetting the session cookie).

        Services & Repositories: No database interaction or service layer logic is required for logout since session destruction is handled entirely in memory by PHP's session management.

        SQLite Tables: None (state is cleared from the server-side session store).

        Automated Tests: Verified by session test cases ensuring session variables are wiped and protected routes redirect to the login page post-logout.

![Requests Screenshot](images4notes/part9.2.png)

    Test Harness Generator

    PROMPT: Suggest one useful test case for authentication or authorization in the Peer Tutoring Hub application. The test must relate to registration, login, logout, session protection, role based access, password validation, CSRF protection, or account status.

    RESPONSE:
    Here is a practical test case for session protection that you can use in your lab report:

    Test Case: Unauthorized Access to Protected Routes (Session Protection)
    Test Category: Session Protection & Authorization (tests/user-management-tests.php or tests/http-tests.php)

    Objective: Verify that unauthenticated users cannot access protected application pages and are correctly redirected to the login screen.

    Test Steps:

    Clear any active session data to ensure the test runs as a guest user (unauthenticated).

    Attempt to directly access a restricted endpoint or page (such as create_request.php or a student/admin dashboard) via an HTTP GET request.

    Check the HTTP response status code and redirection headers.

    Expected Result:

    The application's authentication checks (via auth.php, such as requireLogin()) detect that $_SESSION['user_id'] is not set.

    The application blocks access to the page and issues a redirect response pointing back to login.php.

    The protected resource content is never rendered to the guest user.

    1) This test case is actually already included in the provided test files, specifically the tests/http-tests.php file.

    2) To test this manually, you simply need to start from the login page, modify the url by deleting login.php and typing in the another protected page such as manage-users.php and see if the application takes you there. In this case, it blocks that attempt and navigates you back to the login.php page.

    3) This is an appropriate test generated by the AI because we do want to ensure only authorized users are allowed to access specific resources. If any user could access the tutoring hub without logging in this could jeopordize the security of the web application.

    Skills Pack Reflection

    1) The AI is incredibly helpful when tracing back the rules being tested to the code that is actually performing the function. For example after running the user-management-tests.php file and seeing all of the parameters it was checking, I could ask the AI to point out where in the application the function was written and being checked for. I will say however, it is critical to be strict with the AI in the context you give it. There was a prompt I ran where I asked it to show the tests that would be used to check for a specific requirement, rather than use tests in the actual project, it made up names of tests that "could" be used in another. The need for human validation or AI suggestions is always necessary.

Part 10: Inspect the Database
   
    OUTPUT:
    1|Admin|admin@admin.com|Administrator|Active|||
    2|Bob John|bob@john.com|Student|Active|2|Bob John|bob@john.com
    3|John Bob|john@bob.com|Tutor|Active|||

    1. The left join in the query ensures that both the user table and the students table are apart of the output. This allows us to see what users are associated with what student account

    2 The user table connects to the students table at the "user_id" column found in both tables. The user_id is a primary key in the user table and a foreign key in the students table. This primary/foreign key relationship connects these tables together.

    3 Account information is stored seperately from student profile information because users have different roles for the web application. Aside from students there are also tutors and administrators who are using the page and they will have different functions. A tutor or admin will never make their own tutoring request (the primary action a student takes) meaning they have no need to be apart of the students table.

    4 An administrator account ma ynot have a matching row in the students table because they have a different role. Students and Administrators are both users of the application, but Administrators don't take on the role of students. Since their primary focus is managing other user accounts and managing all tutoring requests (NOT creating tutoring requests) they have no reason to apart of the students table.

    




