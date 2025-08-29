import { AJAX } from '../helpers/Ajax'

const state = {
    filters: {
        fecha: ''
    },
    responseError: {
        message: '',
        status: false,
        data: []
    },
    tableDonaciones: null,
    responseDonaciones: {
        message: '',
        status: false,
        data: []
    }
}

const modelDashboard = () => {

    const getDonaciones = async()=>{
        try {

            const response = await AJAX(`/donaciones/list/filter`, 'POST', state.filters)

            return response

        } catch (error) {

            return state.responseError

        }
    }

    return { getDonaciones }

}

const viewDashboard = () => {

    const renderTableMenus = ()=>{
        if(state.tableDonaciones) {

            state.tableDonaciones.clear().rows.add(state.responseDonaciones.data).draw()

            return
        }

        state.tableDonaciones = new DataTable('#datatableDonaciones', {
            data: state.responseDonaciones.data,
            responsive: true,
            columns: [
                { data: 'nombre_completo' },
                { data: 'correo_electronico' },
                { data: 'telefono' },
                { data: 'monto_donacion' },
                { data: 'status', render: (data)=> { return `<span>${ data == 1 ? 'TRANSACCION EXITOSA' : 'ERROR EN TRANSACCION'}</span>` } },
            ],
            scrollCollapse: true,
            scrollX: true,
            scrollY: 350,
        })
    }

    return { renderTableMenus }

}

const controllerDashboard = (model = modelDashboard(), view = viewDashboard()) => {

    const submitFilters = () => {
        document.getElementById('formFilters').onsubmit = async(e) => {
            e.preventDefault()

            const datos = Object.fromEntries(new FormData(e.target).entries())

            state.filters.fecha = datos?.fecha || ""

            await renderTable()
        }
    }

    const renderTable = async () => {
        state.responseDonaciones = await model.getDonaciones()

        view.renderTableMenus()
    }

    const init = () => {
        view.renderTableMenus()

        renderTable()

        submitFilters()
    }

    return { init }

}

const initalize = (controller = controllerDashboard()) => controller.init()

initalize()