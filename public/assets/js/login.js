const formulario = document.getElementById('id-formulario')
const ContentError = document.getElementById('error')

function MostrarError(content, mensaje, bool){
    if(typeof mensaje !== 'string'){
        throw new Error('El parametro debe ser un String')
    }
    if(bool){
        content.classList.add('showExito')
        content.innerHTML = mensaje
    
        setTimeout(function(){
            content.classList.remove('showExito')
            content.innerHTML = ''
        }, 5000)
    }else{
        content.classList.add('showError')
        content.innerHTML = mensaje
    
        setTimeout(function(){
            content.classList.remove('showError')
            content.innerHTML = ''
        }, 5000)
    }
}

formulario.addEventListener('submit', function(event){
    event.preventDefault()
    
    const datos = new FormData(formulario)
    const correo = datos.get('correo').trim() 
    const contraseña = datos.get('contraseña').trim() 
    if(correo == '' || contraseña == ''){
        MostrarError(ContentError,"<p>LLena ambos campos</p>", false)
        return;
    }

    fetch(formulario.action, {
        method: 'POST',
        body: datos
    })
    .then(respuesta => respuesta.json())
    .then(data => {
        if(data.exito == false){
            MostrarError(ContentError,`<p>${data.error}</p>`,false)
            console.log(data.error)
        }else{
            window.location.href = data.ruta
        }
    })
    .catch(error => {
        console.log(error)
        MostrarError(ContentError,`<p>Ocurrio un error en el servidor: \n ${error}</p>`, false)
    })
})

