let validacao = (formulario) => {
 
    let nome = document.getElementById("idnome");
    let cpf = document.getElementById("idcpf");
    let email = document.getElementById("idemail");
    let dataNascimento = document.getElementById("iddata-nascimento");


    //TEXT-ERROR NOME
  let span_nome = document.getElementById("span-nome")
    //TEXT-ERROR CPF
    let span_cpf = document.getElementById("span-cpf")
    //TEXT-ERROR EMAIL
    let span_email = document.getElementById("span-email")
    //TEXT-ERROR DATA DE NASCIMENTO
    let span_data_nascimento = document.getElementById("span-data-nascimento")
  

   
   

    if (formulario.nome_cliente.value === "" || formulario.nome_cliente.value === null) {
        span_nome.innerHTML = "O campo nome é obrigatório.";
        span_nome.style.color = "red";
        nome.focus();
        return false;
    }       
    if (formulario.cpf_cliente.value.length !== 11) {
        span_cpf.innerHTML = "O CPF deve conter 11 digitos.";
        span_cpf.style.color = "red";
        cpf.focus();
        return false;
    }   
    if (formulario.email_cliente.value.indexOf("@") === -1 || formulario.email_cliente.value.indexOf(".") === -1 ) {
        span_email.innerHTML = "Por favor, insira um email válido.";
        span_email.style.color = "red";
        email.focus();
        return false;
    }
if (formulario["data-nascimento-cliente"].value === "" || formulario["data-nascimento-cliente"].value === null) {
    span_data_nascimento.innerHTML = "O campo data de nascimento é obrigatório.";
    span_data_nascimento.style.color = "red";
        dataNascimento.focus();
        return false;
    }       
   return true;
}