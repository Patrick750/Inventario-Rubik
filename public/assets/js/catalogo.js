const modalAgregar = document.getElementById('modal-agregar')
const btnAgregar = document.getElementById('btn-agregar')
const btnCerrar = document.getElementById('btn-cerrar')

btnAgregar.addEventListener('click', AbrirAgregar)
btnCerrar.addEventListener('click',CerrarModal)
function AbrirAgregar(event){
    event.preventDefault()
    modalAgregar.classList.add('show')
}

function CerrarModal(evenr){
    event.preventDefault()
    modalAgregar.classList.remove('show')    
}
