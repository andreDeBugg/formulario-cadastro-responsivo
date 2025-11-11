CREATE TABLE clientes (
    id_cliente serial NOT NULL,
    nome_cliente Varchar(255),
    cpf_cliente varchar(11),
    email_cliente varchar(255),
    data_nascimento timestamp,
primary key (id_cliente)
);