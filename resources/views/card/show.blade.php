@extends('layouts.app')

@section('title', 'การ์ดอวยพรถึง ' . $to . ' 🎄')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,300;0,400;0,600;1,400&display=swap');

    body {
        background: radial-gradient(circle at top, #1e4d2b 0%, #0d2b16 100%);
        font-family: 'Prompt', sans-serif;
        min-height: 100vh;
        margin: 0;
        overflow-x: hidden;
    }

    .xmas-wrapper {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 30px 20px;
        position: relative;
        z-index: 2;
    }

    .greeting-card {
        background: #fffdf9;
        background-image: radial-gradient(#f3e9d2 1px, transparent 1px);
        background-size: 20px 20px;
        border: 5px solid #d4af37;
        border-radius: 24px;
        padding: 45px 40px 40px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45), 0 0 25px rgba(212, 175, 55, 0.35);
        position: relative;
        text-align: center;
        box-sizing: border-box;
    }

    /* กรอบเส้นประสีแดงด้านใน */
    .greeting-card::after {
        content: "";
        position: absolute;
        top: 12px;
        left: 12px;
        right: 12px;
        bottom: 12px;
        border: 2px dashed #bb2528;
        border-radius: 16px;
        pointer-events: none;
    }

    .card-badge {
        font-size: 2.2rem;
        margin-bottom: 5px;
        display: block;
    }

    .card-header {
        color: #bb2528;
        font-size: 2rem;
        font-weight: 600;
        margin: 0 0 5px;
        letter-spacing: 1px;
    }

    .card-sub {
        color: #d4af37;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 3px;
        margin-bottom: 25px;
    }

    .recipient {
        color: #165b33;
        font-size: 1.4rem;
        font-weight: 600;
        margin: 0 0 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0e6d2;
    }

    .wish-box {
        background: rgba(255, 255, 255, 0.85);
        border-radius: 14px;
        padding: 22px 20px;
        margin-bottom: 25px;
        color: #333333;
        font-size: 1.15rem;
        line-height: 1.8;
        word-wrap: break-word;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.04);
    }

    .sender {
        color: #bb2528;
        font-size: 1.2rem;
        font-weight: 600;
        text-align: right;
        margin: 0 10px 10px 0;
    }

    .sender span {
        color: #666;
        font-weight: 400;
        font-size: 1rem;
    }

    .btn-back {
        display: inline-block;
        margin-top: 28px;
        background: linear-gradient(135deg, #165b33 0%, #0e3d21 100%);
        color: #ffffff;
        text-decoration: none;
        border: 2px solid #d4af37;
        border-radius: 50px;
        padding: 12px 30px;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.25s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        position: relative;
        z-index: 3;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #bb2528 0%, #8f191c 100%);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.45);
    }

    /* เอฟเฟกต์หิมะตก */
    .snowflakes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    }
    .snowflake {
        color: #fff;
        font-size: 1.2em;
        position: fixed;
        top: -10%;
        animation: fall linear infinite;
        opacity: 0.85;
    }
    @keyframes fall {
        0% { transform: translateY(0vh) rotate(0deg); }
        100% { transform: translateY(110vh) rotate(360deg); }
    }
    .snowflake:nth-child(1) { left: 12%; animation-duration: 10s; animation-delay: 0s; }
    .snowflake:nth-child(2) { left: 28%; animation-duration: 13s; animation-delay: 2s; font-size: 1.5em; }
    .snowflake:nth-child(3) { left: 45%; animation-duration: 9s; animation-delay: 4s; }
    .snowflake:nth-child(4) { left: 60%; animation-duration: 14s; animation-delay: 1s; font-size: 1.7em; }
    .snowflake:nth-child(5) { left: 75%; animation-duration: 11s; animation-delay: 3s; }
    .snowflake:nth-child(6) { left: 88%; animation-duration: 12s; animation-delay: 5s; font-size: 1.4em; }
</style>

<!-- เกล็ดหิมะตกแต่งพื้นหลัง -->
<div class="snowflakes" aria-hidden="true">
    <div class="snowflake">❄</div>
    <div class="snowflake">❅</div>
    <div class="snowflake">❆</div>
    <div class="snowflake">❄</div>
    <div class="snowflake">❅</div>
    <div class="snowflake">❆</div>
</div>

<div class="xmas-wrapper">
    <div class="greeting-card">
        <span class="card-badge">🎄🎅🎁</span>
        <h1 class="card-header">Merry Christmas</h1>
        <div class="card-sub">Season's Greetings</div>

        <h2 class="recipient">ถึง {{ $to }}</h2>

        <div class="wish-box">
            {!! nl2br(e($wish)) !!}
        </div>

        <p class="sender"><span>จาก</span> {{ $from }} ❤️</p>
    </div>

    <a href="{{ route('card.index') }}" class="btn-back">✨ สร้างการ์ดใบใหม่</a>
</div>
@endsection