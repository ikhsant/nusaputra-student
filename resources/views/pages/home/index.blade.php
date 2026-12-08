@extends('layouts.app')

@section('title', __('student.seo.default_title'))
@section('meta_description', __('student.seo.default_description'))
@section('canonical', route('home'))

@section('content')
    @include('pages.home.partials.hero')
    @include('pages.home.partials.facts')
    @include('pages.home.partials.about')
    @include('pages.home.partials.announcements')
    @include('pages.home.partials.schedule')
    @include('pages.home.partials.hima')
    @include('pages.home.partials.achievements')
    @include('pages.home.partials.units')
    @include('pages.home.partials.attributes-guidelines')
    @include('pages.home.partials.news')
    @include('pages.home.partials.all-posts')
@endsection
