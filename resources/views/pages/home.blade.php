@extends('layouts.app')
@section('title', 'Marrowandco')
@section('meta_description', 'Marrowandco keeps Clinic Training Material on one screen so a healthcare team in Madrid can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Healthcare</p>
<h1>Clinic Training Material</h1>
<p>Marrowandco keeps Clinic Training Material on one screen so a healthcare team in Madrid can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Training Material. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Training Material</h3><p>Chart, Clinician, Fee, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Training Material</h3><p>Patient, Chart, Visits, Consent</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowandco</h3><p>Reference, Chase on, Receipt sent, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Skill, Review, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Training Material</h3><p>Supplier SKU, Supplier contact, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowandco</h3><p>Owner, Location, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-training-material.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-training-material.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
