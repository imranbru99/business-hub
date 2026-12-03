@extends('layouts.app')
@section('title', 'Willowwest')
@section('meta_description', 'Willowwest\'s Business Hub is the local business record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Local business</p>
<h1>Business Hub</h1>
<p>Willowwest\'s Business Hub is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowwest keeps</h2>
<p class="lede">These six books are the operating record for Business Hub. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Hub</h3><p>Job title, Booked for, Due, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Hub</h3><p>Account, Phone, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowwest</h3><p>Money record, Issued, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Person, Shift, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Hub</h3><p>Supplier, Supplier SKU, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowwest</h3><p>Entry, Time, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-hub.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-hub.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
