@extends('layouts.app')

@section('title', 'สร้างการ์ดอวยพรคริสต์มาส 🎄')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap');

    body {
        background: radial-gradient(circle at top, #1e4d2b 0%, #0d2b16 100%);
        font-family: 'Prompt', sans-serif;
        min-height: 100vh;
        margin: 0;
        overflow-x: hidden;
    }

    .xmas-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 85vh;
        padding: 20px;
        position: relative;
        z-index: 2;
    }

    .xmas-card {
        background: #fffdf9;
        border: 4px solid #d4af37; /* ขอบสีทอง */
        border-radius: 20px;
        padding: 35px 40px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4), 0 0 20px rgba(212, 175, 55, 0.3);
        position: relative;
    }

    /* แถบตกแต่งด้านบนการ์ด */
    .xmas-card::before {
        content: "🎄 ❄️ 🎅 ❄️ 🎁";
        display: block;
        text-align: center;
        font-size: 1.5rem;
        margin-bottom: 10px;
        letter-spacing: 5px;
    }

    .xmas-title {
        color: #bb2528; /* สีแดงคริสต์มาส */
        text-align: center;
        font-size: 1.8rem;
        font-weight: 600;
        margin-top: 0;
        margin-bottom: 25px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .xmas-label {
        display: block;
        color: #165b33; /* สีเขียวเข้ม */
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 0.95rem;
    }

    .xmas-input, .xmas-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0d6c3;
        border-radius: 10px;
        font-family: 'Prompt', sans-serif;
        font-size: 1rem;
        background-color: #ffffff;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    .xmas-input:focus, .xmas-textarea:focus {
        outline: none;
        border-color: #bb2528;
        box-shadow: 0 0 8px rgba(187, 37, 40, 0.25);
    }

    .xmas-textarea {
        resize: vertical;
        min-height: 90px;
    }

    .xmas-btn {
        width: 100%;
        background: linear-gradient(135deg, #d42426 0%, #9b111e 100%);
        color: #ffffff;
        border: 2px solid #f8b229;
        border-radius: 12px;
        padding: 14px;
        font-family: 'Prompt', sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 4px 15px rgba(187, 37, 40, 0.4);
    }

    .xmas-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(248, 178, 41, 0.5);
        background: linear-gradient(135deg, #e0282b 0%, #b31423 100%);
    }

    .xmas-btn:active {
        transform: translateY(0);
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
        opacity: 0.8;
    }
    @keyframes fall {
        0% { transform: translateY(0vh) rotate(0deg); }
        100% { transform: translateY(110vh) rotate(360deg); }
    }
    .snowflake:nth-child(1) { left: 10%; animation-duration: 10s; animation-delay: 0s; }
    .snowflake:nth-child(2) { left: 25%; animation-duration: 12s; animation-delay: 2s; font-size: 1.5em; }
    .snowflake:nth-child(3) { left: 40%; animation-duration: 8s; animation-delay: 4s; }
    .snowflake:nth-child(4) { left: 55%; animation-duration: 14s; animation-delay: 1s; font-size: 1.8em; }
    .snowflake:nth-child(5) { left: 70%; animation-duration: 9s; animation-delay: 3s; }
    .snowflake:nth-child(6) { left: 85%; animation-duration: 11s; animation-delay: 5s; font-size: 1.4em; }
    .snowflake:nth-child(7) { left: 92%; animation-duration: 13s; animation-delay: 2.5s; }
</style>

<!-- เกล็ดหิมะตกแต่งพื้นหลัง -->
<div class="snowflakes" aria-hidden="true">
    <div class="snowflake">❄</div>
    <div class="snowflake">❅</div>
    <div class="snowflake">❆</div>
    <div class="snowflake">❄</div>
    <div class="snowflake">❅</div>
    <div class="snowflake">❆</div>
    <div class="snowflake">❄</div>
</div>

<div class="xmas-wrapper">
    <div class="xmas-card">
        <h1 class="xmas-title">สร้างการ์ดอวยพร</h1>
        
        <form action="{{ route('card.index') }}" method="get">
            <div class="form-group">
                <label for="to" class="xmas-label">🎁 ส่งถึง (To)</label>
                <input type="text" id="to" name="to" class="xmas-input" placeholder="ระบุชื่อผู้รับ..." required>
            </div>

            <div class="form-group">
                <label for="from" class="xmas-label">🎅 จาก (From)</label>
                <input type="text" id="from" name="from" class="xmas-input" placeholder="ระบุชื่อของคุณ..." required>
            </div>

            <div class="form-group">
                <label for="wish" class="xmas-label">✨ คำอวยพร (Wish)</label>
                <textarea id="wish" name="wish" class="xmas-textarea" placeholder="เขียนคำอวยพรวันคริสต์มาสสุดพิเศษ..." required></textarea>
            </div>

            <button type="submit" class="xmas-btn">🎄 สร้างการ์ดอวยพร 🎄</button>
        </form>
    </div>
</div>
@endsection