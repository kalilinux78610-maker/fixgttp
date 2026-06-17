@extends('admin.master_layout')
@section('title')
    <title>{{ __('Certificate Templates') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Certificate Templates') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Certificate Templates') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>{{ __('All Templates') }}</h4>
                        <a href="{{ route('admin.certificate-builder.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Create Template') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Preview') }}</th>
                                        <th>{{ __('Title') }}</th>
                                        <th>{{ __('Sub Title') }}</th>
                                        <th>{{ __('Associated Courses') }}</th>
                                        <th width="250px">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($certificates as $certificate)
                                        <tr>
                                            <td>
                                                @if ($certificate->background)
                                                    <img src="{{ asset($certificate->background) }}" alt="background" class="img-thumbnail" style="max-height: 60px;">
                                                @else
                                                    <span class="badge badge-secondary">{{ __('No Image') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $certificate->title }}</td>
                                            <td>{{ $certificate->sub_title }}</td>
                                            <td>
                                                @forelse ($certificate->courses as $course)
                                                    <span class="badge badge-info mb-1">{{ $course->title }}</span>
                                                @empty
                                                    <span class="text-muted small">{{ __('No associated courses') }}</span>
                                                @endforelse
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.certificate-builder.design', $certificate->id) }}" class="btn btn-warning btn-sm" title="{{ __('Design Placement') }}"><i class="fas fa-drafting-compass"></i> {{ __('Design') }}</a>
                                                <a href="{{ route('admin.certificate-builder.preview', $certificate->id) }}" target="_blank" class="btn btn-info btn-sm" title="{{ __('View/Preview') }}"><i class="fas fa-eye"></i> {{ __('View') }}</a>
                                                <form action="{{ route('admin.certificate-builder.destroy', $certificate->id) }}" method="POST" class="d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('{{ __('Are you sure you want to delete this template?') }}')" title="{{ __('Delete') }}"><i class="fas fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">{{ __('No templates found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
