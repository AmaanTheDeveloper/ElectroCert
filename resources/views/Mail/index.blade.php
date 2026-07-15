<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ElectroCert</title>
</head>
<body style="margin:0;padding:0;background:#F8F5F0;font-family:Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
<tr>
<td align="center">

<table width="700" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.1);">

<tr>
<td style="background:#0F4C5C;padding:35px;text-align:center;color:white;">
<h1 style="margin:0;">ElectroCert</h1>
<p style="margin-top:10px;">Electrical Testing & Certification Platform</p>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#0F4C5C;">
Welcome To ElectroCert
</h2>

<p style="color:#555;line-height:28px;">
{{ $mailmessage }}
</p>

<hr>

<h3 style="color:#0F4C5C;">Account Information</h3>

<p>
<strong>Email:</strong>
{{ $usermail }}
</p>

<p>
<strong>Password:</strong>
{{ $userpassword }}
</p>

<div style="text-align:center;margin-top:35px;">
<a href="{{ url('/login') }}"
style="
background:#D4AF37;
padding:14px 35px;
border-radius:8px;
color:white;
text-decoration:none;
font-weight:bold;
">
Login To Dashboard
</a>
</div>

<p style="margin-top:35px;color:#777;">
Please keep your account information secure and do not share it with anyone.
</p>

</td>
</tr>

<tr>
<td style="background:#F4F4F4;padding:20px;text-align:center;">
© {{ date('Y') }} ElectroCert. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>