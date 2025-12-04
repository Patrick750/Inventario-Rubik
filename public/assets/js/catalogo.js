const modalAgregar = document.getElementById('modal-agregar')
const btnAgregar = document.getElementById('btn-agregar')

function AbrirAgregar(event){
    event.preventDefault()
    modalAgregar.classList.add('show')
}
btnAgregar.addEventListener('click', AbrirAgregar)
