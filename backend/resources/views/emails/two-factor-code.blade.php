<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, Helvetica, sans-serif; background:#f4f4f4; padding:40px;">

    <div style="max-width:600px;background:white;padding:30px;margin:auto;border-radius:12px;">

        <h1 style="color:#2563eb;">
            📈 Stock Dashboard
        </h1>

        <h2>Your verification code</h2>

        <p>
            Use the code below to complete your login.
        </p>

        <div
            style="
                font-size:42px;
                font-weight:bold;
                letter-spacing:8px;
                text-align:center;
                margin:35px 0;
                color:#2563eb;
            ">

            {{ $code }}

        </div>

        <p>
            This code expires in <strong>10 minutes</strong>.
        </p>

        <hr>

        <p style="color:#666;">
            If you didn't request this code, simply ignore this email.
        </p>

    </div>

</body>

</html>