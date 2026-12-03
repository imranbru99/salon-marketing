@extends('layouts.app')
@section('title', 'Boldloft')
@section('meta_description', 'Salon Marketing at Boldloft is how a Riyadh salon opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Salon and wellness</p>
<h1>Salon Marketing</h1>
<p>Salon Marketing at Boldloft is how a Riyadh salon opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldloft keeps</h2>
<p class="lede">These six books are the operating record for Salon Marketing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Marketing</h3><p>Service, Stylist, Retail added, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Marketing</h3><p>Account, Contact, Opened, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldloft</h3><p>Payer, Net, Paid, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Role title, Phone, Overtime ok, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Marketing</h3><p>Item, Lead days, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldloft</h3><p>Next step, Happened, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-marketing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-marketing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
