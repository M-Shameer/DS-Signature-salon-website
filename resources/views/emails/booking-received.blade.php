<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Booking {{ $reference }} received</title>
</head>
<body>
    <p>Kia ora {{ $customerName }},</p>

    <p>Thank you, {{ $salonName }} has received your booking. We will confirm it shortly.</p>

    <p><strong>Reference:</strong> {{ $reference }}</p>
    <p><strong>Service / package:</strong> {{ $item }}</p>
    <p><strong>Stylist:</strong> {{ $stylist }}</p>
    <p><strong>Date and time:</strong> {{ $date }} at {{ $time }}</p>
    <p><strong>Total:</strong> {{ $price }} NZD (GST incl.)</p>

    <p>Keep your reference and phone number: you need them to view or cancel your booking. Questions? Phone us on {{ $salonPhone }}.</p>

    <p>Ngā mihi,<br>{{ $salonName }}</p>
</body>
</html>
