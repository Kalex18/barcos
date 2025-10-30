@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Crear usuarios</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Usuarios</a></li>
                <li class="breadcrumb-item active" aria-current="page">Crear</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    @livewire('user.create')
@endsection




@section('scripts')
@endsection
