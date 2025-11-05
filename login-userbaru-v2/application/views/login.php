<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
</head>
<body>
<form method="post" action="<?php echo base_url('Auth/proses_login')?>">
Username: <input type="text" name="username"><br/>
Password: <input type="text" name="password"><br/>
<button type="submit">Login</button>
</form>
</body>
</html>