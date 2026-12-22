@extends('layouts.frontend')

@section('content')
<section class="bg-[#141618] text-white pt-32 pb-14 border-b-2 border-[#C59B45]">
    <div class="container" style="max-width: 1100px;">
        <div class="text-xs font-bold uppercase tracking-[0.2em] text-[#E2BD6B] mb-2">Villa Paradiso &bull; Official Policy</div>
        <h1 class="font-display text-3xl md:text-4xl font-bold text-white mb-3">{{ $pageTitle }}</h1>
        <nav class="text-xs text-white/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="text-white/80 text-decoration-none hover:text-[#E2BD6B]">Home</a>
            <span class="mx-2">/</span>
            <span class="text-[#E2BD6B]">{{ $pageTitle }}</span>
        </nav>
    </div>
</section>

<section class="py-14 bg-[#F9F8F5]">
    <div class="container" style="max-width: 1100px;">
        <div class="bg-white rounded-2xl border border-[#E7E5E0] p-6 md:p-10 shadow-sm vp-policy-prose">
            {!! $pageContent !!}
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .vp-policy-prose h3 {
        font-size: 1.125rem;
        font-weight: 700;
        color: #111315;
        margin-top: 1.5rem;
        margin-bottom: 0.5rem;
    }
    .vp-policy-prose h3:first-child {
        margin-top: 0;
    }
    .vp-policy-prose p,
    .vp-policy-prose li {
        font-size: 0.9375rem;
        line-height: 1.75;
        color: #4B5563;
        margin-bottom: 0.75rem;
    }
    .vp-policy-prose ul {
        padding-left: 1.25rem;
        margin-bottom: 1rem;
    }
</style>
@endpush
