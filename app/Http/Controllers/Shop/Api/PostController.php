<?php
namespace App\Http\Controllers\Shop\Api;
use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Shop\Api\ApiController;
use App\Model\Shop\AffiliateProductModel;
use App\Model\Shop\PostModel as MainModel;
use App\Model\Shop\QuangCaoModel;
use App\Model\Shop\CatalogModel;
use \Firebase\JWTCustom\JWTCustom as JWTCustom;
use Illuminate\Support\Str;
class PostController extends ApiController
{
    protected $limit;

    public function __construct(Request $request)
    {
        $this->limit = isset($request->limit) ? $request->limit : 50;
        $this->model = new MainModel();
    }
    public function getListPost(Request $request){
        $params=[];
        if(isset($request->catPostId)){
            $params['cat_post_id']=$request->catPostId;
        }
        $params['page']=$request->page ?? 1;
        $params['perPage']=$request->perPage ?? 20;
        $this->res['data'] = null;
        $this->res['data']  = $this->model->listItems($params,['task'=>'frontend-list-items-api']);
        return $this->setResponse($this->res);
    }
    public function detailPost(Request $request){
        $params=[];
        if(isset($request->idPost)){
            $params['id']=$request->idPost;
        }
        $this->res['data'] = null;
        $this->res['data']  = $this->model->getItem($params,['task'=>'get-item']);
        return $this->setResponse($this->res);
    }
    public function getListBannerPageHome(Request $request){
        $params=[];
        $params['group_id'] = [14,15,16,17,18,19,20,21,22,23,24,25,26,27,28,29,30];
        $urlImage = asset('laravel-filemanager/fileUpload/banner/');
        $listBannerPageHome = (new QuangCaoModel)->listItems($params,['task'=>'list-items-api']);
        if($listBannerPageHome){
            foreach($listBannerPageHome as $key => $value){
                $listBannerPageHome[$key]['urlImage'] = $urlImage.'/'.$value['banner_mobile'];
                unset($listBannerPageHome[$key]['banner_mobile']);
            }
        }
        $this->res['data']  = $listBannerPageHome;
        return $this->setResponse($this->res);
    }
    
