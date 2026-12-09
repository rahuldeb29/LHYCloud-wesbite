
@extends('layouts.lhycloud')

@section('title', 'LHYcloud — Build Without Limits')

@section('description', 'Explore flexible cloud infrastructure, virtual private servers, public cloud and load balancing solutions.')

@section('content')

    {{-- Hero --}}
    <x-home.hero />

    {{-- Featured products --}}
    <x-home.products />

    {{-- Interactive infrastructure explorer --}}
    <section id="infrastructure"
             class="section builder-section">

        <div class="container">

            <livewire:infrastructure-builder />

        </div>

    </section>

    {{-- Global infrastructure --}}
    <x-home.global-network />

    {{-- Pricing --}}
    <x-home.pricing />

    {{-- Developer resources --}}
    <x-home.developers />

    {{-- Final call to action --}}
    <x-home.cta />

@endsection
