@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Editar compañia</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Compañias</a></li>
                <li class="breadcrumb-item active" aria-current="page">Editar</li>
            </ol>
        </div>
    </div>
    @livewire('company.create', ['company_id' => isset($company_id) ? $company_id : null])
@endsection




@section('scripts')
@endsection
