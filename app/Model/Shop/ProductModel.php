<?php

namespace App\Model\Shop;
use Session;
use App\Http\Requests\Request;
use Illuminate\Database\Eloquent\Model;
use App\Model\Shop\BackEndModel;
use App\Model\Shop\WarehouseModel;
use App\Model\Shop\CatProductModel;
use App\Model\Shop\TrademarkModel;
use App\Model\Shop\UsersModel;
use App\Model\Shop\QuestionModel;
use Illuminate\Support\Facades\Cache;
use App\Helpers\HttpClient;
use Illuminate\Support\Str;
use DB;
class ProductModel extends BackEndModel
{
    protected $casts = [
        'featurer' => 'array',
        'sell_area' => 'array',
        'list_prices'   => 'array'
    ];
    public function __construct()
    {
        $this->table               = 'products';
        $this->controllerName      = 'product';
        $this->folderUpload        = 'product';
        $filedSearch               = array_key_exists($this->controllerName, config('myconfig.config.search')) ? $this->controllerName : 'default';
        $this->fieldSearchAccepted = array_diff(config('myconfig.config.search.' . $filedSearch),['all']);
        $this->crudNotAccepted     = ['_token', 'btn_save','file-del','files','new_image_name'];
    }
    public function scopeOfCollaboratorCode($query)
    {
        if (\Session::has('user')){
            $user = \Session::get('user');
            $refer_id = $user->refer_id ;
            $collaborator = CollaboratorsUserModel::where('code',$refer_id)->first();
            if ($collaborator)  {
                $collaborator_code = $collaborator->code;
                $arrUserID = CollaboratorsClinicDoctor::select("user_id")
                                ->where("collaborators_clinic_doctor.collaborator_code",$collaborator_code)
                                ->first();
                if (!empty($arrUserID)) {
                    $query->whereIn('user_id',$arrUserID->user_id);
                }
            }
        }
        return $query;
    }
    public function scopeOfUser($query)
    {
        if (\Session::has('user')){
            $user = \Session::get('user');
            if($user['is_admin']==1 || $user['is_admin']==2){
                return  $query;
            }else{
                return  $query->where('user_id',$user->user_id);
            }
        }
        return $query;
    }
    public function scopeUserLogin($query)
    {
        $user = \Session::get('user');
        if (\Session::has('user') && $user['user_id']!=1124149617){
            return $query;
        }else{
            return $query->where('id', '>', 1900)->where('id', '<', 1911);
        }
        return $query;
    }
    public function listItems($params = null, $options = null)
    {
        $result = null;
        $user = Session::get('user');
        if ($options['task'] == "user-list-items") {
            $query = $this::with('unitProduct')
                            ->select('id','name','type','code','cat_product_id','producer_id',
                                    'tick','type_price','price','price_vat','percent_discount','coefficient',
                                    'type_vat','packing','expiration_date','unit_id','sell_area','amout_max',
                                    'inventory','inventory_min','general_info','prescribe','dosage','trademark_id',
                                    'dosage_forms','country_id','specification','benefit','elements',
                                    'preserve','note','image','featurer','long','user_id','status_product','slug','wide','high',
                                    'mass','quantity_in_stock','prescription_drug','discount_ref','discount_tdoctor','created_at','updated_by', 'updated_at','show_price','approver_by','admin_approves','score_seo')
                                    ->ofUser();
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if ((isset($params['filter']['status_product'])) && ($params['filter']['status_product'] != 'all')) {
                $query = $query->where('status_product',$params['filter']['status_product']);
            }
            if (isset($params['search']['value']) && ($params['search']['value'] !== "")) {
                // 1. Loại bỏ thẻ HTML/PHP/JS nếu có (chống XSS, chống nhúng mã độc)
                $cleanValue = strip_tags($params['search']['value']);
                // 2. Loại bỏ khoảng trắng thừa đầu/cuối
                $cleanValue = trim($cleanValue);
                // 3. Escape ký tự đặc biệt riêng của LIKE (% và _ là wildcard trong SQL LIKE)
                $cleanValue = str_replace(['%', '_'], ['\%', '\_'], $cleanValue);
                // 4. Giới hạn độ dài tối đa để tránh spam chuỗi quá dài gây chậm query
                $cleanValue = mb_substr($cleanValue, 0, 255);
                $searchValue = '%' . $cleanValue . '%';
                if ($params['search']['field'] == "all") {
                    $query->where(function ($query) use ($searchValue) {
                        foreach ($this->fieldSearchAccepted as $column) {
                            $query->orWhereRaw("LOWER($column) LIKE BINARY LOWER(?)", [$searchValue]);
                        }
                    });
                } else if (in_array($params['search']['field'], $this->fieldSearchAccepted)) {
                    $query->whereRaw(
                        "LOWER({$params['search']['field']}) LIKE BINARY LOWER(?)",
                        [$searchValue]
                    );
                }
            }
            $query->orderBy('updated_at', 'desc');
            if (isset($params['pagination']['totalItemsPerPage'])){
                $result =  $query->paginate($params['pagination']['totalItemsPerPage']);
            }else{
                $result = $query->get();
            }
        }
        if ($options['task'] == "user-list-items-simple-affiliate") {
            $query = $this::with('unitProduct')
                            ->select('id','slug','name','price','image','discount_ref','discount_tdoctor','created_at', 'updated_at')->where('status_product','da_duyet');
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if ((isset($params['filter']['status_product'])) && ($params['filter']['status_product'] != 'all')) {
                $query = $query->where('status_product',$params['filter']['status_product']);
            }
            if (isset($params['search']['value']) && ($params['search']['value'] !== ""))  {
                if($params['search']['field'] == "all") {
                    $query->where(function($query) use ($params){
                        foreach($this->fieldSearchAccepted as $column){
                            $query->orWhereRaw("LOWER($column)" . ' LIKE BINARY ' .  "LOWER('%{$params['search']['value']}%')" );
                        }
                    });
                } else if(in_array($params['search']['field'], $this->fieldSearchAccepted)) {
                        $query->whereRaw("LOWER({$params['search']['field']})" . " LIKE BINARY " .  "LOWER('%{$params['search']['value']}%')" );
                }
            }
            $query->orderBy('created_at', 'desc');
            if (isset($params['pagination']['totalItemsPerPage'])){
                $result =  $query->paginate($params['pagination']['totalItemsPerPage']);
            }else{
                $result = $query->get();
            }
        }
        if ($options['task'] == "user-list-items-simple-affiliate-order-by-click") {
            $query = $this::with('unitProduct')
                         ->select('products.id', 'slug', 'name', 'price', 'image', 'discount_ref', 'discount_tdoctor', 'created_at', 'updated_at')
                         ->leftJoin('affiliate_product', 'products.id', '=', 'affiliate_product.product_id') // LEFT JOIN với affiliate_product
                         // Tính tổng số click cho sản phẩm của user, trả về 0 khi không có click
                         ->selectRaw('IFNULL(SUM(CASE WHEN affiliate_product.user_id = ? THEN affiliate_product.sum_click ELSE 0 END), 0) as sum_click', [$params['user_id']])
                         ->where('products.status_product', 'da_duyet'); // Lọc các sản phẩm đã duyệt
            // Lọc theo nhóm sản phẩm nếu có
            if (isset($params['group_id'])) {
                $query->whereIn('products.id', $params['group_id']);
            }
            // Lọc theo trạng thái sản phẩm nếu có
            if ((isset($params['filter']['status_product'])) && ($params['filter']['status_product'] != 'all')) {
                $query->where('products.status_product', $params['filter']['status_product']);
            }
            // Lọc theo tìm kiếm nếu có
            if (isset($params['search']['value']) && ($params['search']['value'] !== "")) {
                if ($params['search']['field'] == "all") {
                    $query->where(function ($query) use ($params) {
                        foreach ($this->fieldSearchAccepted as $column) {
                            $query->orWhereRaw("LOWER($column)" . ' LIKE BINARY ' . "LOWER('%{$params['search']['value']}%')");
                        }
                    });
                } else if (in_array($params['search']['field'], $this->fieldSearchAccepted)) {
                    $query->whereRaw("LOWER({$params['search']['field']})" . " LIKE BINARY " . "LOWER('%{$params['search']['value']}%')");
                }
            }
            // Nhóm theo sản phẩm để tính tổng số click
            $query->groupBy('products.id') // Nhóm theo id sản phẩm để tính tổng click
                  ->orderByDesc('sum_click'); // Sắp xếp theo tổng số click giảm dần
            // Nếu không có phân trang, lấy tất cả sản phẩm
            if (isset($params['pagination']['totalItemsPerPage'])) {
                $result = $query->paginate($params['pagination']['totalItemsPerPage']);
            } else {
                // Nếu không có phân trang, lấy tất cả sản phẩm
                $result = $query->get();
            }
        }
        if ($options['task'] == "user-list-items-in-warehouse") {
            $query = $this::with('productWarehouse')
                            ->select('id','name','code','image','quantity_in_stock','slug')
                            ->ofUser();
            $result =  $query->orderBy('id', 'desc')
                              ->paginate($params['pagination']['totalItemsPerPage']);
        }
        if ($options['task'] == "user-list-items-in-warehouse-no-pagination") {
            $query = $this::with('productWarehouse')
                            ->select('id','name','code','price','image','quantity_in_stock','user_id','slug')
                            ->ofUser();
            $result =  $query->orderBy('id', 'desc')
                              ->get();
        }
        if ($options['task'] == 'user-list-all-items'){
            $result = $this::selectRaw("id as product_id")
                                    ->ofUser()
                                    ->get()
                                    ->toArray();
        }
        if ($options['task'] == "frontend-list-items") {
            $query = $this::with('unitProduct')->select('id','name','price','percent_discount','unit_id','specification','image','slug','discount_ref','show_price','trademark_id','country_id','alt_image','title_image','prescription_drug','hidden_cart')
                                ->where('status_product','da_duyet');
            if (isset($params['cat_product_id']) && ($params['cat_product_id'] != 0)){
                $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']));
            }
            if (isset($params['type'])){
                $query->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))");
            }
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if(isset($params['user_id'])){
                $query->where('user_id',$params['user_id']);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            if (isset($params['group_trademark'])){
                $query->whereIn('trademark_id',$params['group_trademark']);
            }
            if (isset($params['group_country'])){
                $query->whereIn('country_id',$params['group_country']);
            }
            if(isset($params['order_by'])){
                if($params['order_by']==='gia_thap'){
                    $query->orderBy('price', 'asc');
                }elseif($params['order_by']==='gia_cao'){
                    $query->orderBy('price', 'desc');
                }else{
                    $query->orderBy('id', 'desc');
                }
            }else{
                $query->orderBy('id', 'desc');
            }
            if(isset($params['limit'])){
                $result=$query->paginate($params['limit']);
            }else{
                $result =  $query->get();
            }
        }
        if ($options['task'] == "frontend-list-items-api") {
            $query = $this::with('unitProduct')->select('id','name','price','percent_discount','unit_id','image','slug','show_price','hidden_cart')
                                ->where('status_product','da_duyet');
            if (isset($params['cat_product_id']) && ($params['cat_product_id'] != 0)){
                $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']));
            }
            if (isset($params['group_id'])) {
                $query->whereIn('id', $params['group_id']);
            }
            if (isset($params['type'])){
                $query->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))");
            }
            if (isset($params['user_id'])) {
                $query->orWhere([
                    ['user_id', $params['user_id']]
                ]);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            if (isset($params['group_trademark'])){
                $query->whereIn('trademark_id',$params['group_trademark']);
            }
            if (isset($params['group_country'])){
                $query->whereIn('country_id',$params['group_country']);
            }
            if (isset($params['keyword'])) {
                $keyword = $params['keyword'];
                $keyword = strip_tags($keyword);
                $keyword = preg_replace('/[^\p{L}\p{N}\s]/u', '', $keyword);
                $keywords = array_filter(explode(' ', trim($keyword)));
                $keywords = array_values($keywords);
                $results = $query->where(function ($query) use ($keywords) {
                    foreach ($keywords as $word) {
                        $query->where(function ($query) use ($word) {
                            $query->orWhere('name', 'LIKE', "%{$word}%")
                                ->orWhere('keyword_search', 'LIKE', "%{$word}%");
                        });
                    }
                })->get();
                $results = $results->map(function ($result) use ($keywords) {
                    $score = collect($keywords)->sum(function ($word) use ($result) {
                        return mb_stripos($result->name, $word, 0, 'UTF-8') !== false ? mb_strlen($word, 'UTF-8') : 0;
                    });
                    return ['score' => $score, 'result' => $result];
                });
                $results = $results->sortByDesc('score')->pluck('result');
            }
            if(isset($params['order_by'])){
                if($params['order_by']==='gia_thap'){
                    $query->orderBy('price', 'asc');
                }elseif($params['order_by']==='gia_cao'){
                    $query->orderBy('price', 'desc');
                }else{
                    $query->orderBy('id', 'desc');
                }
            }else{
                $query->orderBy('id', 'desc');
            }
            if (isset($params['page'])) {
                $currentPage = isset($params['page']) ? (int)$params['page'] : 1;
                $perPage = isset($params['perPage']) ? (int)$params['perPage'] : 20;
                $result = $query->paginate($perPage, ['*'], 'page', $currentPage);
            } else {
                $result = $query->get();
            }
        }
        if ($options['task'] == "list-items-search-api") {
            $query = $this::with('unitProduct')->select('id','name','price','percent_discount','unit_id','image','slug','show_price','prescription_drug','hidden_cart')
                ->where('status_product','da_duyet');
            if (isset($params['keyword'])) {
                $keyword = $params['keyword'];
                $keyword = strip_tags($keyword);
                $keyword = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $keyword);
                $keywords = array_filter(explode(' ', trim($keyword)));
                $keywords = array_values($keywords);
                // Lọc kết quả theo từ khóa
                $results = $query->where(function ($query) use ($keywords) {
                    foreach ($keywords as $word) {
                        $query->where(function ($query) use ($word) {
                            $query->orWhere('name', 'LIKE', "%{$word}%")
                                ->orWhere('benefit', 'LIKE', "%{$word}%")
                                ->orWhere('keyword_search', 'LIKE', "%{$word}%");
                        });
                    }
                })->get();
                // Xử lý điểm số
                $results = $results->map(function ($result) use ($keywords) {
                    $score = collect($keywords)->sum(function ($word) use ($result) {
                        return mb_stripos($result->name, $word, 0, 'UTF-8') !== false ? mb_strlen($word, 'UTF-8') : 0;
                    });
                    return ['score' => $score, 'result' => $result];
                });
                // Sắp xếp kết quả theo điểm số giảm dần
                $results = $results->sortByDesc('score')->pluck('result');
                // Xử lý phân trang
                if (isset($params['page'])) {
                    $currentPage = (int) $params['page']; // Trang hiện tại
                    $perPage = isset($params['perPage']) ? (int)$params['perPage'] : 100; 
                    // Phân trang trên bộ kết quả đã được xử lý
                    $result = new \Illuminate\Pagination\LengthAwarePaginator(
                        $results->forPage($currentPage, $perPage),  // Cắt phần tử cho trang hiện tại
                        $results->count(),  // Tổng số kết quả
                        $perPage,  // Số phần tử mỗi trang
                        $currentPage,  // Trang hiện tại
                        ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]  // Đường dẫn cho các trang
                    );
                } else {
                    // Nếu không có tham số phân trang, trả về toàn bộ kết quả
                    $result = $results->all();
                }
            }
        }
        if ($options['task'] == "frontend-list-items-feature-api") {
            $query = $this::with('unitProduct')->select('id','name','price','percent_discount','unit_id','image','slug','show_price')->where('status_product','da_duyet');
            if (isset($params['type'])){
                $query->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))");
            }
            if (isset($params['take'])) {
                $query->orderBy('id', 'desc')->take($params['take']);
            }
            $result = $query->get();
        }
        if ($options['task'] == "frontend-list-items-feature-api-login") {
            $query = $this::with('unitProduct')->select('id','name','price','percent_discount','unit_id','image','slug','show_price')->where('status_product','da_duyet');
            if (isset($params['group_id'])) {
                $query->whereIn('id', $params['group_id']);
            }
            if (isset($params['type'])) {
                $query->orWhere(function($query) use ($params) {
                    $query->where('status_product', 'da_duyet')
                          ->whereRaw("FIND_IN_SET('\"{$params['type']}\"', REPLACE(REPLACE(`featurer`, '[',''),']',''))");
                });
            }
            if (isset($params['take'])) {
                $query->orderBy('id', 'desc')->take($params['take']);
            }
            $result = $query->orderBy('id', 'desc')->get();
        }
        if ($options['task'] == "frontend-list-item-shop") {
            $query = $this::with('unitProduct')->select('id', 'name', 'type', 'code', 'cat_product_id', 'price', 'percent_discount', 'unit_id', 'specification', 'image', 'user_id', 'featurer', 'slug', 'discount_ref','show_price','alt_image','title_image','prescription_drug','hidden_cart')
                ->where('status_product', 'da_duyet');
            if (isset($params['group_id'])) {
                $query->whereIn('id', $params['group_id']);
            }
            if (isset($params['user_id'])) {
                $query->orWhere([
                    ['user_id', $params['user_id']],
                    ['status_product', 'da_duyet']
                ]);
            }
            if (isset($params['offset'])) {
                $query->skip($params['offset']);
            }
            if (isset($params['take'])) {
                $query->take($params['take']);
            }
            // Nếu có tham số random, lấy sản phẩm ngẫu nhiên
            if (!empty($params['random']) && $params['random'] === true) {
                $query->inRandomOrder();
            } else {
                $query->orderBy('id', 'desc');
            }
            $result = $query->get();
        }
        if ($options['task'] == "frontend-list-item-shop-api") {
            $query = $this::select('id', 'name', 'code', 'cat_product_id', 'price', 'unit_id', 'image', 'user_id','show_price')
            ->where('status_product', 'da_duyet');
            if (isset($params['group_id'])) {
                $query->whereIn('id', $params['group_id']);
            }
            if (isset($params['user_id'])) {
                $query->orWhere([
                    ['user_id', $params['user_id']],
                    ['status_product', 'da_duyet']
                ]);
            }
            if (isset($params['offset'])) {
                $query->skip($params['offset']);
            }
            if (isset($params['take'])) {
                $query->take($params['take']);
            }
            if (isset($params['page'])) {
                $currentPage = isset($params['page']) ? (int)$params['page'] : 1;
                $perPage = isset($params['perPage']) ? (int)$params['perPage'] : 20;
                $result = $query->paginate($perPage, ['*'], 'page', $currentPage);
            } else {
                $result = $query->orderBy('id', 'desc')->get();
            }
        }
        if ($options['task'] == "frontend-list-items-simple") {
            $query = $this::select('id','name','slug')
                                ->where('status_product','da_duyet')->orderBy('id', 'desc');
            if(isset($params['limit'])){
                $result=$query->paginate($params['limit']);
            }else{
                $result =  $query->get();
            }
        }
        if ($options['task'] == "frontend-list-items-featurer") {
            $type = $params['type'];
            $query = $this::select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','image','user_id','featurer','slug','discount_ref','show_price','alt_image','title_image')
                                 //   ->whereRaw("JSON_CONTAINS(`featurer`, '\"{$params['type']}\"')");
                                    ->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))")->where('status_product','da_duyet');
            if (isset($params['cat_product_id']) && ($params['cat_product_id'] != 0)){
                $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']));
            }
            $result =  $query->orderBy('id', 'desc')
                             ->paginate($params['limit']);
        }
        if ($options['task'] == "frontend-list-items-by-type") {
            $type = $params['type'];
            $query = $this::with('unitProduct')->select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','specification','image','user_id','featurer','slug','discount_ref','show_price','alt_image','title_image')
                                 //   ->whereRaw("JSON_CONTAINS(`featurer`, '\"{$params['type']}\"')");
                                    ->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))")->where('status_product','da_duyet');
            if (isset($params['cat_product_id']) && ($params['cat_product_id'] != 0)){
                $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']));
            }
            $result =  $query->orderBy('id', 'desc')
                             ->paginate($params['limit']);
        }
        if ($options['task'] == "frontend-list-items-by-groupID") {

            $query = $this::with('unitProduct')->select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','specification','image','user_id','featurer','slug','discount_ref','show_price','alt_image','title_image','hidden_cart')
                                 ->whereIn('id', $params['groupID']);
            $result =  $query->orderBy('id', 'desc')
                             ->get();
        }

        if ($options['task'] == "frontend-list-items-by-id") {
            $query = $this::with('unitProduct')->select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','specification','image','user_id','featurer','slug','discount_ref','show_price','alt_image','title_image','hidden_cart')
                                    ->whereIn("id",$params['id'])
                                    ->where('status_product','da_duyet');
          $result =  $query->orderBy('id', 'desc')
                            ->paginate(10);
        }
        if($options['task'] == "admin-list-items-in-selectbox") {
            $query = $this->select('id', 'name')
                        ->OfUser();
            if(isset($params['status_product'])){
                $query=$query->where('status_product',$params['status_product']);
            }
            if (isset($params['cat_product_id']) && ($params['cat_product_id'] != 0)){
                $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']));
            }
            $result = $query->orderBy('id', 'asc')->pluck('name', 'id')->toArray();
        }
        if ($options['task'] == "list-items-search-truoc-dung") {
            $query = $this::with(['unitProduct', 'trademarkProduct'])->select('id', 'name', 'image', 'price', 'percent_discount', 'unit_id','trademark_id', 'specification', 'slug','show_price','alt_image','title_image','prescription_drug','hidden_cart')->where('status_product', 'da_duyet');
            if (isset($params['keyword'])) {
                $keyword = $params['keyword'];
                $keyword = strip_tags($keyword);
                $keyword = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $keyword);
                $keywords = array_filter(explode(' ', trim($keyword)));
                $keywords = array_values($keywords);
                $results = $query->where(function ($query) use ($keywords) {
                    foreach ($keywords as $word) {
                        $query->where(function ($query) use ($word) {
                            $query->orWhere('name', 'LIKE', "%{$word}%")
                                ->orWhere('keyword_search', 'LIKE', "%{$word}%");
                        });
                    }
                })->limit(40)->get();
                $results = $results->map(function ($result) use ($keywords) {
                    $score = collect($keywords)->sum(function ($word) use ($result) {
                        return mb_stripos($result->name, $word, 0, 'UTF-8') !== false ? mb_strlen($word, 'UTF-8') : 0;
                    });
                    return ['score' => $score, 'result' => $result];
                });
                // Sắp xếp kết quả theo điểm số giảm dần
                $results = $results->sortByDesc('score')->pluck('result');
            }
            if (isset($params['user_sell'])) {
                $query->where('user_id', $params['user_sell']);
            }
            $query->orderBy('id', 'asc');
            if (isset($params['limit'])) {
                $query->limit($params['limit']);
            }
            $result = $results;
        }
        
        if ($options['task'] == "list-items-search") {
            $query = $this::query()
                ->with(['unitProduct'])
                ->select('id','name','image','price','percent_discount','unit_id',
                'specification','slug','show_price','alt_image','title_image','prescription_drug',
                'hidden_cart','user_id')
                ->where('status_product', 'da_duyet');
            // Filter user bán
            if (!empty($params['user_sell'])) {
                $query->where('user_id', $params['user_sell']);
            }
            // Ưu tiên sản phẩm của user đặc biệt
            $query->orderByRaw(
                'CASE WHEN user_id IN (?, ?) THEN 0 ELSE 1 END',
                [1984152952, 1984153539]
            );
            // Tìm kiếm FULLTEXT + LIKE
            if (!empty($params['keyword'])) {
                $keyword = strip_tags($params['keyword']);
                $keyword = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $keyword);
                $keyword = trim($keyword);
                if ($keyword !== '') {
                    $searchString = collect(explode(' ', $keyword))
                        ->map(function ($word) {
                            return preg_replace('/[+\-<>()~*"@]+/', '', $word);
                        })
                        ->filter(fn($word) => $word !== '')
                        ->map(fn($word) => '+' . $word . '*')
                        ->implode(' ');
                    if ($searchString !== '') {
                        $query->where(function ($q) use ($searchString, $keyword) {
                            $q->whereRaw(
                                "MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE)",
                                [$searchString]
                            )
                            ->orWhere('name', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('keyword_search', 'LIKE', '%' . $keyword . '%');
                        });
                        // Ưu tiên tên chứa nguyên cụm từ khóa
                        $query->orderByRaw(
                            "CASE WHEN name LIKE ? THEN 1 ELSE 2 END",
                            ['%' . $keyword . '%']
                        );
                        // Giữ nguyên xếp hạng FULLTEXT
                        $query->orderByRaw(
                            "MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE) DESC",
                            [$searchString]
                        );
                    } else {
                        $query->where('name', 'LIKE', '%' . $keyword . '%');
                    }
                }
            }
            // Đảm bảo thứ tự ổn định khi chuyển trang
            $query->orderBy('id', 'desc');
            // Phân trang 10 sản phẩm
            $perPage = 10;
            $currentPage = max(1, (int) ($params['page'] ?? 1));
            // Đếm tổng số kết quả, giới hạn tối đa 500
            $totalMatches = (clone $query)->count();
            $total = min($totalMatches, 500);
            // Chỉ lấy 10 sản phẩm của trang hiện tại
            $items = (clone $query)
                ->offset(($currentPage - 1) * $perPage)
                ->limit($perPage)
                ->get();
            // Tạo paginator
            $result = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $currentPage,
                [
                    'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'page'
                ]
            );
        }
        if ($options['task'] == "list-items-search-user-has-login") {
            $query = $this::query()
                ->with(['unitProduct'])
                ->select('id','name','image','price','percent_discount','unit_id','specification',
                    'slug','show_price','alt_image','title_image','prescription_drug',
                    'hidden_cart','user_id'
                )
                ->whereIn('status_product', ['da_duyet', 'sp_an']);
            // Filter user bán
            if (!empty($params['user_sell'])) {
                $query->where('user_id', $params['user_sell']);
            }
            // Ưu tiên sản phẩm của user đặc biệt
            $query->orderByRaw(
                'CASE WHEN user_id IN (?, ?) THEN 0 ELSE 1 END',
                [1984152952, 1984153539]
            );
            // Tìm kiếm FULLTEXT + LIKE
            if (!empty($params['keyword'])) {
                $keyword = strip_tags($params['keyword']);
                $keyword = preg_replace('/[^\p{L}\p{N}\s\-]/u', '', $keyword);
                $keyword = trim($keyword);
                if ($keyword !== '') {
                    $searchString = collect(explode(' ', $keyword))
                        ->map(function ($word) {
                            return preg_replace('/[+\-<>()~*"@]+/', '', $word);
                        })
                        ->filter(fn($word) => $word !== '')
                        ->map(fn($word) => '+' . $word . '*')
                        ->implode(' ');
                    if ($searchString !== '') {
                        $query->where(function ($q) use ($searchString, $keyword) {
                            $q->whereRaw(
                                "MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE)",
                                [$searchString]
                            )
                            ->orWhere('name', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('keyword_search', 'LIKE', '%' . $keyword . '%');
                        });
                        // Ưu tiên tên chứa nguyên cụm từ khóa
                        $query->orderByRaw(
                            "CASE WHEN name LIKE ? THEN 1 ELSE 2 END",
                            ['%' . $keyword . '%']
                        );
                        // Giữ nguyên xếp hạng FULLTEXT
                        $query->orderByRaw(
                            "MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE) DESC",
                            [$searchString]
                        );
                    } else {
                        $query->where('name', 'LIKE', '%' . $keyword . '%');
                    }
                }
            }
            
            // Đảm bảo thứ tự ổn định
            $query->orderBy('id', 'desc');
            // Phân trang 10 sản phẩm
           $perPage = 10;
            $currentPage = max(1, (int) ($params['page'] ?? 1));
            // Đếm tổng số kết quả, giới hạn tối đa 500
            $totalMatches = (clone $query)->count();
            $total = min($totalMatches, 500);
            // Chỉ lấy 10 sản phẩm của trang hiện tại
            $items = (clone $query)
                ->offset(($currentPage - 1) * $perPage)
                ->limit($perPage)
                ->get();
            // Tạo paginator
            $result = new \Illuminate\Pagination\LengthAwarePaginator(
                $items,
                $total,
                $perPage,
                $currentPage,
                [
                    'path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => 'page'
                ]
            );
        }
        if ($options['task'] == "get-list-items-add-database-wordpress") {
            $query = $this::select('id','name','type','code','cat_product_id','price','trademark_id','country_id','specification','image','slug','dosage_forms','elements','expiration_date','brand_origin_id','benefit','general_info','prescribe','dosage','producer_id','note','preserve','albumImageHash')
                                ->where('status_product','da_duyet');
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            $result =  $query->get();
        }
        if ($options['task'] == "get-list-items-status-tuc-choi") {
            $query = $this::select('id','name','slug')->where('status_product','tu_choi');
            $result =  $query->get();
        }
        if ($options['task'] == "get-list-items-add-database-hanibody") {
            $catIdHanibody = [15, 48, 51, 174, 75, 63, 76, 77, 78, 79, 80, 69, 70, 74, 81, 82, 85, 87, 83, 86, 64, 68, 94, 95, 198];
            $query = $this::select('id','name','type','code','cat_product_id','price','trademark_id','country_id','specification','image','slug','dosage_forms','elements','expiration_date','brand_origin_id','benefit','general_info','prescribe','dosage','producer_id','note','preserve','albumImageHash')
                ->where('status_product', 'da_duyet')
                ->whereIn('cat_product_id', $catIdHanibody);
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            $result =  $query->get();
        }
        return $result;
    }
    public function listItemsNoPaginate(){
        $result = null;
        $user = Session::get('user');
        $query = $this::select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','image','user_id','featurer','slug','discount_ref','show_price');
        $result =  $query->orderBy('id', 'desc')->where('user_id',$user->user_id)->get();
        return $result;
    }
    public function listItemsAllNoPaginate(){
        $result = null;
        $user = Session::get('user');
        $query = $this::select('id','name','type','code','cat_product_id','price','price_vat','percent_discount','unit_id','image','user_id','featurer','slug','discount_ref','show_price');
        $result =  $query->orderBy('id', 'desc')->get();
        return $result;
    }
    public function getItem($params = null, $options = null)
    {
        $result = null;
        if ($options['task'] == 'get-item') {
            $query = self::select('id','name','type','code','cat_product_id','producer_id',
                                    'tick','type_price','price','list_prices','price_vat','percent_discount','coefficient',
                                    'type_vat','packing','expiration_date','unit_id','sell_area','amout_max',
                                    'inventory','inventory_min','general_info','prescribe','dosage','trademark_id','brand_origin_id',
                                    'dosage_forms','country_id','specification','benefit','elements',
                                    'preserve','note','image','albumImage','albumImageHash','user_id','featurer','slug','long','wide','high',
                                    'mass','discount_ref','discount_tdoctor','contact','meta_keywords','meta_description','show_price',
                                    'prescription_drug','alt_image','title_image','created_by','approver_by','created_at','updated_at',
                                    'brand_manufacturer','company_registered','number_registered','elements_mini','name_short','score_seo',
                                    'status_product','hidden_cart','keyword_search'
                                    );
            if(isset($params['slug'])){
                $query->where('slug', $params['slug']);
            }else{
                $query->where('id', $params['id']);
            }                                            
            $result=$query ->first();
        }
        if ($options['task'] == 'get-item-simple') {
            $result = self::with('unitProduct')->select('id','name','unit_id','price','slug')
                            ->where('id', $params['id'])
                            ->OfUser()
                            ->first();
        }
        if ($options['task'] == 'frontend-get-item') {
            $query = self::with(['unitProduct','catProduct','brandOriginIdProduct','trademarkProduct',
            'producerProduct','countryProduct','userProduct','questions'])
                ->select('id','name','type','code','cat_product_id','producer_id','tick','type_price','price',
                'list_prices','price_vat','percent_discount','coefficient','type_vat','packing','expiration_date',
                'unit_id','sell_area','amout_max','inventory','inventory_min','general_info','prescribe',
                'dosage','trademark_id','brand_origin_id','dosage_forms','country_id','specification',
                'benefit','elements','preserve','note','image','albumImage','albumImageHash','user_id',
                'featurer','slug','discount_ref','contact','meta_keywords','meta_description',
                'show_price','prescription_drug','alt_image','title_image','created_by',
                'approver_by','created_at','updated_at','brand_manufacturer','company_registered',
                'number_registered','elements_mini','name_short','score_seo','hidden_cart'
                )->where('status_product', 'da_duyet');
            if(isset($params['id'])){
                $query->where('id', $params['id']);
            }
            if(isset($params['slug'])){
                $query->where('slug', $params['slug']);
            }
            $result = $query->first();
        }
        if ($options['task'] == 'frontend-get-item-has-login') {
            $query = self::with(['unitProduct','catProduct','brandOriginIdProduct','trademarkProduct',
            'producerProduct','countryProduct','userProduct'])
                ->select('id','name','type','code','cat_product_id','producer_id','tick','type_price',
                'price','list_prices','price_vat','percent_discount','coefficient','type_vat','packing',
                'expiration_date','unit_id','sell_area','amout_max','inventory','inventory_min',
                'general_info','prescribe','dosage','trademark_id','brand_origin_id','dosage_forms',
                'country_id','specification','benefit','elements','preserve','note','image',
                'albumImage','albumImageHash','user_id','featurer','slug','discount_ref','contact',
                'meta_keywords','meta_description','show_price','prescription_drug','alt_image',
                'title_image','created_by','approver_by','created_at','updated_at','brand_manufacturer',
                'company_registered','number_registered','elements_mini','name_short','score_seo','hidden_cart')
                ->whereIn('status_product', ['da_duyet', 'sp_an']);
            if (isset($params['id'])) {
                $query->where('id', $params['id']);
            }
            if (isset($params['slug'])) {
                $query->where('slug', $params['slug']);
            }
            $result = $query->first();
        }
        if ($options['task'] == 'frontend-get-item-api') {
            $query = self::with(['unitProduct', 'catProduct'])
                            ->select('id','name','type','code','cat_product_id','producer_id',
                                    'tick','type_price','price','list_prices','price_vat','percent_discount','coefficient',
                                    'type_vat','packing','expiration_date','unit_id','sell_area','amout_max',
                                    'inventory','inventory_min','general_info','prescribe','dosage','trademark_id','brand_origin_id',
                                    'dosage_forms','country_id','specification','benefit','elements',
                                    'preserve','note','image','albumImage','albumImageHash','user_id','slug','long','wide','high',
                                    'mass','discount_ref','contact','show_price','prescription_drug','name_short','score_seo','hidden_cart');
            if(isset($params['id'])){
                $query->where('id', $params['id']);
            }
            if(isset($params['slug'])){
                $query->where('slug', $params['slug']);
            }
            $result = $query->first();
            if ($result) {
                $result->general_info = strip_tags($result->general_info);
                $result->prescribe = strip_tags($result->prescribe);
                $result->dosage = strip_tags($result->dosage);
                $result->benefit = strip_tags($result->benefit);
                $result->elements = strip_tags($result->elements);
                $result->preserve = strip_tags($result->preserve);
                $result->note = strip_tags($result->note);
            }
        }
        return $result;
    }
    public function countItems($params = null, $options  = null) {

        $result = null;
        if($options['task'] == 'admin-count-items-group-by-user-id') {
            $query = $this::groupBy('user_id')
                            ->select(DB::raw('user_id , COUNT(id) as count'))
                            ->where('user_id',$params['user_id']);
            if(isset($params['filter_in_day'])){
                $query->whereBetween('created_at', ["{$params['filter_in_day']['day_start']}", "{$params['filter_in_day']['day_end']}"]);
            }
            $result = $query->get()->toArray();
        }
        if($options['task'] == 'admin-count-items-group-by-status-product') {
            $query = $this::groupBy('status_product')
                            ->select(DB::raw('status_product , COUNT(id) as count') )
                            ->OfUser();

            $result = $query->get()->toArray();
        }
         if($options['task'] == 'count-items-product-frontend') {
            $query = $this::groupBy('status_product')
                    ->select(DB::raw('status_product, COUNT(id) as count'))
                    ->where('status_product', 'da_duyet');
            if (isset($params['type'])){
                $query->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))");
            }
            $result = $query->get()->toArray();
        }
        if ($options['task'] == "count-number-product-in-cat") {
            $query = $this::select('id','name')->where('status_product','da_duyet');
            if (isset($params['group_trademark'])){
                $query->whereIn('trademark_id',$params['group_trademark']);
            }
            if (isset($params['group_country'])){
                $query = $query->whereIn('country_id',$params['group_country']);
            }
            $query = $query->whereIn('cat_product_id', CatProductModel::getChild($params['cat_product_id']))->get();

            $result =  count($query);
        }
        return $result;
    }
    public function sumNumberItems($params = null, $options  = null){
        if ($options['task'] == "sum-quantity-product-in-warehouse-of-user-id") {
            $query = $this::with('productWarehouse')
                            ->select('id','price','quantity_in_stock','user_id','created_at')
                            ->OfUser();
            if(isset($params['filter_in_day'])){
                $query->whereBetween('created_at', ["{$params['filter_in_day']['day_start']}", "{$params['filter_in_day']['day_end']}"]);
            }
            $result =  $query->get()->sum('quantity_in_stock');
        }
        if ($options['task'] == "sum-money-product-in-warehouse-of-user-id") {
            $query = $this::with('productWarehouse')
                            ->select('id','price','quantity_in_stock','user_id','created_at')
                            ->OfUser();
            if(isset($params['filter_in_day'])){
                $query->whereBetween('created_at', ["{$params['filter_in_day']['day_start']}", "{$params['filter_in_day']['day_end']}"]);
            }
            $result = $query->select(DB::raw('SUM(price * quantity_in_stock) as total'))->get()->first()->total;
        }
        return $result;
    }
    private static function buildKeywordSearch($params, $productId = null)
    {
        // Xác định user_id
        if (isset($params['user_id'])) {
            $userId = $params['user_id']; // trường hợp ADD
        } elseif ($productId) {
            $product = self::find($productId); // trường hợp EDIT
            $userId  = $product ? $product->user_id : null;
        } else {
            $userId = null;
        }
        // Xác định approver_id (khởi tạo mặc định null để tránh Undefined variable)
        $approverId = isset($params['approver_by']) ? $params['approver_by'] : null;
        // Lấy dữ liệu liên quan
        $trademark = isset($params['trademark_id'])
            ? TrademarkModel::find($params['trademark_id'])
            : null;
        $user = $userId
            ? UsersModel::where('user_id', $userId)->first()
            : null;
        $approver = $approverId
            ? UsersModel::where('user_id', $approverId)->first()
            : null;
        $cat = isset($params['cat_product_id'])
            ? CatProductModel::find($params['cat_product_id'])
            : null;
        // Build keyword
        return trim(implode(' ', [
            $trademark ? $trademark->name : null,
            $user ? $user->fullname : null,
            $approver ? $approver->fullname : null,
            $cat ? $cat->name : null,
            isset($params['name']) ? $params['name'] : null,
            isset($params['benefit']) ? $params['benefit'] : null,
            isset($params['elements']) ? $params['elements'] : null,
        ]));
    }
    public function saveItem($params = null, $options = null)
    {
        Cache::forget('duoctot_cache_product_new_data');
        Cache::forget('duoctot_cache_product_best_data');
        Cache::forget('duoctot_cache_product_km_data');
        if ($options['task'] == 'add-item') {
            $this->setCreatedHistory($params);
            $params['featurer'] = isset($params['featurer'])?json_encode($params['featurer']): NULL;
            $params['user_id'] = \Session::get('user')['user_id'];
            $params['keyword_search'] = self::buildKeywordSearch($params);
            if (isset($params['albumImage'])) {
                $resultFileUpload       = $this->uploadFile($params['albumImage']);
                $params['albumImage']   = $resultFileUpload['fileAttach'];
                $params['albumImageHash']     = $resultFileUpload['fileHash'];
            }
            $params['status_product'] = 'cho_kiem_duyet';
            $params['sell_area'] = (isset($params['sell_area']) && $params['sell_area'] !== '') ? json_encode($params['sell_area'], JSON_NUMERIC_CHECK) : 0;
                        
            $catProduct = CatProductModel::find($params['cat_product_id']);
            if ($catProduct){
                $params['cat_product_parent_id'] = $catProduct->parent_id;
            }
            $id = self::insertGetId ($this->prepareParams($params));
            $wareHouseIDs = (new WarehouseModel())->listItems(null,['task' =>'user-list-all-items']);
            self::find($id)->warehouse()->attach($wareHouseIDs);
        }
        if ($options['task'] == 'edit-item') {
            // $keyCacheProduct='duoctot_cache_product_data_'.$params['id'];
            // $keyCacheProductSlugLogin = 'duoctot_product_login_' . $params['slug'];
            // $keyCacheProductSlug = 'duoctot_product_guest_' . $params['slug'];
            // Cache::forget($keyCacheProduct);
            // Cache::forget($keyCacheProductSlugLogin);
            // Cache::forget($keyCacheProductSlug);
            
            $this->setModifiedHistory($params);
            $item = self::getItem(['id' => $params['id']], ['task' => 'get-item']);
            $this->updateFileUpload($item,$params,'albumImage');
            $params['featurer'] = isset($params['featurer']) ? json_encode($params['featurer']) : NULL;
            $params['sell_area'] = (isset($params['sell_area']) && $params['sell_area'] !== '') ? json_encode($params['sell_area'], JSON_NUMERIC_CHECK) : 0;
            $catProduct = CatProductModel::find($params['cat_product_id']);
            if ($catProduct){
                $params['cat_product_parent_id'] = $catProduct->parent_id;
            }
            // if (!in_array(Session::get('user')['user_id'], [864108586, 864108757,1984152578])) {
            //     if ($item['status_product'] == 'da_duyet') {
            //         $params['status_product'] = 'cho_kiem_duyet';
            //     }
            // }
            $params['keyword_search'] = $params['keyword_search']??$item['keyword_search'];
            
            self::where('id', $params['id'])->update($this->prepareParams($params));
            Cache::tags(['duoctot_product'])->flush();
        }
        if($options['task'] == 'update-status-item-of-admin'){
            self::where('id', $params['id'])
            ->update([
                'status_product' => $params['status_product'],
                'admin_approves' => $params['admin_approves']
                ]);
        }
    }
    public function uploadToImgBB($imageUrl)
    {
        $apiKey = '859e29f6b43b74159e2097b463992b32';
        $imgBBUrl = 'https://api.imgbb.com/1/upload';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $imgBBUrl . '?expiration=600&key=' . $apiKey);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        $fileContents = file_get_contents($imageUrl);
        $postData = array('image' => base64_encode($fileContents));
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
        if ($err) {
            echo 'cURL Error: ' . $err;
            return null;
        } else {
            $responseData = json_decode($response, true);
            if (isset($responseData['data']['url'])) {
                return $responseData['data']['url'];
            } else {
                echo 'Error from imgBB: ' . print_r($responseData, true);
                return null;
            }
        }
    }

    public function deleteItem($params = null, $options = null)
    {
        if($options['task'] == 'delete-item') {
           self::where('id', $params['id'])->delete();
        }
    }
    public function unitProduct(){
        return $this->belongsTo('App\Model\Shop\UnitModel','unit_id','id');
    }
    public function trademarkProduct(){
        return $this->belongsTo('App\Model\Shop\TrademarkModel','trademark_id','id');
    }
    public function catProduct(){
        return $this->belongsTo('App\Model\Shop\CatProductModel');
    }
    public function countryProduct(){
        return $this->belongsTo('App\Model\Shop\CountryModel','country_id','id');
    }
    public function producerProduct(){
        return $this->belongsTo('App\Model\Shop\ProducerModel','producer_id','id');
    }
    public function brandOriginIdProduct(){
        return $this->belongsTo('App\Model\Shop\CountryModel','brand_origin_id','id');
    }
    public function userProduct(){
        return $this->belongsTo('App\Model\Shop\UsersModel','user_id','user_id');
    }

    public function warehouse()
    {
        return $this->belongsToMany(WarehouseModel::class,'product_warehouse','product_id','warehouse_id');
    }
    public function productWarehouse()
    {
        return $this->hasMany(ProductWarehouseModel::class,'product_id','id');
    }
    public function questions()
    {
        return $this->hasMany(QuestionModel::class, 'product_id', 'id');
    }
    public function userEditProduct(){
        return $this->belongsTo('App\Model\Shop\UsersModel','updated_by','user_id');
    }
    public function userApproverProduct(){
        return $this->belongsTo('App\Model\Shop\UsersModel','approver_by','user_id');
    }
    public function adminApproves(){
        return $this->belongsTo('App\Model\Shop\UsersModel','admin_approves','user_id');
    }
    protected static array $redirectSlugs = [
        'perjeta-420mg14ml-dieu-tri-ung-thu' => 'thuoc-perjeta-420mg14ml-dieu-tri-ung-thu-vu-tai-phat',
        'becozyme-vitamins-b-bayer-bo-sung-vitamin-b' => 'becozym-bayer-h12o2ml-bo-sung-nhanh-vitamin-b-khi-can-thiet-tiem-bap',
        'thuoc-jovan-t20-dieu-tri-cho-nam-gioi-mac-cac-van-de-roi-loan-cuong-duong' => 'jovan-t20-giup-ho-tro-dieu-tri-roi-loan-cuong-duong',
        // sau này thêm sản phẩm trùng mới, chỉ thêm 1 dòng (không cần .html):
        // 'slug-cu' => 'slug-moi',
    ];
    public static function getRedirectSlug(string $slug): ?string
    {
        return self::$redirectSlugs[$slug] ?? null;
    }
}
