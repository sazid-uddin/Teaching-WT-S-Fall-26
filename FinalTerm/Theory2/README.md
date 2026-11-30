### Final Term Theory 2 - Nov 29

#### Topics Covered:
1. Form Validation within MVC
	- Showing error messages
	- Prefilling form fields with previous values
2. Data sanitization
3. Data escaping
4. Cookies
	- Reading cookie values with `$_COOKIE`
	- Creating or updating cookies with `setcookie()`
	- Setting cookie expiry time and path
5. Cookie-based theme switching
	- Switching between light and dark themes
	- Loading a theme stylesheet dynamically
	- Passing the current page through a query parameter
	- Redirecting back to the current page with `header()`

#### Files:

- `project/view/profile.php` - profile form, validation error display, previous values, and the output location relevant to data escaping
- `project/controller/profileUpdateController.php` - receives profile form data and redirects back with errors or previous values
- `project/model/UserModel.php` - validates required fields and email/URL formats
- `project/controller/themeController.php` - toggles the theme cookie and redirects to the current page
- `project/view/assets/css/light.css` - light theme styles
- `project/view/assets/css/dark.css` - dark theme styles
