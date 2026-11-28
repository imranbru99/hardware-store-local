@extends('layouts.app')
@section('title', 'Contact Boltgrove')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (515) 555-0172, WhatsApp, or send a note — Des Moines, IA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (515) 555-0172</p>
                <p><strong>Email:</strong> hello@boltgrove.example</p>
                <p><strong>Address:</strong> 400 East Locust Street, Des Moines, IA 50309</p>
                <p><strong>Hours:</strong> Mon–Fri 7am–7pm · Sat 8am–5pm · Sun 10am–3pm</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
