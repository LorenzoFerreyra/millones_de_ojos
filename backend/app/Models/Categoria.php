<?php namespace App\Models;

//use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    public function getAll()
    {
        $stmt = $this->db ->prepare('CALL usp_categoria_list()');
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, 'stdClass');
       
    }
    
}
