<?php namespace App\Models;

class VotoUsuario extends Model
{
    
    public function save( $idUsuario, $idProyecto, $voto = null )
    {
        $stmt = $this->db ->prepare('CALL usp_voto_insert(?,?,?)');
        $stmt->execute(array($idUsuario,$idProyecto,$voto));
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
    
}
