<?php
declare(strict_types=1);
namespace app\common\model;

class Member extends BaseModel
{
    protected $name = 'member';
    protected $hidden = ['id_card'];
}
