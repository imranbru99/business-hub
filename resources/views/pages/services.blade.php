@extends('layouts.app')
@section('title', 'Business Hub')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Willowwest\'s Business Hub is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Hub</h3><p>Job title, Booked for, Due, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Hub</h3><p>Account, Phone, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowwest</h3><p>Money record, Issued, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Person, Shift, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Hub</h3><p>Supplier, Supplier SKU, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowwest</h3><p>Entry, Time, What happened, Severity</p></div></a></div>
</div></section>
@endsection
