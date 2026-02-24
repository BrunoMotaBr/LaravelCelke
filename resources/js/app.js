import './bootstrap';

window.confirmDel = function (id) {
    return Swal.fire({
        title: "Tem certeza?",
        text: "Sabe que essa ação não pode ser desfeita!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sim, deletar!",
        cancelButtonText: "Cancelar!"
    }).then((result) => {
        if(result.isConfirmed){
            console.log(id)
            document.getElementById('delete-form-' + id).submit();
        }
    })
}
