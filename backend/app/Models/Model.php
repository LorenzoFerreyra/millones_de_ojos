<?php namespace App\Models;
use DB;
class Model
{
    public $db;
    function __construct() 
    {
        $this->db = $pdo = DB::connection()->getPdo();
//$stmt = $pdo ->prepare('CALL getTurnover(?,?)');
//$stmt->execute(array(1, 2013));
    }
}