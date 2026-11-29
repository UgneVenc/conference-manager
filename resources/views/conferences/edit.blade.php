@extends('layouts.app')

@section('title', __('site.edit_conference'))

@section('content')
    <h1 class="mb-4">{{ __('site.edit_conference') }}</h1>

    <form method="POST" action="{{ route('conferences.update', $conference) }}">
        @csrf
        @method('PUT')

        @include('conferences._form', ['conference' => $conference])

        <button type="submit" class="btn btn-primary">
            {{ __('site.update_conference') }}
        </button>

        <a href="{{ route('conferences.index') }}" class="btn btn-outline-secondary">
            {{ __('site.back_to_conferences') }}
        </a>
    </form>
@endsection