<?php namespace App\Models;

class Proyecto extends Model
{
    public function getAllByTema( $idTema )
    {
        $stmt = $this->db ->prepare('CALL usp_proyectos_by_tema(?)');
        $stmt->execute(array($idTema));
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
    public function getAllByCategoria( $idCategoria )
    {
        $stmt = $this->db->prepare('CALL usp_proyectos_by_categoria(?)');
        $stmt->execute( array( $idCategoria ) );
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
    
}
