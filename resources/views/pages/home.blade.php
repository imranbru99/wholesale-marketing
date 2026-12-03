@extends('layouts.app')
@section('title', 'Velvetdock')
@section('meta_description', 'Accra is where Velvetdock put Wholesale Marketing. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Wholesale</p>
<h1>Wholesale Marketing</h1>
<p>Accra is where Velvetdock put Wholesale Marketing. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Marketing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Marketing</h3><p>Order number, Account, Channel, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Marketing</h3><p>Account, Contact, Location, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetdock</h3><p>Reference, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Skill, Review, Badge, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Marketing</h3><p>Ships from, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetdock</h3><p>Owner, Location, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-marketing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-marketing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
