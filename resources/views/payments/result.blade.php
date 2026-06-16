<!DOCTYPE html>
<html>
<head>
    <title>Payment Result</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            text-align: center;
            padding-top: 80px;
        }

        .box {
            width: 420px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .success {
            color: #28a745;
            font-size: 28px;
            font-weight: bold;
        }

        .failed {
            color: #dc3545;
            font-size: 28px;
            font-weight: bold;
        }

        .pending {
            color: #ffc107;
            font-size: 28px;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .info {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>

<body>

<div class="box">

    {{-- SUCCESS --}}
    @if(request('status') == 'success')
        <div class="success">Payment Successful ✅</div>
        <p class="info">Your payment has been completed successfully.</p>

    {{-- FAILED --}}
    @elseif(request('status') == 'failed')
        <div class="failed">Payment Failed ❌</div>
        <p class="info">Something went wrong. Please try again.</p>

    {{-- PENDING --}}
    @else
        <div class="pending">Payment Pending ⏳</div>
        <p class="info">Waiting for Bakong confirmation...</p>
    @endif

    <a href="{{ route('home') }}" class="btn">
        Back to Home
    </a>

</div>

</body>
</html>