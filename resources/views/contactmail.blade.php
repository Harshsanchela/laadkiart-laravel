<!DOCTYPE html>
<html>
<head>
    <title>New Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h2>You have a new inquiry from Laadki Art</h2>
    
    <p><strong>Name:</strong> {{ $data['name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
    
    <h3>Message:</h3>
    <div style="background-color: #f3f4f6; padding: 15px; border-radius: 5px;">
        <p>{{ $data['message'] }}</p>
    </div>
</body>
</html>