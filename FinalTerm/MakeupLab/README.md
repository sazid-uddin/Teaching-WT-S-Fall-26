### Final Term Makeup Lab - Dec 3

> The initial project was copied from Final Term Lab 3. This README only lists the topics newly added during the makeup lab.

#### Topics Covered

#### PDP vs MySQLi
1. Differences
2. Use cases
3. Syntax differences

##### Prepared Statements

1. Preparing SQL queries with `prepare()`
2. Binding user input with `bind_param()`
3. Executing prepared statements with `execute()`
4. Reading query results with `get_result()`
5. Preventing SQL injection by separating queries from user-provided values

##### Password Security

1. Hashing passwords during registration with `password_hash()`
2. Storing the generated password hash in the database
3. Verifying a submitted password with `password_verify()`

##### Database-Backed Login

1. Replacing the dummy user list with a database query
2. Finding a user by email
3. Checking the submitted password against the stored hash
4. Returning the user's role after successful authentication

##### Application Entry Point and Routing

1. Using `index.php` as the project entry point
2. Redirecting authenticated users to a role-specific dashboard
3. Redirecting unauthenticated users to the login page
4. Using `include()` as an alternative to redirects when the project structure should remain hidden from the URL

#### Files

- `project/model/UserModel.php` - prepared statements, password hashing, password verification, and database-backed login
- `project/index.php` - central entry-point router for login and role-specific dashboards
