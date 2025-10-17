<?php

class Matricula{

    public function __contruct(Aluno $aluno, Curso $curso, Pessoa $pessoa, Usuario $usuario){
        $this->aluno = $aluno;
        $this->curso = $curso;
    }
}