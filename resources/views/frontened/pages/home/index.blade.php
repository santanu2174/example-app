@extends('frontened.master')

@section('content')
@include('frontened.section.hero')
@include('frontened.section.feature')
@include('frontened.section.category')
@include('frontened.section.coures-area-list')
@include('frontened.section.funfact')
@include('frontened.section.cta')
@include('frontened.section.testmonial')
<div class="section-block"></div>
@include('frontened.section.about')
<div class="section-block"></div>

@include('frontened.section.client-logo')
@include('frontened.section.blog')
@include('frontened.section.get-started')
@include('frontened.section.subscribe')
@endsection