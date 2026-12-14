@extends( 'layouts.app')

@section( 'title', 'การ์ดถึง' - $to)

@section('content')
<div class="card">
<h1>การ์ดอวยพร</h1>

<h2>h0 {{$to }}</h2>

<p>{{ $wish }}</p>

<p>an {{ $to }}</p>

<a .href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
</div>

@endsection
