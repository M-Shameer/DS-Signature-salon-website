<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Booking {{ $reference }} cancelled</title>
</head>
<body>
    <p>Kia ora {{ $customerName }},</p>

    <p>We're sorry, your booking at {{ $salonName }} has been cancelled.</p>

    <p><strong>Reference:</strong> {{ $reference }}</p>
    <p><strong>Service / package:</strong> {{ $item }}</p>
    <p><strong>Date and time:</strong> {{ $date }} at {{ $time }}</p>
    <p><strong>Reason:</strong> {{ $reason }}</p>

    <p>To book a new time, visit our website or phone us on {{ $salonPhone }}.</p>

    <p>Ngā mihi,<br>{{ $salonName }}</p>
</body>
</html>
