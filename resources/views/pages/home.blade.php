@extends('layouts.app')

@section('title', 'Studyblock')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Studyblock</h1>
        <p>Studyblock places a subject on a date for a number of minutes, with the chapter.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Study</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Study Planner record.</li><li><strong>Subject</strong> — stored on each Study Planner record.</li><li><strong>Minutes</strong> — stored on each Study Planner record.</li><li><strong>Chapter</strong> — stored on each Study Planner record.</li></ul>
    </div>
</section>
@endsection
