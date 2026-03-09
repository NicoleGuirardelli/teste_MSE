$(document).ready(function(){

$("form").submit(function(){

let cnpj = $("input[name='cnpj']").val();

if(cnpj == ""){
alert("CNPJ é obrigatório");
return false;
}

});

});