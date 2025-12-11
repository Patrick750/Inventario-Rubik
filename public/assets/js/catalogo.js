const modalAgregar = document.getElementById('modal-agregar')
const modalEliminar = document.getElementById('modal-eliminar')
const btnAgregar = document.getElementById('btn-agregar')
const btnCerrarRegistro = document.getElementById('btn-cerrar-registro')
const contentAgregar = document.getElementById('content-formulario')


btnAgregar.addEventListener('click', AbrirAgregar)
btnCerrarRegistro.addEventListener('click',CerrarModal)
function AbrirAgregar(event){
    event.preventDefault()
    modalAgregar.classList.add('show')
}

function CerrarModal(event){
    event.preventDefault()
    modalAgregar.classList.remove('show')    
}

function MostrarError(content, mensaje, bool){
    if(typeof mensaje !== 'string'){
        throw new Error('El parametro debe ser un String')
    }
    if(bool){
        content.classList.add('show')
        content.innerHTML = mensaje
    
        setTimeout(function(){
            content.classList.remove('show')
            content.innerHTML = ''
        }, 5000)
        content.style.setProperty('--color-notificaciones', 'rgb(56, 204, 128)')
        content.style.setProperty('--color-letras-notificaciones', 'green')
    }else{
        content.classList.add('show')
        content.innerHTML = mensaje
    
        setTimeout(function(){
            content.classList.remove('show')
            content.innerHTML = ''
        }, 5000)
    }
}

const formulario = document.getElementById('formulario')
const panel_error = document.getElementById('panel_error')

formulario.addEventListener('submit', function(event){
    event.preventDefault()
    
    const datos = new FormData(formulario)

    const nombre = datos.get('categoria').trim()
    const descripcion = datos.get('descripcion').trim()
    if(nombre === '' || descripcion === ''){
        MostrarError(panel_error,'<p>Llena ambos campos</p>',false)
        return
    }

    fetch(formulario.action,{
        method:'POST',
        body: datos 
    })
    .then(respuesta => respuesta.json())
    .then(data => {
        if(data.exito){
            MostrarError(panel_error,`<p>${data.ms}</p>`, true)
            formulario.reset()
        }else{
            MostrarError(panel_error,`<p>${data.error}</p>`, false)
        }
    })
    .catch(error => {
        console.log(error)
    })
})

//Datos de la tabla 

document.addEventListener('DOMContentLoaded', CargarTabla)
let idCategoria = null
async function CargarTabla(){
    const tabla = document.querySelector('.contenido-tabla')

    try{
        const respuesta = await fetch(`${BASE_URL}/api/categorias`)
        const categorias = await respuesta.json()
        console.log(categorias)

        tabla.innerHTML = ''
        categorias.forEach(element => {
            tabla.innerHTML += `
            <tr>
                <td class="td-img">
                    <img src="ruta/a/tu/imagen.png" alt="Cubo">
                </td>
                <td class="td-texto">
                    <strong>${element.categoria}</strong>
                </td>
                <td class="td-texto">${element.descripcion}</td>
                <td class="td-texto">${element.total_productos}</td>
                <td class="td-acciones">
                    <div class="acciones-wrapper">
                        <button 
                            class="btns btn-editar"
                            data-action="editar"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                            </svg>
                        </button>
                        <button 
                            class="btns btn-eliminar"
                            data-id="${element.id_categoria}"
                            onclick="AbrirModalEliminar(event)"
                            >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="white">
                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            `
        });
    }catch(error){
        console.error(error)
    }
}


//Eliminar Registro
function AbrirModalEliminar(event){
    event.preventDefault()
    const click = event.currentTarget
    modalEliminar.classList.add('show')
    idCategoria = click.getAttribute('data-id') 
}
const btnCerrarEliminar = document.getElementById('btn-cerrar-eliminar')
const cancelar = document.getElementById('cancelar')
cancelar.addEventListener('click', CerrarModalEliminar)
btnCerrarEliminar.addEventListener('click', CerrarModalEliminar)
function CerrarModalEliminar(event){
    event.preventDefault()
    modalEliminar.classList.remove('show')
}

const eliminar = document.getElementById('eliminar')
eliminar.addEventListener('click', EnviarIdCategoria)
async function EnviarIdCategoria(){
    const envio = await fetch(`${BASE_URL}/eliminar/categorias`,{
        method: 'POST',
        body: JSON.stringify({ id:idCategoria })
    })
    const respuesta = await envio.json()

    if(respuesta.exito){
        modalEliminar.classList.remove('show')
        idCategoria = null
    }else{
        alert('Error')
    }
}
