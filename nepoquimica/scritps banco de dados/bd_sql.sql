create schema nepoquimica;

use nepoquimica;

drop table material;

create table usuario(
	idUsuario int not null primary key,
    email varchar(100) not null,
    nome varchar(250) not null,
    senha varchar(100) not null,
    tipoUsuario enum('professor','aluno') not null
    #foreign key (idmaterial) references material(idmaterial)
);

create table material(
	idmaterial int not null primary key,
    titulo varchar(100) not null,
    descricao text(100000),
    conteudo varchar(100),
    idProfessor int not null,
    foreign key (idProfessor) references usuario(idUsuario)
);

use nepoquimica;

select * from usuario;

desc usuario;

alter table usuario modify column idUsuario int not null auto_increment;

alter table usuario add constraint unique_email unique (email);

DELETE FROM `nepoquimica`.`usuario` WHERE (`idUsuario` = '3');
DELETE FROM `nepoquimica`.`usuario` WHERE (`idUsuario` = '4');

alter table usuario modify column tipoUsuario enum('professor','aluno') not null default 'aluno';

ALTER TABLE material
ADD COLUMN tipo ENUM('pdf', 'imagem', 'video', 'link', 'outro') NOT NULL AFTER descricao;

select * from material;

ALTER TABLE material MODIFY COLUMN idMaterial INT AUTO_INCREMENT PRIMARY KEY;