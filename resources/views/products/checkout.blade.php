@extends('layouts.app')

@section('content')
<style>
    .box {
        max-width: 420px;
        margin: 60px auto;
        padding: 25px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        text-align: center;
    }

    .title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .price {
        font-size: 20px;
        color: #0d6efd;
        font-weight: bold;
    }

    .qr {
        margin: 20px 0;
    }

    .md5 {
        font-size: 12px;
        color: #6c757d;
        word-break: break-all;
    }

    .count {
        font-size: 28px;
        font-weight: bold;
        color: red;
    }
</style>

<div class="box">

    <div class="title">Scan to Pay (KHQR)</div>

    <p>
        <strong>{{ $product->name }}</strong>
    </p>

    <p class="price">
        ${{ number_format($product->price, 2) }}
    </p>

    {{-- QR CODE --}}
    @if($qr)
        <div class="qr">
            {!! QrCode::size(220)->generate($qr) !!}
        </div>

        <p class="md5">
            <strong>MD5:</strong> {{ $md5 }}
        </p>
    @else
        <p style="color:red;">QR generation failed</p>
    @endif

    {{-- COUNTDOWN --}}
    <div class="count" id="countdown">120</div>
    <small>Waiting for payment confirmation...</small>

    <br><br>

    <a href="{{ route('home') }}" class="btn btn-primary">
        Back
    </a>
</div>

<script>
let timeLeft = 120;

const countdown = document.getElementById('countdown');

const timer = setInterval(() => {

    timeLeft--;
    countdown.innerText = timeLeft;

    // =========================
    // VERIFY BAKONG TRANSACTION
    // =========================
    fetch("{{ route('verify.transaction') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            md5: "{{ $md5 }}"
        })
    })
    .then(res => res.json())
    .then(res => {

        if (res?.data?.responseCode === 0 ||
            res?.data?.data?.status === "SUCCESS") {

            clearInterval(timer);

            window.location.href = "/payment/result?status=success";
        }

    })
    .catch(err => {
        console.log(err);
    });

    // =========================
    // EXPIRE QR
    // =========================
    if (timeLeft <= 0) {
        clearInterval(timer);
        window.location.href = "/payment/result?status=failed";
    }

}, 1000);
</script>

@endsection