    public function savePost(Request $request)
    {
        try {
            // 1. Lấy dữ liệu gửi lên
            $params = $request->all();
            // 2. Chọn danh mục bài viết
            $params['cat_post_id'] = $request->cat_post_id ?? 1;
            $catPost = (new CatalogModel)->getItem(
                ['id' => $params['cat_post_id']],
                ['task' => 'get-item']
            );
            if (empty($catPost)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Danh mục không tồn tại'
                ], 404);
            }
            // Xử lý upload ảnh thumbnail
            if ($request->hasFile('new_image_name')) {
                $file = $request->file('new_image_name');
                $ext = strtolower($file->getClientOriginalExtension());
                $mime = $file->getMimeType();
                if (
                    !in_array($ext, ['jpg', 'jpeg', 'png', 'gif']) ||
                    !in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])
                ) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File ảnh không hợp lệ'
                    ], 400);
                }
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('fileUpload/post'), $fileName);
                $params['image'] = '/fileUpload/post/' . $fileName;
            }
            // 3. Tạo slug nếu chưa có
            $params['slug'] = !empty($params['slug'])
                ? Str::slug($params['slug'])
                : Str::slug($params['title'] ?? '');
            // 4. Nếu slug trùng thì tự động thêm thời gian
            $baseSlug = $params['slug'];
            if (\DB::table('posts')->where('slug', $params['slug'])->exists()) {
                $params['slug'] = $baseSlug . '-' . time();
            }
            // 5. Tạo key_search
            $params['key_search'] = implode(' ', [
                $params['title'] ?? '',
                $catPost['name'] ?? ''
            ]);
            // 6. Thiết lập thông tin ảnh theo tiêu đề
            $params['alt_image'] = $params['title'] ?? '';
            $params['title_image'] = $params['title'] ?? '';
            // 7. Không cho API tự quyết định các trường hệ thống
            unset(
                $params['id'],
                $params['status_post'],
                $params['approver_by'],
                $params['admin_approves'],
                $params['created_at'],
                $params['updated_at']
            );
            // Gán người tạo và người cập nhật
            $params['created_by'] = 864108757;
            // Tạo thông tin Session cho API SEO Agent
            \Session::put('user', [
                'user_id' => 864108757
            ]);
            // 8. Lưu bài viết
            $this->model->saveItem($params, [
                'task' => 'add-item'
            ]);
            // 9. Trả kết quả
            return response()->json([
                'success'     => true,
                'message'     => 'Thêm bài viết thành công',
                'status_post' => 'cho_kiem_duyet',
                'cat_post_id' => $params['cat_post_id'],
                'slug'        => $params['slug']
            ]);
        } catch (\Exception $e) {
            \Log::error('SEO Agent savePost error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ], 500);
        }
    }

    public function updatePost(Request $request)
    {
        try {
            // 1. Lấy ID bài viết cần cập nhật
            $id = intval($request->id);
            if ($id <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng cung cấp ID bài viết'
                ], 400);
            }
            // 2. Kiểm tra bài viết có tồn tại không
            $item = $this->model->getItem(
                ['id' => $id],
                ['task' => 'get-item']
            );
            if (empty($item)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy bài viết'
                ], 404);
            }
            // 3. Chỉ nhận các trường được phép cập nhật
            $allowedFields = [
                'title',
                'title_short',
                'meta_keywords',
                'description',
                'content',
                'slug',
                'cat_post_id'
            ];
            $params = [];
            foreach ($allowedFields as $field) {
                if ($request->has($field)) {
                    $params[$field] = $request->input($field);
                }
            }
            // Xử lý upload ảnh thumbnail mới
        if ($request->hasFile('new_image_name')) {
            $file = $request->file('new_image_name');
            $ext = strtolower($file->getClientOriginalExtension());
            $mime = $file->getMimeType();
            if (
                !in_array($ext, ['jpg', 'jpeg', 'png', 'gif']) ||
                !in_array($mime, ['image/jpeg', 'image/png', 'image/gif'])
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'File ảnh không hợp lệ'
                ], 400);
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('fileUpload/post'), $fileName);
            $params['image'] = '/fileUpload/post/' . $fileName;
        }
            // 4. Giữ ID bài viết cần cập nhật
            $params['id'] = $id;
            // 5. Xác định tiêu đề sau khi cập nhật
            $title = $params['title'] ?? $item['title'];
            // 6. Xác định danh mục
            $catPostId = $params['cat_post_id'] ?? $item['cat_post_id'];
            $catPost = (new CatalogModel)->getItem(
                ['id' => $catPostId],
                ['task' => 'get-item']
            );
            if (empty($catPost)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Danh mục không tồn tại'
                ], 404);
            }
            $params['cat_post_id'] = $catPostId;

            // 7. Chỉ tạo lại slug khi có gửi slug lên
            if (isset($params['slug'])) {
                $params['slug'] = Str::slug($params['slug']);
            }
            // 8. Kiểm tra slug trùng với bài viết khác
            if (isset($params['slug'])) {
                $baseSlug = $params['slug'];
                $slugExists = \DB::table('posts')
                    ->where('slug', $params['slug'])
                    ->where('id', '<>', $id)
                    ->exists();
                if ($slugExists) {
                    $params['slug'] = $baseSlug . '-' . time();
                }
            }
            // 9. Cập nhật key_search
            $params['key_search'] = implode(' ', [
                $title,
                $catPost['name'] ?? ''
            ]);
            // 10. Cập nhật thông tin ảnh theo tiêu đề
            $params['alt_image'] = $title;
            $params['title_image'] = $title;
            // 11. Không cho API tự thay đổi các trường hệ thống
            unset(
                $params['status_post'],
                $params['approver_by'],
                $params['admin_approves'],
                $params['created_at'],
                $params['updated_at']
            );
            $params['updated_by'] = 864108757;
            // Tạo thông tin Session cho API SEO Agent
            \Session::put('user', [
                'user_id' => 864108757
            ]);
            // 12. Cập nhật bài viết theo ID
            $this->model->saveItem($params, [
                'task' => 'edit-item'
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật bài viết thành công',
                'id' => $id,
                'slug' => $params['slug'] ?? $item['slug'],
                'cat_post_id' => $catPostId
            ]);

        } catch (\Exception $e) {
            \Log::error('SEO Agent updatePost error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
