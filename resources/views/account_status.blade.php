<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Account Status Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 600px;
            background-color: #ffffff;
            margin: 30px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        p {
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .status {
            font-weight: bold;
            color: #27ae60; /* green for approved */
        }
        .status.rejected {
            color: #c0392b; /* red for rejected */
        }
        .status.pending {
            color: #f39c12; /* orange for pending */
        }
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: #fff !important;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .footer {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Dear {{ $fullname }},</h2>

        @if($status == 'approved')
            <p>We are pleased to inform you that your account registration with the <strong>Barangay Tubod System</strong> has been <span class="status">approved</span>. You are now authorized to access the system and utilize its services. To begin, please proceed to log in using your registered credentials.</p>
          
        @elseif($status == 'rejected')
            <p>We regret to inform you that your account registration with the <strong>Barangay Tubod System</strong> has been <span class="status rejected">rejected</span>. This may be due to incomplete or invalid information submitted during registration. Kindly review your application or contact our administration office for further assistance.</p>
        @else
            <p>Your account registration with the <strong>Barangay Tubod System</strong> is currently <span class="status pending">under review</span>. Our administration team is evaluating your application, and you will receive a notification once a decision has been made. We appreciate your patience during this process.</p>
        @endif

        <p>Thank you for your interest in our services and for your cooperation. Should you have any inquiries, please do not hesitate to contact our office.</p>

        <p>Sincerely,<br>
        <strong>Barangay Tubod System</strong></p>

        <p class="footer">This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>
