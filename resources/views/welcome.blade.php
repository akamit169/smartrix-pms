@extends('layouts.app')

@section('content')
<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
    }

    .hero {
        position: relative;
        height: 100vh;
        background: url('https://images.unsplash.com/photo-1551776235-dde6d4829808?auto=format&fit=crop&w=1800&q=80') center/cover no-repeat;
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(2px);
    }

    .hero-content {
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #fff;
        padding: 40px;
        animation: fadeUp 1.4s ease;
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(35px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 900;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 10px;
        background: linear-gradient(135deg, #f7d778, #fff3c5);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-sub {
        font-size: 1.35rem;
        opacity: 0.92;
        max-width: 780px;
        margin-bottom: 35px;
    }

    .cta {
        padding: 15px 45px;
        border: none;
        background: linear-gradient(135deg, #ffcf57, #ffb200);
        border-radius: 45px;
        font-weight: 700;
        font-size: 1.15rem;
        color: #222;
        transition: 0.3s;
        box-shadow: 0 8px 30px rgba(255, 193, 7, 0.4);
    }

    .cta:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(255, 193, 7, 0.6);
    }

    .features {
        background: #111;
        padding: 90px 25px;
        text-align: center;
        color: #fff;
    }

    .features h2 {
        font-size: 2.4rem;
        font-weight: 800;
        margin-bottom: 50px;
    }

    .feature-box {
        padding: 35px;
        background: rgba(255, 255, 255, 0.07);
        margin-bottom: 30px;
        border-radius: 20px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        transition: 0.4s;
    }

    .feature-box:hover {
        transform: translateY(-12px);
        background: rgba(255, 255, 255, 0.16);
        box-shadow: 0 8px 35px rgba(0,0,0,0.35);
    }

    .feature-icon {
        font-size: 48px;
        margin-bottom: 12px;
        color: #a89d83ff;
    }

</style>

<div class="hero">
    <div class="hero-content">
        <h1 class="hero-title">Redefining Hotel Luxury</h1>
        <p class="hero-sub">
            The next-generation Hotel PMS designed for premium hospitality —
            automate operations, enhance guest experience, increase revenue, and deliver unforgettable stays.
        </p>
        <a href="{{ route('login') }}" class="cta">Enter PMS Dashboard</a>
    </div>
</div>

<div class="features">
    <h2>Premium Hotel Features</h2>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="feature-box">
                <div class="feature-icon">🏨</div>
                <h5>Room Intelligence</h5>
                <p>Live room status, housekeeping updates, and smart assignment system.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <div class="feature-icon">📅</div>
                <h5>Reservation Engine</h5>
                <p>Fast intuitive booking with automatic occupancy optimization & guest history.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <div class="feature-icon">💳</div>
                <h5>Smart Billing</h5>
                <p>POS, addon services, tax automation, receipts, invoice history & payments.</p>
            </div>
        </div>
    </div>
</div>
@endsection
