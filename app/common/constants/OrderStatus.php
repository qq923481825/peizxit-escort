<?php
declare(strict_types=1);
namespace app\common\constants;

final class OrderStatus
{
    public const UNPAID        = 10;
    public const PAID          = 20;
    public const WAIT_DISPATCH  = 30;
    public const WAIT_ACCEPT    = 40;
    public const ACCEPTED       = 50;
    public const IN_SERVICE     = 60;
    public const WAIT_CONFIRM   = 70;
    public const COMPLETED      = 80;
    public const CANCELLED      = 90;
    public const REFUNDING       = 100;
    public const REFUNDED        = 110;
    public const AFTER_SALE      = 120;
    public const CLOSED         = 130;

    public const ALLOW_TRANSITIONS = [
        self::UNPAID       => [self::PAID, self::CANCELLED, self::CLOSED],
        self::PAID         => [self::WAIT_DISPATCH, self::CANCELLED, self::REFUNDING],
        self::WAIT_DISPATCH=> [self::WAIT_ACCEPT, self::CANCELLED, self::REFUNDING],
        self::WAIT_ACCEPT  => [self::ACCEPTED, self::WAIT_DISPATCH, self::CANCELLED, self::REFUNDING],
        self::ACCEPTED     => [self::IN_SERVICE, self::WAIT_DISPATCH, self::CANCELLED, self::REFUNDING],
        self::IN_SERVICE   => [self::WAIT_CONFIRM, self::REFUNDING],
        self::WAIT_CONFIRM => [self::COMPLETED, self::AFTER_SALE],
        self::COMPLETED    => [self::AFTER_SALE],
    ];

    public static function canTransition(int $from, int $to): bool
    {
        return in_array($to, self::ALLOW_TRANSITIONS[$from] ?? [], true);
    }

    public static function label(int $status): string
    {
        $map = [
            self::UNPAID        => '待支付',
            self::PAID          => '已支付',
            self::WAIT_DISPATCH => '待派单',
            self::WAIT_ACCEPT   => '待接单',
            self::ACCEPTED      => '已接单',
            self::IN_SERVICE    => '服务中',
            self::WAIT_CONFIRM  => '待确认',
            self::COMPLETED     => '已完成',
            self::CANCELLED     => '已取消',
            self::REFUNDING     => '退款中',
            self::REFUNDED      => '已退款',
            self::AFTER_SALE    => '售后中',
            self::CLOSED        => '已关闭',
        ];
        return $map[$status] ?? '未知';
    }
}
