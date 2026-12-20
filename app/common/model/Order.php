<?php
declare(strict_types=1);
namespace app\common\model;

class Order extends BaseModel
{
    protected $name = 'order';

    public function extend()
    {
        return $this->hasOne(OrderExtend::class, 'order_id', 'id');
    }

    public function companion()
    {
        return $this->hasOne(Companion::class, 'id', 'companion_id');
    }

    public function hospital()
    {
        return $this->hasOne(Hospital::class, 'id', 'hospital_id');
    }
}
