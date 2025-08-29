<x-base.base-layout>
    <main class="px-10 w-full">

        
        <form method="POST" action="{{ route('logout') }}" class=" py-10 flex justify-end items-center">
            @csrf
            <button class="btn">Salir</button>
        </form>

        <!-- Filtros -->
        <form id="formFilters" class="flex flex-row gap-3 items-end mb-10 flex-wrap">
            <div>
                <x-form.input title="Fecha" :atributos="[
                'name' => 'fecha',
                'type' => 'date'
                ]"/>
            </div>
            <div> 
                <x-form.button title="Filtrar"/> 
            </div>
        </form>
        <!-- Filtros -->

        <!-- TABLE -->
        <div class="flex justify-center">
            <div class="w-full">
                <table id="datatableDonaciones" class="stripe row-border order-column is-zebra w-full text-xs">
                    <thead>
                        <tr>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                            >
                                nombre
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                            >
                                Correo
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                            >
                                Telefono
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                            >
                                Monto
                            </th>
                            <th
                                class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                            >
                                Estado
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
        <!-- TABLE -->
    </main>
</x-base.base-layout>
@vite([ 'resources/js/pages/dashboard.js' ])
