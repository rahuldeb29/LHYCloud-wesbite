@extends('layouts.lhycloud')

@section('title', 'LHYcloud — Billed by the hour, never more than the month')

@section('description', 'Virtual private servers from $5/mo, public cloud and load balancers. Billed hourly, capped monthly, with 1,000 GB transfer included.')

@section('content')

    {{--
        The homepage story, one move per section:
        the cap (orange hero + billing meter) → numbers → the products → three steps to a server → model a workload
        → what the price already covers (a ledger) → connect over SSH → setups → prices → the 672-hour cap → questions → act.
    --}}

    <x-home.hero />

    <x-home.trust />


    <x-home.products />

    <x-home.steps />

    {{-- Interactive infrastructure workbench (Livewire) --}}
    <section id="infrastructure" class="section workbench-section" aria-labelledby="workbench-title" data-inview>
        <div class="container">

            <div class="section-head">
                <h2 id="workbench-title">Model your workload before you deploy.</h2>
                <div class="head-aside">
                    <p>Pick a workload to see an example architecture, the resources each instance needs, and the products it is built from.</p>
                </div>
            </div>

            <div>
                <livewire:infrastructure-builder />
            </div>

        </div>
    </section>

    <x-home.bento />

    <x-home.developers />

    <x-home.solutions />

    <x-home.receipt />

    <x-home.cap />

    {{-- Reviews show here only once real ones are configured. --}}

    <x-home.reviews />

    <x-home.faq />

    <x-home.cta />

@endsection
