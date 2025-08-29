<x-base.base-layout>

    <!-- pantalla de carga -->
    <div id="screenLoaderFetch" class="fixed inset-0 flex items-center justify-center
            bg-slate-50 transition-opacity duration-500
            opacity-0 invisible">

        <!-- Loader -->
        <span id="loader" class="loading loading-dots loading-xl bg-blue-800 transition-opacity duration-500 opacity-100 absolute"></span>
    
        <!-- Mensaje oculto -->
        <div id="alertFetch" class="flex flex-col justify-center items-center gap-3 transition-all duration-500 transform opacity-0 scale-90">
          <span id="successMessage" class="text-green-600 text-7xl"><i class="fa-solid fa-check"></i></span>
          <span id="successMessage" class="text-green-600 text-4xl">Éxito</span>

          <span id="errorMessage" class="text-red-500 text-7xl"><i class="fa-solid fa-xmark"></i></span>
          <span id="errorMessage" class="text-red-500 text-4xl">Error</span>

          <span id="mensajeText" class="max-w-[450px]"></span>
          <button id="btnCloseChargeLoaderFetch" class="btn">Cerrar</button>
        </div>
    
    </div>
    <!-- pantalla de carga -->

    <main class="mx-10 w-full">

        <!-- Navegacion Top -->
        <x-landing.navigator-bar/>
        <!-- Navegacion Top -->

        <!-- Formulario -->
        <div class="grid grid-cols-2 max-lg:grid-cols-1 mt-4 mb-24">
            <!-- Informacion -->
            <div class="p-10 flex flex-col gap-3 text-left max-md:py-10 max-md:px-0">
                <span class="text-2xl font-bold">Informacion</span>
                <span>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quia iure aliquam non autem ipsam odio, harum necessitatibus excepturi aliquid magnam fuga ea ipsa ad repellendus et id dicta modi vero?</span>
            </div>
            <!-- Informacion -->

            <!-- campos -->
            <form id="formularioIngresoDonaciones" class="shadow-sm py-6 px-10  rounded-lg flex flex-col gap-4">

                <span class="font-bold my-4">Formulario donaciones</span>

                <x-form.input
                    title="Nombre Completo"
                    :atributos="[
                        'type' => 'text',
                        'placeholder' => 'Ingresa tu nombre',
                        'name' => 'nombre_completo'
                    ]"
                />

                <x-form.input
                    title="Correo Electronico"
                    :atributos="[
                        'type' => 'text',
                        'placeholder' => 'Ingresa tu correo',
                        'name' => 'correo_electronico'
                    ]"
                />

                <x-form.input
                    title="Telefono"
                    :atributos="[
                        'type' => 'number',
                        'placeholder' => 'Ingresa tu telefono',
                        'name' => 'telefono'
                    ]"
                />

                <x-form.input
                    title="Direccion"
                    :atributos="[
                        'type' => 'text',
                        'placeholder' => 'Ingresa tu direccion',
                        'name' => 'direccion'
                    ]"
                />

                <x-form.input
                    title="Monto donacion (Q)"
                    :atributos="[
                        'type' => 'number',
                        'placeholder' => 'Ingresa tu monto de donacion',
                        'name' => 'monto_donacion'
                    ]"
                />

                <x-form.textarea
                    title="Mensaje (no obligatorio)"
                    :atributos="[
                        'type' => 'text',
                        'placeholder' => 'Ingresa un Mensaje',
                        'name' => 'mensaje'     
                    ]"
                />

                <br>

                <x-form.button title="Donar" :atributos="[ 'type' => 'submit' ]"/>


            </form>
            <!-- campos -->
        </div>
        <!-- Formualrio -->

    </main>

</x-base.base-layout>

@vite([ 'resources/js/pages/formulario-donacion.js' ])
