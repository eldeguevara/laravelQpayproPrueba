<x-base.base-layout>

    <!-- Formulario login -->
    <main class="mx-10 w-full">

        <div class="flex flex-col gap-5 w-full items-center my-16">

            <div class="max-w-[200px] max-h-[100px]"><img class="w-full h-full object-contain" src="{{ asset('img/logo.png') }}" alt="logo"></div>

            <span class="text-2xl font-bold">Bienvenido</span>

            <span>Por favor inicia sesión para continuar</span>

            <div class="w-full flex justify-center">
                <form action="{{ route('loginForm') }}" method="post" id="formLogin" class="w-full max-w-[500px] shadow-sm py-6 px-10 rounded-lg flex flex-col">
                    @method('POST') @csrf
                    <x-form.input title="Usuario" :atributos="[
                        'value' => old('email') ?? '',
                        'name' => 'email',
                        'placeholder' => 'Ingrese un correo'
                    ]"/>
                    @error('email')
                        <span class="text-sm text-error">{{ $message }}</span>
                    @enderror

                    <br>

                    <x-form.input title="Password" :atributos="[
                        'value' => old('password') ?? '',
                        'name' => 'password',
                        'placeholder' => 'Ingresa tu contraseña'
                    ]"/>
                    @error('password')
                        <span class="text-sm text-error">{{ $message }}</span>
                    @enderror

                    <br>

                    <x-form.button title="Ingresar"/>

                </form>
            </div>

        </div>
    
    </main>
    <!-- Formulario login -->

</x-base.base-layout>