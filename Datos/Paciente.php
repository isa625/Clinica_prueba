<?php

final class Paciente extends Conexion
{
    public function encontrar(int $id)
    {
        $sql = "SELECT id,nombres,apellidos,edad FROM paciente WHERE id=$id";
        $result = $this->cnx->query($sql);
        return $result->fetch_object();
    }

    public function listar()
    {
        $sql = "SELECT id,nombres,apellidos,edad FROM paciente";
        $result = $this->cnx->query($sql);
        $listado = [];
        while ($paciente = $result->fetch_object()) {
            $listado[] = $paciente;
        }
        return $listado;
    }

    public function crear(object $info)
    {
        $sql = "INSERT INTO paciente(nombres,apellidos,edad) VALUES
        (
            '$info->nombres',
            '$info->apellidos',
             $info->edad
        )";
        $result = $this->cnx->query($sql);
    }

    public function actualizar(object $info)
    {
        $sql = "UPDATE paciente SET
        nombres = '$info->nombres',
        apellidos = '$info->apellidos',
        edad = $info->edad
        WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }

    public function eliminar(object $info)
    {
        $sql = "DELETE FROM paciente WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }
}
