<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Online Application Form</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Application Form</h2>

<form action="submit.php" method="POST">

<label>Full Name</label>

<input type="text" name="full_name" required>

<label>Email Address</label>

<input type="email" name="email" required>

<label>Phone Number</label>

<input type="text" name="phone" required>

<label>Gender</label>

<select name="gender">

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

<label>Course Applying For</label>

<input type="text" name="course">

<label>Address</label>

<textarea name="address"></textarea>

<input type="submit" value="Submit Application">

</form>

</div>

</body>

</html>