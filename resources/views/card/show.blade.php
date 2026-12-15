```blade
@extends( 'layouts.app')

@section('title', 'การ์ดถึง ' . $to)

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #0b3d2e, #176b4b, #0b3d2e);
        font-family: Arial, sans-serif;
    }

    .card {
        max-width: 550px;
        margin: 60px auto;
        padding: 40px;
        background: #fffdf5;
        border: 6px solid #c62828;
        border-radius: 25px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        position: relative;
    }

    .card::before {
        content: "🎄 ❄️ 🎅 ❄️ 🎄";
        display: block;
        font-size: 35px;
        margin-bottom: 20px;
    }

    h1 {
        color: #c62828;
        font-size: 35px;
        margin-bottom: 25px;
    }

    h2 {
        color: #145c43;
        font-size: 25px;
        margin-bottom: 20px;
    }

    p {
        color: #444;
        font-size: 20px;
        line-height: 1.8;
        margin: 20px 0;
    }

    .card p:first-of-type {
        background: #fdf0d5;
        border: 2px dashed #d4af37;
        border-radius: 15px;
        padding: 20px;
        color: #c62828;
        font-weight: bold;
    }

    a {
        display: inline-block;
        margin-top: 25px;
        padding: 13px 30px;
        background: #c62828;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 17px;
        font-weight: bold;
        transition: 0.3s;
    }

    a:hover {
        background: #145c43;
        transform: scale(1.05);
    }

    .card::after {
        content: "🎁 Merry Christmas & Happy New Year 🎁";
        display: block;
        margin-top: 30px;
        color: #b8860b;
        font-size: 16px;
        font-weight: bold;
    }
</style>

<div class="card">
<h1>การ์ดอวยพร</h1>

<h2>ถึง {{ $to }}</h2>

<p>{{ $wish }}</p>

<p>จาก {{ $from }}</p>

<a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
</div>

@endsection
```
