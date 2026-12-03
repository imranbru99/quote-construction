@extends('layouts.app')
@section('title', 'Pioneeryard')
@section('meta_description', 'Penang is where Pioneeryard put Quote Construction. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Construction</p>
<h1>Quote Construction</h1>
<p>Penang is where Pioneeryard put Quote Construction. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneeryard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneeryard keeps</h2>
<p class="lede">These six books are the operating record for Quote Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quote Construction</h3><p>Quote number, Prospect, Valid until, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quote Construction</h3><p>Account, Contact, Open balance, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneeryard</h3><p>Payer, Paid, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Role title, Station, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quote Construction</h3><p>Supplier SKU, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneeryard</h3><p>Owner, Follow up, What happened, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneeryard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quote-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quote-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
