@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('My Account') }}</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary">{{ __('Edit') }}</a>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('Name') }}</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4">{{ __('Email Address') }}</dt>
                        <dd class="col-sm-8 mb-0">{{ $user->email }}</dd>
                    </dl>
                </div>
            </div>

            <p class="text-muted small mt-3 mb-0">
                {{ __('To change your password, choose Edit and fill in the two password boxes.') }}
            </p>
        </div>
    </div>
</div>
@endsection
