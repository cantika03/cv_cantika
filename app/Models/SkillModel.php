<?php

namespace App\Models;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $table = 'keahlian'; // ← diganti
    protected $primaryKey = 'id';
    protected $allowedFields = ['skill', 'level'];
}
