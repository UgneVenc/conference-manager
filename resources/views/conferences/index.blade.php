@extends('layouts.app')

@section('title', __('site.conferences'))

@section('content')
    <h1 class="mb-4">{{ __('site.conferences') }}</h1>

    @if (session('success'))
        <div class="alert alert-success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if (\Illuminate\Support\Facades\Route::has('conferences.create'))
        <a href="{{ route('conferences.create') }}" class="btn btn-primary mb-3">
            {{ __('site.new_conference') }}
        </a>
    @endif

    <div class="row g-3">
        @forelse ($conferences as $conference)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="card h-100">
                    <div class="card-body">
                        <h2 class="h5">{{ $conference->title }}</h2>
                        <p class="mb-1">{{ $conference->conference_date->format('Y-m-d') }}</p>
                        <p>{{ $conference->address }}</p>

                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-primary"
                               href="{{ route('conferences.show', $conference) }}"
                               aria-label="{{ __('site.view_conference') }} – {{ $conference->title }}">
                                {{ __('site.view_conference') }}
                            </a>

                            @if (\Illuminate\Support\Facades\Route::has('conferences.edit'))
                                <a class="btn btn-outline-secondary"
                                   href="{{ route('conferences.edit', $conference) }}">
                                    {{ __('site.edit_conference') }}
                                </a>

                                <form method="POST"
                                      action="{{ route('conferences.destroy', $conference) }}"
                                      data-confirm-message="{{ __('site.confirm_delete_conference') }}"
                                      x-data
                                      x-on:submit="if (!window.confirm($el.dataset.confirmMessage)) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger">
                                        {{ __('site.delete_conference') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <p>{{ __('site.no_conferences') }}</p>
        @endforelse
    </div>
@endsection