<!DOCTYPE html>
<html>
<head>
    <title>OJT Company Information</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f2f2f2; }
        .container { background: white; padding: 30px; max-width: 400px; border-radius: 8px; border: 1px solid #ddd; }
        h2 { margin-bottom: 20px; color: #333; border-bottom: 2px solid #4a90d9; padding-bottom: 8px; }
        p { margin: 10px 0; color: #555; font-size: 15px; }
        span { color: #222; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>OJT Company Information</h2>
        <p>Company Name: <span>{{ $company }}</span></p>
        <p>City: <span>{{ $city }}</span></p>
        <p>Allowance: <span>{{ $allowance }}</span></p>
    </div>
</body>
</html>