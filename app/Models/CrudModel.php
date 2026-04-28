<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Models;

class CrudModel extends Model
{
	protected $table 	        = 'tbl_pegawai';
	protected $primaryKey	    = 'id_tbl_pegawai';
	protected $allowedFields    = ['no_pegawai', 'nama', 'departement'];
}