const formulario = document.getElementById('id-formulario')
const ContentError = document.getElementById('error')

//Campos

formulario.addEventListener('submit', function(event){
    event.preventDefault()
    
    const datos = new FormData(formulario)
    const correo = datos.get('correo').trim() 
    const contraseña = datos.get('contraseña').trim() 
    if(correo == '' || contraseña == ''){
        error.classList.add('show')
        error.innerHTML = "<p>LLena ambos campos</p>"

        setTimeout(function(){
            error.classList.remove('show')
            error.innerHTML = ''
        }, 5000)
        return;
    }

    fetch(formulario.action, {
        method: 'POST',
        body: datos
    })
    .then(respuesta => respuesta.json())
    .then(data => {
        if(data.exito == false){
            ContentError.classList.add('show')
            ContentError.innerHTML = `<p>${data.error}</p>`
            setTimeout(function(){
                error.classList.remove('show')
                error.innerHTML = ''
            }, 5000)
            console.log(data.error)
        }else{
            window.location.href = data.ruta
        }
    })
    .catch(error => {
        ContentError.innerHTML = "<p>Ocurrio un error en el servidor</p>"
    })
})

