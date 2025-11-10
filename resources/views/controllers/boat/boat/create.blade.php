@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Lista barcos</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Usuarios</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lista</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    @livewire('boat.boat.create')
@endsection




@section('scripts')
@endsection
