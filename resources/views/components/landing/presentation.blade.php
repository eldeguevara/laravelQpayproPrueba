<div class="flex justify-around items-center mt-4 max-lg:flex-col">

    <div class="max-w-[600px] max-lg:w-full">
        <img class="w-full h-full object-contain" src="{{ asset('img/portada.png') }}" alt="portada pasarela">
    </div>

    <div class="p-14 max-lg:p-0 max-lg:mt-14 flex flex-col text-left gap-2 max-lg:text-center">
        <span class="text-5xl uppercase font-bold max-lg:text-5xl">QPAYPRO</span>
        <span class="text-xl font-bold">Expertos en eCommerce y pagos digitales</span>
        <span>Vende en línea, acepta tarjetas y facilita la compra a tus clientes.</span>

        <a href="{{ route('formulario/donaciones') }}" class="mt-2"><x-form.button title="Donar Ahora"/></a>

        {{-- <div class="flex gap-4 mt-4 text-2xl">
            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-whatsapp"></i>
        </div> --}}
    </div>

</div>
