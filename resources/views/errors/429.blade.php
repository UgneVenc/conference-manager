@extends('layouts.app')

@section('title', __('site.too_many_requests'))

@section('content')
    <h1 class="mb-4">{{ __('site.too_many_requests') }}</h1>
    <a class="btn btn-outline-secondary" href="{{ route('conferences.index') }}">
        {{ __('site.back_to_conferences') }}
    </a>
@endsection
