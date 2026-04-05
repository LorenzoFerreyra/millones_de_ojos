<?php namespace App\Models;

class Tema extends Model
{
    public function getAll()
    {
        $stmt = $this->db ->prepare('CALL usp_tema_list()');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
     public function getAllByCategoria( $idCategoria )
    {
        $stmt = $this->db ->prepare('CALL usp_tema_by_categoria(?)');
        $stmt->execute(array($idCategoria));
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
    
}
