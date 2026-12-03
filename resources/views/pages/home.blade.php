@extends('layouts.app')
@section('title', 'Willowloft')
@section('meta_description', 'Open Willowloft when the garage in London needs Customer Portal Auto handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Automotive</p>
<h1>Customer Portal Auto</h1>
<p>Open Willowloft when the garage in London needs Customer Portal Auto handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowloft keeps</h2>
<p class="lede">These six books are the operating record for Customer Portal Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Portal Auto</h3><p>Job card, Plate, Due, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Portal Auto</h3><p>Account, Contact, Due, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowloft</h3><p>Payer, Money state, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Phone, Active, Review, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Portal Auto</h3><p>Supplier SKU, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowloft</h3><p>Owner, Closed, File reference, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-portal-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-portal-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
