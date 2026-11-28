@extends('layouts.app')

@section('title', __('site.new_conference'))

@section('content')
    <h1 class="mb-4">{{ __('site.new_conference') }}</h1>

    <form method="POST" action="{{ route('conferences.store') }}">
        @csrf
        @include('conferences._form')

        <button type="submit" class="btn btn-primary">
            {{ __('site.save_conference') }}
        </button>

        <a href="{{ route('conferences.index') }}" class="btn btn-outline-secondary">
            {{ __('site.back_to_conferences') }}
        </a>
    </form>
@endsection