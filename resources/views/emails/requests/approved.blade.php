@php use Carbon\Carbon; @endphp
    <!-- resources/views/emails/requests/approved.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Approved</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 40px; margin: 0;">
<table width="100%" cellspacing="0" cellpadding="0"
       style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">
    <tr>
        <td style="background-color: #10b981; padding: 20px; color: white; text-align: center;">
            <h1 style="margin: 0; font-size: 24px;">Appointment Approved!</h1>
        </td>
    </tr>
    <tr>
        <td style="padding: 30px; color: #333;">
            <p style="font-size: 16px;">
                Hello <strong>{{ $patient->getFullName() }}</strong>,
            </p>

            <p style="font-size: 16px; line-height: 1.5;">
                Your appointment with <strong>{{ $doctor->name }}</strong> is approved!
            </p>

            <p style="font-size: 16px; line-height: 1.5;">
                <strong>{{ Carbon::parse($startTime)->format('l, F j, Y') }}</strong> from
                <strong>{{ Carbon::parse($startTime)->format('g:i A') }}</strong> to
                <strong>{{ Carbon::parse($endTime)->format('g:i A') }}</strong>.
            </p>

            <p style="font-size: 16px; margin-top: 30px;">See you there!</p>
        </td>
    </tr>
    <tr>
        <td style="background-color: #f9fafb; padding: 20px; text-align: center; font-size: 12px; color: #999;">
            This is an automated message. Please do not reply.
        </td>
    </tr>
</table>
</body>
</html>
