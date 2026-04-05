<?php namespace App\Models;

class Politico extends Model
{
    
    public function getAllStarWith( $starWith )
    {
        $stmt = $this->db ->prepare('CALL usp_politico_start_with(?)');
        $stmt->execute(array($starWith));
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
    
    public function getAfinidad( $idUsuario )
    {
        $stmt = $this->db ->prepare('CALL usp_afinidad_select(?)');
        $stmt->execute(array($idUsuario));
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
    }
}
