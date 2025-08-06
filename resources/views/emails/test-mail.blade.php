<!-- resources\views\emails\test-mail.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Notification</title>
</head>
<body>
    <h2>Hello, {{ $data['name'] }}!</h2>
    <p>{{ $data['message'] }}</p>
    <p>Best Regards,<br> Your App Name</p>
</body>
</html>
