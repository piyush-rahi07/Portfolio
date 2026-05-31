<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f5f5; padding: 24px;">
    <div style="max-width: 680px; margin: auto; background: white; padding: 24px; border-radius: 16px;">
        <h2 style="margin-top: 0;">New contact from your portfolio</h2>
        <p><strong>Name:</strong> {{ $message->name }}</p>
        <p><strong>Email:</strong> {{ $message->email }}</p>
        @if($message->phone)
            <p><strong>Phone:</strong> {{ $message->phone }}</p>
        @endif
        <p><strong>Subject:</strong> {{ $message->subject }}</p>
        <div style="margin-top: 18px; padding: 18px; background: #f4f4f8; border-radius: 12px;">
            <p style="margin: 0;">{{ $message->message }}</p>
        </div>
        <p style="margin-top: 20px; color: #6b7280;">This message was submitted from your Laravel portfolio contact form.</p>
    </div>
</body>
</html>
