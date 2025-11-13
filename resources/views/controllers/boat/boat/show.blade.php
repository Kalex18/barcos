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
                <li class="breadcrumb-item active"><a href="javascript:void(0);">Barcos</a></li>
                <li class="breadcrumb-item " aria-current="page"> {{ isset($boat_id) ? 'Editar' : 'Crear' }} </li>
            </ol>
        </div>
    </div>
    <div class="page-body">
        <div class="card mb-3 shadow-sm">
            <div class="card-body py-2">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <span class="text-muted d-block">
                            <i class="fa fa-info-circle me-1"></i> {{ $boat->description ?? 'Sin descripción' }}
                        </span>
                    </div>
                    <div>
                        <span class="badge bg-primary">
                            Matrícula: {{ $boat->number_plate ?? 'No registrada' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-primary">
            <div class="tab-menu-heading border-bottom-0">
                <div class="tabs-menu ">
                    <!-- Tabs -->
                    <ul class="nav panel-tabs">
                        <li><a href="#tab1" class=" me-1 text-default my-1 active" data-bs-toggle="tab">Mantenimientos
                            </a></li>
                        <li><a href="#tab2" data-bs-toggle="tab" class="me-1 text-default my-1 ">Maquinas</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="panel-body tabs-menu-body">
                <div class="tab-content">
                    <div class="tab-pane  active" id="tab1">
                        @livewire('boat.maintenance-record.index', ['boat_id' => $boat->id])
                    </div>
                    <div class="tab-pane " id="tab2">

                        @livewire('boat.part.index', ['boat_id' => $boat->id])
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection



@section('modal')
    @livewire('boat.part.modal-create', ['boat_id' => $boat->id])
    @livewire('boat.part-category.modal-create')
    @livewire('boat.maintenance-record.modal-create')

@stop

@section('scripts')
    @vite(['resources/assets/js/boat/show.js'])
    <link rel="stylesheet" href="{{ asset('assets/plugins/selectize/selectize.min.css') }} " />
    <script src="{{ asset('assets/plugins/selectize/selectize.min.js') }}"></script>
@endsection
