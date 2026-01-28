<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .header {
            background: linear-gradient(135deg, #0066cc 0%, #0052a3 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: white;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .footer {
            background-color: #f0f0f0;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-radius: 0 0 8px 8px;
            border: 1px solid #ddd;
            border-top: none;
        }
        .appointment-details {
            background-color: #f5f5f5;
            padding: 15px;
            border-left: 4px solid #0066cc;
            margin: 20px 0;
        }
        .detail-row {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .detail-label {
            font-weight: bold;
            color: #0066cc;
        }
        .button {
            display: inline-block;
            background-color: #0066cc;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button:hover {
            background-color: #0052a3;
        }
        h2 {
            color: #0066cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Clinic Care Connect</h1>
            <p>Appointment Confirmation</p>
        </div>

        <div class="content">
            <p>Hello <strong>{{ $appointment->user->name }}</strong>,</p>

            <p>Your appointment has been successfully scheduled! Please review the details below.</p>

            <div class="appointment-details">
                <div class="detail-row">
                    <span class="detail-label">Doctor:</span>
                    <span>{{ $appointment->doctor->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Specialty:</span>
                    <span>{{ $appointment->doctor->specialty }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Service:</span>
                    <span>{{ $appointment->service->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span>{{ $appointment->appointment_date->format('l, F j, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span>{{ $appointment->appointment_time }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Price:</span>
                    <span>${{ number_format($appointment->service->price, 2) }}</span>
                </div>
            </div>

            @if($appointment->notes)
            <p><strong>Notes:</strong></p>
            <p>{{ $appointment->notes }}</p>
            @endif

            <h2>What's Next?</h2>
            <ul>
                <li>Please arrive 10 minutes early to your appointment</li>
                <li>Bring any relevant medical documents</li>
                <li>Bring a valid ID</li>
            </ul>

            <p>If you need to reschedule or cancel, please contact us at least 24 hours in advance.</p>

            <div style="text-align: center;">
                <a href="{{ url('/appointments/' . $appointment->id) }}" class="button">View Appointment</a>
            </div>

            <p>Questions? Contact us at <strong>info@cliniccare.com</strong> or call <strong>+1 (555) 123-4567</strong></p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Clinic Care Connect. All rights reserved.</p>
            <p>This is an automated email. Please do not reply to this message.</p>
        </div>
    </div>
</body>
</html>
