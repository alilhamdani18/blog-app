@extends('layouts.landing')


@section('content')
    @include('landing.sections.navbar')
    @include('landing.sections.hero')
    @include('landing.sections.trending')
    @include('landing.sections.features')


@endsection
