@extends('layouts.app')

@section('title', 'Metricboard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Metricboard</h1>
        <p>Metricboard names a performance metric, the owner, the number, and the period.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Metrics</a>
        </div>
        <ul><li><strong>Metric</strong> — stored on each Performance Metrics record.</li><li><strong>Owner</strong> — stored on each Performance Metrics record.</li><li><strong>Number</strong> — stored on each Performance Metrics record.</li><li><strong>Period</strong> — stored on each Performance Metrics record.</li></ul>
    </div>
</section>
@endsection
