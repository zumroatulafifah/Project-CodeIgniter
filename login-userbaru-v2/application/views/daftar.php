<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="post" action="<?php echo base_url('Auth/proses_daftar')?>">
Username : <input type="text" name="username"><br/>
Password : <input type="text" name="password"><br/>
Nama : <input type="text" name="nama"><br/>
Tempat Lahir : <input type="text" name="tmplahir"><br/>
Tanggal Lahir: <input type="date" name="tgllahir"><br/>
<button type="submit">Daftar</button>
</form>
</body>
</html>