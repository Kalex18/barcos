@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Lista de Compañias</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Compañias</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lista</li>
            </ol>
        </div>
    </div>

    @livewire('company.index')
@endsection




@section('scripts')
@endsection
