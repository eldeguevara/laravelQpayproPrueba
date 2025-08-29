import { AJAX } from '../helpers/Ajax'

const stateForm = {
    responseError: {
        message: '',
        status: false,
        data: null
    },
    datosFormDonaciones: null,
    responseSaveFormDonaciones: { message: '', status: false, data: null }
}

//model
const modelForm = ()=> {

    const postSaveFormDonaciones = async () => {
        try {

            const result = await AJAX(`/donaciones/save/form`, 'POST', stateForm.datosFormDonaciones)

            return result
            
        } catch (error) {

            stateForm.responseError.message = error
            
            return stateForm.responseError
            
        }
    }

    return { postSaveFormDonaciones }
}

//view
const viewForm = () => {

    const screenLoaderFetch = (open = true) => {

        const capa = document.getElementById('screenLoaderFetch')

        if(open){
            capa.classList.remove("opacity-0", "invisible")
            capa.classList.add("opacity-100")

            return
        }
    
        capa.classList.remove("opacity-100")
        capa.classList.add("opacity-0")
        setTimeout(() => capa.classList.add("invisible"), 500)

    } 

    const showMessageFetch = (message = '', status = false) => {

        const mensajeText = document.getElementById('mensajeText')
        const itemsMessageSuccess = document.querySelectorAll('#successMessage')
        const errorMessage = document.querySelectorAll('#errorMessage')

        itemsMessageSuccess.forEach(el => {
            el.classList.add(status ? 'block' : 'hidden')
            el.classList.remove(status ? 'hidden' : 'block')
        })

        errorMessage.forEach(el => {
            el.classList.add(!status ? 'block' : 'hidden')
            el.classList.remove(!status ? 'hidden' : 'block')
        })

        mensajeText.innerHTML = message

        const loader = document.getElementById("loader");
        const alert = document.getElementById("alertFetch");

        loader.classList.add("opacity-0");
        loader.classList.remove("opacity-100");

        setTimeout(() => {
          loader.classList.add("invisible");

          alert.classList.remove("opacity-0", "scale-90", "invisible");
          alert.classList.add("opacity-100", "scale-100");
        }, 500);
    }

    const resetMessageFetch = () => {
        const mensajeText = document.getElementById('mensajeText');
        const loader = document.getElementById("loader");
        const alert = document.getElementById("alertFetch");

        mensajeText.innerHTML = '';

        loader.classList.remove("invisible", "opacity-0");
        loader.classList.add("opacity-100");

        alert.classList.remove("opacity-100", "scale-100");
        alert.classList.add("opacity-0", "scale-90", "invisible");
    }

    return { screenLoaderFetch, showMessageFetch, resetMessageFetch }
}

//controller
const controllerForm = (model = modelForm(), view = viewForm()) => {

    const submitFormDonaciones = () => {

        const form = document.getElementById('formularioIngresoDonaciones')

        if(form) form.onsubmit = async(e) => {

            view.screenLoaderFetch(true)

            e.preventDefault()

            stateForm.datosFormDonaciones = Object.fromEntries(new FormData(e.target).entries())

            stateForm.responseSaveFormDonaciones = await model.postSaveFormDonaciones()

            stateForm.responseSaveFormDonaciones.status && form.reset()

            view.showMessageFetch(stateForm.responseSaveFormDonaciones.message, stateForm.responseSaveFormDonaciones.status)

        }

    }

    const onclickBtnCloseCharge = () => {
        document.getElementById('btnCloseChargeLoaderFetch').onclick = () => {
            view.screenLoaderFetch(false)
            setTimeout(() => view.resetMessageFetch(), 500);
        }
    }

    const init = ()=> {

        submitFormDonaciones()

        onclickBtnCloseCharge()

    }

    return { init }
}

//initialize
const initalize = (controller = controllerForm()) => controller.init()

initalize()
