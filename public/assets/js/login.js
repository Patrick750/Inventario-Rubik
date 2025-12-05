console.log('✅ Se cargo correctamente el script')
const formulario = document.getElementById('id-formulario')
const ContentError = document.getElementById('error')

if(!formulario){
    console.log(`El formulario no fue encontrado: ${formulario}`)
}

formulario.addEventListener('submit', function(){

    const datos = new FormData(formulario)

    fetch(formulario.action, {
        method: 'POST',
        body: datos
    })
    .then(respuesta => respuesta.json())
    .then(data => {
        if(data.exito == false){
            ContentError.classList.add('show')
            ContentError.innerHTML = `<p>${data.error}</p>`
            console.log(data.error)
        }
    })
    .catch(error => {
        ContentError.innerHTML = "<p>Ocurrio un error en el servidor</p>"
    })
})