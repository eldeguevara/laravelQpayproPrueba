const stateLanding = {
    buttons: [
        { idButton: 'buttonOpenNav', status: true },
        { idButton: 'buttonCloseNav', status: false },
    ]
}

//model
const modelLanding = () => {

    return {  }
}

//view
const viewLanding = () => {

    const navigatorNavResponsive = (open = true) => {

        const navigator = document.getElementById('navigator')

        navigator && navigator.classList.remove(open ? 'left-[-100%]' : 'left-0')

        navigator && navigator.classList.add(open ? 'left-0' : 'left-[-100%]')

    }

    return { navigatorNavResponsive }
}

//controller
const controllerLanding = (view = viewLanding()) => {

    const navigatorButtons = () => {

        stateLanding.buttons.forEach(el => {

            const btn = document.getElementById(el.idButton)

            if(btn) btn.onclick = (e) => view.navigatorNavResponsive(el.status)

        })

    }

    const init = () => {

        navigatorButtons()

    }

    return { init }
}

//init
const initalize = (controller = controllerLanding()) => controller.init()

initalize()
