<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Application / Registration Form</title>
    <link rel="stylesheet" href="styles.css" />
    <!-- jQuery CDN -->
    <script
      src="https://code.jquery.com/jquery-3.7.1.min.js"
      integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
      crossorigin="anonymous"
    ></script>
    <script src="script.js" defer></script>
  </head>
  <body>
    <header class="site-header">
      <h1>Online Application / Registration Form</h1>
      <p>Please fill in your details to complete the application.</p>
    </header>

    <main class="container">
      <form
        id="applicationForm"
        class="card"
        action="process.php"
        method="POST"
        novalidate
      >
        <h2 class="card-title">Applicant Details</h2>

        <div class="form-row">
          <div class="form-group">
            <label for="fullName">Full Name <span class="required">*</span></label>
            <input type="text" id="fullName" name="fullName" />
            <small class="error-message"></small>
          </div>
          <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" id="email" name="email" />
            <small class="error-message"></small>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone">Phone Number <span class="required">*</span></label>
            <input type="tel" id="phone" name="phone" />
            <small class="error-message"></small>
          </div>
          <div class="form-group">
            <label for="dob">Date of Birth <span class="required">*</span></label>
            <input type="date" id="dob" name="dob" />
            <small class="error-message"></small>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Gender <span class="required">*</span></label>
            <div class="inline-options">
              <label>
                <input type="radio" name="gender" value="Male" /> Male
              </label>
              <label>
                <input type="radio" name="gender" value="Female" /> Female
              </label>
              <label>
                <input type="radio" name="gender" value="Other" /> Other
              </label>
            </div>
            <small class="error-message"></small>
          </div>
          <div class="form-group">
            <label for="course">Course / Program <span class="required">*</span></label>
            <select id="course" name="course">
              <option value="">-- Select a course --</option>
              <option value="BSc Computer Science">BSc Computer Science</option>
              <option value="BBA">BBA</option>
              <option value="BCom">BCom</option>
              <option value="BA English">BA English</option>
              <option value="Other">Other</option>
            </select>
            <small class="error-message"></small>
          </div>
        </div>

        <div class="form-group">
          <label for="address">Address <span class="required">*</span></label>
          <textarea
            id="address"
            name="address"
            rows="3"
            placeholder="Street, City, State, ZIP"
          ></textarea>
          <small class="error-message"></small>
        </div>

        <div class="form-group">
          <label for="comments">Additional Information (Optional)</label>
          <textarea
            id="comments"
            name="comments"
            rows="3"
            placeholder="Any other information you want to share"
          ></textarea>
        </div>

        <div class="form-group terms">
          <label>
            <input type="checkbox" id="terms" name="terms" />
            I confirm that the information provided is accurate.
          </label>
          <small class="error-message"></small>
        </div>

        <div class="form-actions">
          <button type="reset" class="btn btn-secondary">Clear</button>
          <button type="submit" class="btn btn-primary">Submit Application</button>
        </div>
      </form>
    </main>

    <footer class="site-footer">
      <p>&copy; <?php echo date('Y'); ?> Online Application Form</p>
    </footer>
  </body>
</html>


