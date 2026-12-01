### Final Term Lab 3 - Dec 1

#### Topics Covered

##### PHP Sessions:

1. Starting a session with `session_start()`
2. Storing login state and user information in `$_SESSION`
3. Checking session data before allowing access to a page
4. Role-based dashboard redirection
    - Student dashboard
    - Employee dashboard
5. Destroying a session with `session_unset()` and `session_destroy()`
6. Redirecting unauthenticated users to the login page

##### Database Connection:

1. Connecting PHP to MySQL using `mysqli`
2. Storing connection settings in a reusable `DBConn` class
3. Handling database connection errors
4. Creating the `users` table
5. Executing an `INSERT` query

##### Registration Feature:

1. Registration form with name, email, role, password, and confirm password fields
2. Reading registration data from `$_POST`
3. Checking the HTTP request method
4. Passing registration data from the controller to the model
5. Inserting a new user into the database
6. Redirecting to the login page after successful registration
7. Redirecting to the registration page when insertion fails

#### Files:

- `project/view/register.php` - user registration form and session-aware redirect logic
- `project/controller/registerController.php` - handles registration requests and result messages
- `project/model/UserModel.php` - inserts registration data into the `users` table
- `project/db/DBConn.php` - creates and returns the MySQL connection
- `project/db/setup.sql` - creates the `users` table and inserts sample users
- `project/controller/loginController.php` - creates the login session and redirects users by role
- `project/view/login.php` - redirects logged-in users to their role-specific dashboard
- `project/view/dashboard.php` - displays session data and protects the dashboard
- `project/view/student/dashboard.php` - student-only dashboard
- `project/view/employee/dashboard.php` - employee-only dashboard
- `project/controller/logoutController.php` - clears and destroys the current session
