@extends('layouts.app')


@section('styles')
@endsection



@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detalles {{ $boat->name }}</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Barcos</a></li>
                <li class="breadcrumb-item active" aria-current="page"> {{ isset($boat_id) ? 'Editar' : 'Crear' }} </li>
            </ol>
        </div>
    </div>
    <div class="page-body">

        <div class="panel panel-primary">
            <div class="tab-menu-heading border-bottom-0">
                <div class="tabs-menu ">
                    <!-- Tabs -->
                    <ul class="nav panel-tabs">
                        <li><a href="#tab1" class=" me-1 text-default my-1" data-bs-toggle="tab">Mantenimientos
                            </a></li>
                        <li><a href="#tab2" data-bs-toggle="tab" class="me-1 text-default my-1 active">Partes</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="panel-body tabs-menu-body">
                <div class="tab-content">
                    <div class="tab-pane  " id="tab1">
                        @livewire('boat.maintenance-record.index', ['boat_id' => $boat->id])
                    </div>
                    <div class="tab-pane active" id="tab2">

                        @livewire('boat.part.index', ['boat_id' => $boat->id])
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection



@section('modal')
    @livewire('boat.part.modal-create')
    @livewire('boat.part-category.modal-create')
    @livewire('boat.maintenance-record.modal-create')

@stop

@section('scripts')

    <script>
        window.addEventListener('open-ModalPartCategory', function(event) {
            $('#ModalPartCategory').modal('show');
        });

        window.addEventListener('close-ModalPartCategory', function(event) {
            $('#ModalPartCategory').modal('hide');
        });
        window.addEventListener('open-ModalPart', function(event) {
            $('#ModalPart').modal('show');
        });
        window.addEventListener('close-ModalPart', function(event) {
            $('#ModalPart').modal('hide');
        });
    </script>
@endsection
