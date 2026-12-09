@extends('layouts.lhycloud')

@section('title', 'Page not found — LHYcloud')

@section('description', 'This page could not be found.')

@section('content')

    <section class="error-page" aria-labelledby="error-title">
        <div class="hero-grid" aria-hidden="true"></div>

        <div class="container">
            <x-brand-cloud class="error-cloud" :hot="3" blink />
            <h1 id="error-title">This page drifted off into the cloud.</h1>
            <p>The address may be mistyped, or the page has moved. Head back home, or find what you need in the docs.</p>

            <div class="hero-actions">
                <a href="{{ url('/') }}" class="button button-primary button-lg">
                    Back to home
                    <x-lucide-arrow-right aria-hidden="true" />
                </a>
                <a href="{{ config('lhycloud.documentation_url') }}" class="button button-outline button-lg">
                    Read the docs
                </a>
            </div>
            <p class="error-note">Error 404 · page not found</p>
        </div>
    </section>

@endsection
