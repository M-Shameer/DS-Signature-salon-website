<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New booking {{ $reference }}</title>
</head>
<body>
    <h1>New booking {{ $reference }}</h1>

    <p><strong>Customer:</strong> {{ $customerName }}</p>
    <p><strong>Phone:</strong> {{ $customerPhone }}</p>
    <p><strong>Email:</strong> {{ $customerEmail ?? '-' }}</p>
    <p><strong>Service / package:</strong> {{ $item }}</p>
    <p><strong>Stylist:</strong> {{ $stylist }}</p>
    <p><strong>Date and time:</strong> {{ $date }} at {{ $time }}</p>
    <p><strong>Total:</strong> {{ $price }} NZD (GST incl.)</p>
    <p><strong>Status:</strong> {{ $status }}</p>
    <p><strong>Made by:</strong> {{ $source }}</p>
    <p><strong>Customer notes:</strong> {{ $notes ?? '-' }}</p>

    <p>Open the admin panel to confirm or change this booking.</p>
</body>
</html>
