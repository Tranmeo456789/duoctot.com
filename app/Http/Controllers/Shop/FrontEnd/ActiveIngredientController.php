<?php

namespace App\Http\Controllers\Shop\FrontEnd;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Model\Shop\CatalogModel;
use App\Model\Shop\UsersModel;
use App\Model\Shop\CommentModel;
use App\Http\Controllers\Shop\FrontEnd\ShopFrontEndController;
use App\Model\Shop\ActiveIngredientModel as MainModel;
use App\Model\Shop\CustomerFeedBackModel;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
class ActiveIngredientController extends ShopFrontEndController
{
    public function __construct()
    {
        $this->controllerName     = 'post';
        $this->pathViewController = "$this->moduleName.pages.$this->controllerName.";
        $this->pageTitle          = 'Tin tức';
        $this->model = new MainModel();
        parent::__construct();
    }
    public function index(Request $request){
        $items = $this->model->listItems( null , ['task' => 'frontend-list-items']);
        $itemNews = $this->model->listItems( ['take'=>5] , ['task' => 'frontend-list-items']);
        $catItems=(new CatalogModel)->listItems(null, ['task' => 'frontend-list-items']);
        foreach($catItems as $key=>$val){
            $catItems[$key]['post'] = $val->posts()->take(4)->get();
            if(count($catItems[$key]['post']) < 1){
                unset($catItems[$key]);
            }
        }
        return view($this->pathViewController . 'index',[
            'items' => $items,
            'itemNews' => $itemNews,
            'catItems' => $catItems
        ]);
    }
    public function lieuThuocTay(Request $request){
        $catItems=(new CatalogModel)->getCatLieuThuocTay();
        $keyCacheCatalogPost = 'duoctot_cache_catalog_post';
        $dataCacheCatalogPost = Cache::get($keyCacheCatalogPost);
        if (!empty($dataCacheCatalogPost)) {
            $items  = $dataCacheCatalogPost['items'];
            $catItems = $dataCacheCatalogPost['catItems'];
        } else{
            $items = $this->model->listItems( null , ['task' => 'frontend-list-items']);
            foreach($catItems as $key=>$val){
                $catItems[$key]['post'] = $val->posts()->take(16)->get();
            }
            $dataCacheCatalogPost = [
              'items'  => $items,
              'catItems'     => $catItems,
            ];
            Cache::put($keyCacheCatalogPost, $dataCacheCatalogPost, 100000000);
        }
        $title="Cắt liều thuốc tây cho dược sĩ";
        return view($this->pathViewController . 'lieu_thuoc_tay',[
            'items' => $items,
            'catItems' => $catItems,
            'title' => $title,
        ]);
    }
    public function indexWebView(Request $request){
        $items = $this->model->listItems( null , ['task' => 'frontend-list-items']);
        $itemNews = $this->model->listItems( ['take'=>5] , ['task' => 'frontend-list-items']);
        $catItems=(new CatalogModel)->listItems(null, ['task' => 'frontend-list-items']);
        foreach($catItems as $key=>$val){
            $catItems[$key]['post'] = $val->posts()->take(4)->get();
            if(count($catItems[$key]['post']) < 1){
                unset($catItems[$key]);
            }
        }
        return view($this->pathViewController . 'index_webview',[
            'items' => $items,
            'itemNews' => $itemNews,
            'catItems' => $catItems
        ]);
    }
    public function detail(Request $request){
        $slug = $request->slug;
        // Chuẩn hóa slug
        $slugNormalize = Str::slug($slug);
        // Nếu URL hiện tại không đúng chuẩn thì 301
        if ($slug !== $slugNormalize) {
            return redirect()->to(
                url('/hoat-chat/' . $slugNormalize . '.html'),
                301
            );
        }
        $session = $request->session();
        if ($session->has('user') && in_array($session->get('user')['is_admin'] ?? null, [1, 2])) {
            $item = $this->model->getItem(['slug' => $slug], ['task' => 'get-item']);
        } else {
            $item = $this->model->getItem(['slug' => $slug], ['task' => 'frontend-get-item']);
        }
        if (!$item) {
            return redirect()->route('home');
        }
        $listItemRelate = $this->model->where('id', '!=', $item['id'])->where('cat_post_id', $item['cat_post_id'])->take(4)->get();
        // $defaultApproverId = 1984152539;
        // $approver = null;
        // $approverId = $defaultApproverId; // mặc định
        // if (!empty($item) && !empty($item->approver_by)) {
        //     $temp = (new UsersModel)->getItem(
        //         ['user_id' => $item->approver_by],
        //         ['task' => 'get-item']
        //     );
        //     if (in_array($temp['user_type_id'] ?? 0, [2, 5])) {
        //         $approverId = $item->approver_by; // dùng approver của item
        //         $approver = $temp;
        //     }
        // }
        // if (empty($approver)) {
        //     $approver = (new UsersModel)->getItem(
        //         ['user_id' => $approverId],
        //         ['task' => 'get-item']
        //     );
        // }
        $approver = null;
        if (!empty($item) && !empty($item->approver_by)) {
            $user = (new UsersModel)->getItem(
                ['user_id' => $item->approver_by],
                ['task' => 'get-item']
            );
            if (!empty($user)) {
                $userType = isset($user['user_type_id']) ? $user['user_type_id'] : 0;
                if (in_array($userType, [2, 5])) {
                    $approver = $user;
                }
            }
        }
        // Đánh giá bài viết
        $ratingPost = (new CommentModel)->listItems(
            ['post_id' => $item['id'], 'rating' => 1],
            ['task' => 'list-items-frontend']
        );
        // Điểm đánh giá trung bình
        $averageRating = (new CommentModel)->averageRating(
            ['post_id' => $item['id']],
            ['task' => 'rating-star-average']
        ) ?? 0;
        // Tỷ lệ đánh giá theo số sao
        $ratingPercentages = (new CommentModel)->ratingPercentages(
            ['post_id' => $item['id']],
            ['task' => 'rating-percentage-star']
        ) ?? [];
        $imageThumb = route('home') . '/public' . $item['image'] ?? 'https://duoctot.com/images/shop/logo_duoctot.jpg';
        return view($this->pathViewController . 'detail',
            [
                'item' => $item,
                'listItemRelate' => $listItemRelate,            
                'approver' => $approver,            
                'imageThumb' => $imageThumb,
                'ratingPost' => $ratingPost,
                'averageRating' => $averageRating,
                'ratingPercentages' => $ratingPercentages         
            ]
        );
    }
    public function detail_webview(Request $request){
        $slug = $request->slug;
        $item= $this->model->getItem(['slug'=>$slug],['task' => 'frontend-get-item']);
        if (!$item) {
            return view('shop.frontend.pages.error.page_404'); ;
        }
        $listItemRelate = $this->model->where('id', '!=', $item['id'])->where('cat_post_id', $item['cat_post_id'])->take(4)->get();
        return view($this->pathViewController . 'detail_webview',
            [
                'item' => $item,
                'listItemRelate' => $listItemRelate,            
            ]
        );
    }
    public function listPostOfCat(Request $request){
        $slug = $request->slug;
        $itemCat= (new CatalogModel)->getItem(['name_url'=>$slug],['task' => 'frontend-get-item']);
        if (!$itemCat) {
            return redirect()->route('home'); 
        }
        $params['cat_post_id'] = $itemCat['id'];
        $listPostOfCat=$this->model->listItems( $params , ['task' => 'frontend-list-items']);
        return view($this->pathViewController . 'list_post_cat',
            [
                'items' => $listPostOfCat,
                'itemCat' => $itemCat
            ]
        );
    }
    public function feedBackCustomer(Request $request){
        $items = (new CustomerFeedBackModel)->listItems( null , ['task' => 'frontend-list-items']);
        $catItems=(new CatalogModel)->listItems(null, ['task' => 'frontend-list-items']);
        foreach($catItems as $key=>$val){
            $catItems[$key]['customerFeedBack'] = $val->customerFeedBack()->get();
            if(count($catItems[$key]['customerFeedBack']) < 1){
                unset($catItems[$key]);
            }
        }
        $title="Phản hồi từ Bệnh Nhân, Dược Sỹ và Bác Sỹ";
        return view($this->pathViewController . 'feedback_customer',[
            'items' => $items,
            'catItems' => $catItems,
            'title' => $title,
        ]);
    }
    public function Bruchure(){
        $title="Bruchure";
        return view($this->pathViewController . 'bruchure',[
            'title' => $title,
        ]);
    }
    public function addCommentPost(Request $request)
    {
        $params = [];
        $params['user_id'] = $request->input('userId');
        $params['post_id'] = $request->input('postId');
        $params['content'] = $request->input('content');
        $params['fullname'] = $request->input('fullname');
        $params['phone'] = $request->input('phone');
        $params['parent_id'] = $request->input('parentid');
        $params['rating'] = $request->input('rating') ?? null;
        $params['albumImage'] = $request->file('albumImage') ?? null;
        (new CommentModel)->saveItem($params, ['task' => 'add-item']);
        $ratingPost = (new CommentModel)->listItems(
            ['post_id' => $params['post_id'], 'rating' => 1],
            ['task' => 'list-items-frontend']
        );
        $averageRating = (new CommentModel)->averageRating(
            ['post_id' => $params['post_id']],
            ['task' => 'rating-star-average']
        ) ?? 0;
        $ratingPercentages = (new CommentModel)->ratingPercentages(
            ['post_id' => $params['post_id']],
            ['task' => 'rating-percentage-star']
        ) ?? [];
        return view(
            "$this->moduleName.pages.post.child_detail.content_rating_post",
            compact('ratingPost', 'averageRating', 'ratingPercentages')
        );
    }
}
