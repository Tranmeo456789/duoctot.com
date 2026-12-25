<?php

namespace App\Http\Controllers\Shop\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Shop\Api\ApiController;
use App\Model\Shop\ActiveIngredientModel as MainModel;
use App\Model\Shop\CatalogModel;
use App\Model\Shop\QuangCaoModel;
use Illuminate\Support\Str;

class ActiveIngredientController extends ApiController
{
    protected $limit;

    public function __construct(Request $request)
    {
        $this->limit = isset($request->limit)
            ? intval($request->limit)
            : 50;
        $this->model = new MainModel();
    }
    /**
     * 1. Lấy danh sách Hoạt chất.
     *
     * GET /api/active-ingredient/getListActiveIngredient
     */
    public function getListActiveIngredient(Request $request)
    {
        $params = array();
        $params['page'] = isset($request->page)
            ? intval($request->page)
            : 1;
        $params['perPage'] = isset($request->perPage)
            ? intval($request->perPage)
            : 20;
        // Chỉ lấy dữ liệu thuộc danh mục Hoạt chất ID 1
        $params['cat_post_id'] = 1;
        $this->res['data'] = null;
        $this->res['data'] = $this->model->listItems(
            $params,
            array('task' => 'frontend-list-items-api')
        );
        return $this->setResponse($this->res);
    }
    /**
     * 2. Lấy chi tiết Hoạt chất.
     *
     * GET /api/active-ingredient/detailActiveIngredient?idActiveIngredient=1
     */
    public function detailActiveIngredient(Request $request)
    {
        $params = array();
        if (isset($request->idActiveIngredient)) {
            $params['id'] = intval($request->idActiveIngredient);
        }
        $this->res['data'] = null;
        $this->res['data'] = $this->model->getItem(
            $params,
            array('task' => 'get-item')
        );
        return $this->setResponse($this->res);
    }
    /**
     * 3. Lấy danh sách banner trang chủ.
     *
     * GET /api/active-ingredient/getListBannerPageHome
     *
     * Sử dụng dữ liệu banner chung của website.
     */
    public function getListBannerPageHome(Request $request)
    {
        $params = array();
        $params['group_id'] = array(
            14, 15, 16, 17, 18, 19, 20, 21,
            22, 23, 24, 25, 26, 27, 28, 29, 30
        );
        $urlImage = asset(
            'laravel-filemanager/fileUpload/banner/'
        );
        $listBannerPageHome = (new QuangCaoModel)->listItems(
            $params,
            array('task' => 'list-items-api')
        );
        if ($listBannerPageHome) {
            foreach ($listBannerPageHome as $key => $value) {
                $listBannerPageHome[$key]['urlImage'] =
                    $urlImage . '/' . $value['banner_mobile'];
                unset(
                    $listBannerPageHome[$key]['banner_mobile']
                );
            }
        }
        $this->res['data'] = $listBannerPageHome;
        return $this->setResponse($this->res);
    }
    /**
     * 4. Thêm Hoạt chất mới.
     *
     * POST /api/active-ingredient/saveActiveIngredient
     */
    public function saveActiveIngredient(Request $request)
    {
        try {
            // 1. Chỉ nhận những trường nội dung được phép
            $allowedFields = array(
                'title',
                'title_short',
                'meta_keywords',
                'description',
                'content',
                'slug',
                'product_relate'
            );
            $params = array();
            foreach ($allowedFields as $field) {
                if ($request->has($field)) {
                    $params[$field] = $request->input($field);
                }
            }
            // 2. Kiểm tra tiêu đề
            if (
                !isset($params['title']) ||
                trim($params['title']) === ''
            ) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Vui lòng nhập tên Hoạt chất'
                ), 400);
            }
            // 3. Danh mục Hoạt chất cố định bằng 1
            $params['cat_post_id'] = 1;
            $catPost = (new CatalogModel)->getItem(
                array('id' => 1),
                array('task' => 'get-item')
            );
            if (empty($catPost)) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Danh mục Hoạt chất ID 1 không tồn tại'
                ), 404);
            }
            // 4. Tạo slug
            $params['slug'] = !empty($params['slug'])
                ? Str::slug($params['slug'])
                : Str::slug($params['title']);
            if (empty($params['slug'])) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Không thể tạo slug Hoạt chất'
                ), 400);
            }
            // 5. Kiểm tra slug trùng
            $baseSlug = $params['slug'];
            if (
                \DB::table('active_ingredients')
                    ->where('slug', $params['slug'])
                    ->exists()
            ) {
                $params['slug'] = $baseSlug . '-' . time();
            }
            // 6. Tạo key_search
            $params['key_search'] = implode(' ', array(
                $params['title'],
                isset($catPost['name'])
                    ? $catPost['name']
                    : ''
            ));
            // 7. Thiết lập trạng thái chờ kiểm duyệt
            $params['status_post'] = 'cho_kiem_duyet';
            // 8. Không cho API tự quyết định trường hệ thống
            unset(
                $params['id'],
                $params['approver_by'],
                $params['admin_approves'],
                $params['score_seo'],
                $params['created_at'],
                $params['updated_at'],
                $params['created_by'],
                $params['updated_by']
            );
            // 9. Gán người tạo
            $params['created_by'] = 864108757;
            // 10. Tạo Session cho API
            \Session::put('user', array(
                'user_id' => 864108757
            ));
            // 11. Lưu Hoạt chất
            $this->model->saveItem(
                $params,
                array('task' => 'add-item')
            );
            // 12. Trả kết quả
            return response()->json(array(
                'success' => true,
                'message' => 'Thêm Hoạt chất thành công',
                'status_post' => 'cho_kiem_duyet',
                'cat_post_id' => 1,
                'slug' => $params['slug']
            ));
        } catch (\Exception $e) {
            \Log::error(
                'API saveActiveIngredient error: ' .
                $e->getMessage()
            );
            return response()->json(array(
                'success' => false,
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ), 500);
        }
    }
    /**
     * 5. Cập nhật Hoạt chất.
     *
     * POST /api/active-ingredient/updateActiveIngredient
     */
    public function updateActiveIngredient(Request $request)
    {
        try {
            // 1. Lấy ID Hoạt chất
            $id = intval($request->input('id'));
            if ($id <= 0) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Vui lòng cung cấp ID Hoạt chất'
                ), 400);
            }
            // 2. Kiểm tra Hoạt chất tồn tại
            $item = $this->model->getItem(
                array('id' => $id),
                array('task' => 'get-item')
            );
            if (empty($item)) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Không tìm thấy Hoạt chất'
                ), 404);
            }
            // 3. Chỉ nhận các trường được phép cập nhật
            $allowedFields = array(
                'title',
                'title_short',
                'meta_keywords',
                'description',
                'content',
                'slug',
                'product_relate'
            );
            $params = array();
            foreach ($allowedFields as $field) {
                if ($request->has($field)) {
                    $params[$field] = $request->input($field);
                }
            }
            // Kiểm tra định dạng product_relate
            if (isset($params['product_relate'])) {
                $productRelate = trim($params['product_relate']);

                if (
                    $productRelate !== '' &&
                    !preg_match('/^\d+(\|\d+)*$/', $productRelate)
                ) {
                    return response()->json(array(
                        'success' => false,
                        'message' => 'product_relate không đúng định dạng'
                    ), 400);
                }

                $params['product_relate'] = $productRelate === ''
                    ? null
                    : $productRelate;
            }

            // 4. Xác định tiêu đề
            $title = isset($params['title'])
                ? $params['title']
                : $item['title'];
            if (trim($title) === '') {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Tên Hoạt chất không được để trống'
                ), 400);
            }
            // 5. Danh mục Hoạt chất luôn cố định bằng 1
            $catPost = (new CatalogModel)->getItem(
                array('id' => 1),
                array('task' => 'get-item')
            );
            if (empty($catPost)) {
                return response()->json(array(
                    'success' => false,
                    'message' => 'Danh mục Hoạt chất ID 1 không tồn tại'
                ), 404);
            }
            $params['cat_post_id'] = 1;
            // 6. Chỉ tạo lại slug khi API gửi slug lên
            if (isset($params['slug'])) {
                $params['slug'] = Str::slug($params['slug']);
                if (empty($params['slug'])) {
                    return response()->json(array(
                        'success' => false,
                        'message' => 'Slug không hợp lệ'
                    ), 400);
                }
                // 7. Kiểm tra slug trùng với Hoạt chất khác
                $baseSlug = $params['slug'];
                $slugExists = \DB::table('active_ingredients')
                    ->where('slug', $params['slug'])
                    ->where('id', '<>', $id)
                    ->exists();
                if ($slugExists) {
                    $params['slug'] = $baseSlug . '-' . time();
                }
            }
            // 8. Cập nhật key_search
            $params['key_search'] = implode(' ', array(
                $title,
                isset($catPost['name'])
                    ? $catPost['name']
                    : ''
            ));
            // 9. Không cho API thay đổi trường hệ thống
            unset(
                $params['status_post'],
                $params['approver_by'],
                $params['admin_approves'],
                $params['score_seo'],
                $params['created_at'],
                $params['updated_at'],
                $params['created_by'],
                $params['updated_by']
            );
            $params['id'] = $id;
            $params['updated_by'] = 864108757;
            // 10. Tạo Session cho API
            \Session::put('user', array(
                'user_id' => 864108757
            ));
            // 11. Cập nhật Hoạt chất
            $this->model->saveItem(
                $params,
                array('task' => 'edit-item')
            );
            // 12. Trả kết quả
            return response()->json(array(
                'success' => true,
                'message' => 'Cập nhật Hoạt chất thành công',
                'id' => $id,
                'slug' => isset($params['slug'])
                    ? $params['slug']
                    : $item['slug'],
                'cat_post_id' => 1
            ));

        } catch (\Exception $e) {
            \Log::error(
                'API updateActiveIngredient error: ' .
                $e->getMessage()
            );
            return response()->json(array(
                'success' => false,
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ), 500);
        }
    }
}
