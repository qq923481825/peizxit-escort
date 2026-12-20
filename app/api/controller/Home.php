<?php
declare(strict_types=1);
namespace app\api\controller;

use app\common\library\Result;
use app\common\model\Companion;
use app\common\model\Hospital;
use app\common\model\ServiceCategory;
use app\common\model\ServiceProduct;

class Home
{
    /**
     * 首页聚合：分类、热门服务、医院、推荐陪诊员
     */
    public function index()
    {
        $categories = ServiceCategory::where('status', 1)->order('sort asc')->select();
        $products = ServiceProduct::where('status', 1)->order('sort asc')->limit(8)->select();
        $hospitals = Hospital::where('status', 1)->order('sort asc')->limit(6)->select();
        $companions = Companion::where('audit_status', 1)->where('status', 1)
            ->order('score desc')->limit(4)->select();

        return Result::success([
            'categories'  => $categories,
            'products'    => $products,
            'hospitals'   => $hospitals,
            'companions'  => $companions,
            'banner'      => [
                'title'   => '冬季就医陪护指南',
                'subtitle'=> '专业陪诊员全程协助，就诊更安心',
                'image'   => '/h5/images/banner.png',
            ],
        ]);
    }

    public function categories()
    {
        return Result::success(ServiceCategory::where('status', 1)->order('sort asc')->select());
    }

    public function products()
    {
        $categoryId = (int) request()->param('category_id', 0);
        $query = ServiceProduct::where('status', 1);
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
        return Result::success($query->order('sort asc')->select());
    }

    public function productDetail(int $id)
    {
        $product = ServiceProduct::where('id', $id)->where('status', 1)->find();
        if (!$product) {
            return Result::error(40400, '服务不存在或已下架');
        }
        return Result::success($product);
    }

    public function hospitals()
    {
        return Result::success(Hospital::where('status', 1)->order('sort asc')->select());
    }

    public function departments(int $hospitalId)
    {
        return Result::success(\think\facade\Db::name('hospital_department')
            ->where('hospital_id', $hospitalId)->where('status', 1)->order('sort asc')->select());
    }
}
