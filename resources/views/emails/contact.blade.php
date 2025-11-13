<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Pesan Kontak</title>
  </head>
  <body style="font-family: Arial, sans-serif; color:#111;">
    <h2 style="margin:0 0 12px;">Pesan baru dari portfolio</h2>
    <p style="margin:0 0 8px;">Nama: <strong>{{ $name }}</strong></p>
    <p style="margin:0 0 8px;">Email: <strong>{{ $email }}</strong></p>
    <p style="margin:12px 0 6px;">Subjek: <strong>{{ $subjectLine }}</strong></p>
    <hr style="border:none;border-top:1px solid #e5e5e5;margin:12px 0;"/>
    <pre style="white-space:pre-wrap;word-wrap:break-word; font-family: inherit;">{{ $bodyText }}</pre>
  </body>
</html>
