```blade
@extends('layouts.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #0b3d2e, #145c43, #0b3d2e);
        font-family: 'Arial', sans-serif;
    }

    .christmas-container {
        max-width: 600px;
        margin: 50px auto;
        padding: 35px;
        background: #fffdf5;
        border: 5px solid #c62828;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        text-align: center;
    }

    h1 {
        color: #c62828;
        font-size: 32px;
        margin-bottom: 25px;
    }

    label {
        display: block;
        text-align: left;
        color: #145c43;
        font-weight: bold;
        margin: 15px 0 8px;
    }

    input {
        width: 100%;
        padding: 12px;
        border: 2px solid #d4af37;
        border-radius: 10px;
        box-sizing: border-box;
        font-size: 16px;
        outline: none;
    }

    input:focus {
        border-color: #c62828;
        box-shadow: 0 0 5px #c62828;
    }

    button {
        background: #c62828;
        color: white;
        border: none;
        padding: 14px 35px;
        margin-top: 25px;
        border-radius: 30px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #145c43;
        transform: scale(1.05);
    }

    .decoration {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .subtitle {
        color: #b8860b;
        font-size: 16px;
        margin-bottom: 20px;
    }

    .footer {
        color: #145c43;
        margin-top: 25px;
        font-size: 14px;
    }
</style>

<div class="christmas-container">

    <div class="decoration">🎄 ❄️ 🎅</div>

    <h1>🎁 สร้างการ์ดอวยพร 🎁</h1>

    <p class="subtitle">
        Merry Christmas & Happy New Year!
    </p>

    <form action="{{route('card.index')}}" method="get">
        <label for="to">ส่งถึง</label>
        <input type="text" id="to" name="to" required maxlength="255">

        <label for="from">จาก</label>
        <input type="text" id="from" name="from" required maxlength="255">

        <br>

        <label for="wish">คำอวยพร</label>
        <input type="text" id="wish" name="wish" required maxlength="1000">

        <br>

        <button type="submit">🎁 สร้างการ์ด 🎁</button>
    </form>

    <div class="footer">
        ❄️ ขอให้มีความสุขในวันคริสต์มาส ❄️
    </div>

</div>

@endsection
```
