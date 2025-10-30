<div>
    @section('content')
        <!-- PAGE -->
        <div class="page">
            <div>
                {{--      <!-- CONTAINER OPEN -->
                <div class="col col-login mx-auto text-center">
                    <a href="{{ url('index') }}" class="text-center">
                        <img src="{{ asset('assets/images/brand/logo.png') }}" class="header-brand-img" alt="">
                    </a>
                </div> --}}
                <div class="container-login100">
                    <div class="wrap-login100 p-0">
                        <div class="card-body">
                            <form class="login100-form validate-form" wire:submit.prevent="login">

                                <span class="login100-form-title">
                                    Inicio de sesion
                                </span>
                                <div class="wrap-input100 validate-input" data-bs-validate = "El usuario es requerido">
                                    <input class="input100" type="text" wire:model="form.user" placeholder="Usuario"
                                        required>
                                    <span class="focus-input100"></span>
                                    <span class="symbol-input100">
                                        <i class="zmdi zmdi-email" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div class="wrap-input100 validate-input" data-bs-validate = "La contraseña is required">
                                    <input class="input100" type="password" wire:model="form.password" name="pass"
                                        placeholder="Contraseña" required>
                                    <span class="focus-input100"></span>
                                    <span class="symbol-input100">
                                        <i class="zmdi zmdi-lock" aria-hidden="true"></i>
                                    </span>
                                </div>
                                @error('user')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                                <div class="container-login100-form-btn">
                                    <button class="login100-form-btn btn-primary">
                                        Ingresar
                                    </button>
                                </div>
                                {{--
                                <div class="text-center pt-3">
                                    <p class="text-dark mb-0">Not a member?<a href="{{ url('register') }}"
                                            class="text-primary ms-1">Create an Account</a></p>
                                </div> --}}
                            </form>
                        </div>

                        <div>
                            <h1 class="text-xl font-bold text-center mb-4">Livewire Test</h1>

                            <button wire:click="increment">
                                Incrementar ({{ $count }})
                            </button>
                        </div>
                        {{--  <div class="card-footer">
                            <div class="d-flex justify-content-center my-3">
                                <a href="javascript:void(0)" class="social-login  text-center me-4">
                                    <i class="fa fa-google"></i>
                                </a>
                                <a href="javascript:void(0)" class="social-login  text-center me-4">
                                    <i class="fa fa-facebook"></i>
                                </a>
                                <a href="javascript:void(0)" class="social-login  text-center">
                                    <i class="fa fa-twitter"></i>
                                </a>
                            </div>
                        </div> --}}
                    </div>
                </div>
                <!-- CONTAINER CLOSED -->
            </div>
        </div>
    @endsection
</div>
