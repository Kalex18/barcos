@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Editar barco</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Barcos</a></li>
                <li class="breadcrumb-item active" aria-current="page"> {{ isset($id)?'Editar':'Crear' }} </li>
            </ol>
        </div>
    </div>
    <!-- PAGE-HEADER END -->
    @livewire('boat.boat.create', ['id' => isset($id) ? $id : null])
@endsection




@section('scripts')
@endsection
