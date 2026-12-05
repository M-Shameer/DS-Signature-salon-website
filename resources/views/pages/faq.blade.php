@extends('layouts.app')

@section('title', 'FAQ')
@section('meta_description', 'Answers to common questions about bookings, services and payments at DIS Signature Hair & Beauty Salon.')

@section('content')
    <x-site.page-header title="Frequently Asked Questions" />

    <div class="container section narrow">
        <div class="accordion" id="faq-list">
            @foreach ($faqs as $faq)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq-{{ $loop->iteration }}" aria-expanded="false"
                                aria-controls="faq-{{ $loop->iteration }}">
                            {{ $faq->question }}
                        </button>
                    </h2>
                    <div id="faq-{{ $loop->iteration }}" class="accordion-collapse collapse" data-bs-parent="#faq-list">
                        <div class="accordion-body">{{ $faq->answer }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-center mt-4 mb-0">Still have a question? <a href="{{ route('contact') }}">Contact us</a>.</p>
    </div>
@endsection
