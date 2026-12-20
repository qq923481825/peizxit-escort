<?php
declare(strict_types=1);
namespace app\common\model;

class Admin extends BaseModel
{
    protected $name = 'admin';
    protected $hidden = ['password'];
}
