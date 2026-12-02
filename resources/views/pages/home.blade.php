@extends('layouts.app')

@section('title', 'Milepost')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Milepost</h1>
        <p>Milepost is a project milestone, the date it was promised, and whether it landed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Milestones</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Project Milestone Tracker record.</li><li><strong>Milestone</strong> — stored on each Project Milestone Tracker record.</li><li><strong>Promised</strong> — stored on each Project Milestone Tracker record.</li><li><strong>Landed</strong> — stored on each Project Milestone Tracker record.</li></ul>
    </div>
</section>
@endsection
