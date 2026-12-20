<?php
declare(strict_types=1);
namespace app\common\model;

use think\Model;

abstract class BaseModel extends Model
{
    protected $autoWriteTimestamp = false;

    public static function tableName(): string
    {
        return (new static())->getTable();
    }
}
