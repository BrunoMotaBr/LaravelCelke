import './bootstrap';
import $ from "jquery";

import "summernote/dist/summernote-lite";
import "summernote/dist/summernote-lite.css";

window.$ = window.jQuery = $;

$(function() {
  $('#summernote').summernote({

  });
});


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
