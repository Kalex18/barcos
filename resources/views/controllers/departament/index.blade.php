@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Lista de Departamentos</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Departamento</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lista</li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    @livewire('departament.index')
@endsection




@section('scripts')
@endsection
