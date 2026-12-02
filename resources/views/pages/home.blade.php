@extends('layouts.app')

@section('title', 'Billtap')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Taipei</p>
        <h1>Billtap</h1>
        <p>Billtap remembers a bill, the day it is due, the amount, and whether you already paid.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Bills</a>
        </div>
        <ul><li><strong>Bill</strong> — stored on each Bill Reminder record.</li><li><strong>Due</strong> — stored on each Bill Reminder record.</li><li><strong>Amount</strong> — stored on each Bill Reminder record.</li><li><strong>Paid</strong> — stored on each Bill Reminder record.</li><li><strong>Account</strong> — stored on each Bill Reminder record.</li></ul>
    </div>
</section>
@endsection
