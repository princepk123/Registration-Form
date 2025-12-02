## Online Application / Registration Form

This is a simple web application that demonstrates an online application / registration form built with **HTML**, **CSS**, **JavaScript**, **jQuery**, and **PHP**.

The form collects user details, validates input on the client side using JavaScript and jQuery, sends the data to a PHP script, and displays the submitted information in a formatted layout.

---

### 1. Features

- **Modern UI**: Responsive, card-style layout with basic styling in `styles.css`.
- **Client-side validation** (JavaScript + jQuery):
  - Required fields (name, email, phone, DOB, gender, course, address, terms).
  - Basic email and phone format checks.
- **Server-side processing** (PHP):
  - Validates all required inputs again.
  - Safely displays submitted data with formatting.
- **Clear feedback**:
  - Shows errors if fields are missing.
  - Shows a clean, formatted summary on successful submission.

---

### 2. File Overview

- **`index.php`**: Main page with the HTML registration form.
- **`styles.css`**: Styling for the form and result display.
- **`script.js`**: JavaScript + jQuery validation and interactivity.
- **`process.php`**: PHP script that processes the POST request and prints the formatted result.

---

### 3. Running Locally with XAMPP

1. **Install XAMPP** if you have not already, and start **Apache**.
2. Copy this project folder into your XAMPP `htdocs` directory, for example:
   - On macOS: `/Applications/XAMPP/htdocs/wtca/`
3. Make sure the main file is available as `index.php` in that folder.
4. In your browser, open:
   - `http://localhost/wtca/index.php`
5. Fill in the form and click **Submit Application**:
   - If validation fails, you will see inline error messages.
   - On success, PHP (`process.php`) will display your data in a formatted summary.

---

### 4. Hosting on GitHub

> Important: GitHub Pages **does not run PHP**. PHP is executed only on a server with PHP enabled (like XAMPP, a hosting provider, etc.).

For your assignment, you can:

- Host the **project code** on GitHub (so your instructor can view the HTML/CSS/JS/PHP files).
- Run the application **locally** using XAMPP to show the full PHP functionality.

Steps:

1. In this project folder, initialize a Git repository (from the terminal):

   ```bash
   cd /Users/prince/wtca
   git init
   git add .
   git commit -m "Initial commit - online registration form"
   ```

2. Create a new empty repository on GitHub (for example: `online-registration-form`).
3. Add the GitHub remote and push:

   ```bash
   git remote add origin https://github.com/<your-username>/online-registration-form.git
   git branch -M main
   git push -u origin main
   ```

4. Share the **GitHub repository URL** with your instructor as required.

If your instructor specifically asks for GitHub Pages:

- You can still enable GitHub Pages for the repo so that the HTML/CSS/JS are visible online, but the **PHP parts will not execute** there.
- The PHP behavior must be demonstrated using a local server such as XAMPP (or another PHP-capable host).

---

### 5. How It Works (High Level)

- User opens `index.php` in the browser.
- JavaScript + jQuery validate the form before submission.
- On success, the form posts data via `POST` to `process.php`.
- `process.php` validates again and prints a styled summary of all submitted fields.


