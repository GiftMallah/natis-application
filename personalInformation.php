<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Personal Information</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="container">
    <div class="left">
      <img src="images/bg.png" alt="Background" />
    </div>
    <div class="right">
      <h2>Personal Information</h2>
      <p class="description">
        Your information is required for identification and verification purposes.
        Please check spelling and ensure all information is correct before proceeding.
      </p>
      <form id="infoForm">
        <label>Surname:</label>
        <input type="text" name="surname" value="JOHN" required />

        <label>First Name:</label>
        <input type="text" name="firstname" required />

        <label>ID Number:</label>
        <input type="text" name="idnumber" required />

        <label>Licence Code:</label>
        <input type="text" name="licencecode" required />

        <label>Booking Receipt Number:</label>
        <input type="text" name="receipt" required />

        <button type="submit">NEXT</button>
      </form>
    </div>
  </div>
  <script src="script.js"></script>
</body>
</html>
