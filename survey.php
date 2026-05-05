<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Survey Form - Survey App</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container survey-container">
    <h2>Survey Form</h2>
    <form action="save_survey.php" method="POST">
      <div class="form-group">
        <label>1. How satisfied are you with our service?</label>
        <div class="radio-group">
          <label class="radio-label"><input type="radio" name="q1" value="Very Satisfied" required> Very Satisfied</label>
          <label class="radio-label"><input type="radio" name="q1" value="Satisfied"> Satisfied</label>
          <label class="radio-label"><input type="radio" name="q1" value="Unsatisfied"> Unsatisfied</label>
        </div>
      </div>

      <div class="form-group">
        <label>2. Would you recommend us?</label>
        <div class="radio-group">
          <label class="radio-label"><input type="radio" name="q2" value="Yes" required> Yes</label>
          <label class="radio-label"><input type="radio" name="q2" value="No"> No</label>
        </div>
      </div>

      <div class="form-group">
        <label for="q3">3. Any comments or suggestions?</label>
        <textarea id="q3" name="q3" rows="4" placeholder="Your feedback here..."></textarea>
      </div>

      <button type="submit">Submit Survey</button>
    </form>
    <div class="text-center" style="margin-top: 15px;">
      <a href="logout.php" class="logout-link">Logout</a>
    </div>
  </div>
</body>
</html>
