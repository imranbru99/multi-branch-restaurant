@extends('layouts.app')
@section('title', 'Swiftdesk')
@section('meta_description', 'Open Swiftdesk when the kitchen in Johannesburg needs Multi Branch Restaurant handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Restaurant</p>
<h1>Multi Branch Restaurant</h1>
<p>Open Swiftdesk when the kitchen in Johannesburg needs Multi Branch Restaurant handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftdesk keeps</h2>
<p class="lede">These six books are the operating record for Multi Branch Restaurant. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Branch Restaurant</h3><p>Ticket, Table, Covers, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Branch Restaurant</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftdesk</h3><p>Money record, Net, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Person, Phone, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Branch Restaurant</h3><p>Supplier, Lead days, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftdesk</h3><p>Entry, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-branch-restaurant.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-branch-restaurant.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
