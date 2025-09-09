@extends('layouts.template')

@section('content')
    @include('home.part.hero-section')
    @include('home.part.about-section-1')
    @include('home.part.about-section-2')
    @include('home.part.about-section-3')
    @include('home.part.key-benefit')
    @include('home.part.testimonial-placeholder')
    @include('home.part.call-to-action')
    @include('home.part.pick-paket')

    @include('home.part.modal-new-transaction')
@endsection
