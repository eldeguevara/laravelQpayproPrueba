<nav class="w-full py-6 flex items-center justify-between">
    <!-- logo principal -->
    <div class="w-36 h-16">
        <img class="w-full h-full object-contain" src="{{ asset('img/logo.png') }}" alt="qpaypro">
    </div>

    <!-- Bototnes menu responsive -->
    <div class="text-2xl hidden max-md:block" id="buttonOpenNav">
        <i class="fa-solid fa-bars"></i>
    </div>


    <!-- botones -->
    <ul id="navigator" class="flex gap-6 justify-between items-center max-md:transition-all max-md:duration-300 max-md:flex-col max-md:fixed max-md:w-screen max-md:top-0 left-[-100%] max-md:h-screen max-md:bg-slate-50 max-md:z-[1000] max-md:items-center max-md:justify-center">
        <!-- button close -->
        <div class="text-2xl hidden max-md:block absolute top-[25px] right-[35px]" id="buttonCloseNav">
            <i class="fa-solid fa-xmark"></i>
        </div>

        <li class="hover:font-bold transition-all hover:underline">
            <a href="{{ route('index') }}">Inicio</a>
        </li>
        <li class="hover:font-bold transition-all hover:underline">
            <a href="#">Empresa</a>
        </li>
        <li class="hover:font-bold transition-all hover:underline">
            <a href="#">Servicio</a>
        </li>
        <li class="hover:font-bold transition-all hover:underline">
            <a href="#">Contactos</a>
        </li>
        <li class="max-md:hidden">
            <span>|</span>
        </li>
        <li>
            <a href="{{ route('login') }}">
                <x-form.button
                    title="Ingresar"
                    :atributos="[
                        'type' => 'button'
                    ]"/>
            </a>
        </li>
    </ul>

</nav>

@vite(['resources/js/pages/landing-page.js'])

