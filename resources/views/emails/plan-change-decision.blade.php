<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Plan Change Decision</title>
</head>
<body style="font-family: Arial, sans-serif; color: #102a43;">
    @if ($approved)
        <p>Your plan change request has been approved.</p>
        <p><strong>From:</strong> {{ $fromPlan }}<br>
           <strong>To:</strong> {{ $toPlan }}<br>
           <strong>Reference:</strong> {{ $reference }}</p>
        <p>You can now access your updated plan features.</p>
    @else
        <p>Your plan change request was rejected.</p>
        <p><strong>From:</strong> {{ $fromPlan }}<br>
           <strong>Requested:</strong> {{ $toPlan }}<br>
           <strong>Reference:</strong> {{ $reference }}</p>
        @if (!empty($reason))
            <p><strong>Reason:</strong> {{ $reason }}</p>
        @endif
        <p>You may submit a new request after updating your payment details.</p>
    @endif
</body>
</html>
