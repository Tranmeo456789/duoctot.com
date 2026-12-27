<?php

namespace App\Model\Shop;
use Session;
use App\Http\Requests\Request;
use Illuminate\Database\Eloquent\Model;
use App\Model\Shop\BackEndModel;
use App\Helpers\HttpClient;
use Illuminate\Support\Str;
use DB;
use Illuminate\Support\Facades\Cache;
class ActiveIngredientModel extends BackEndModel
{
    protected $casts = [];
    public function __construct()
    {
        $this->table               = 'active_ingredients';
        $this->controllerName      = 'activeIngredient';
        $this->folderUpload        = 'post';
        $filedSearch               = array_key_exists($this->controllerName, config('myconfig.config.search')) ? $this->controllerName : 'default';
        $this->fieldSearchAccepted = array_diff(config('myconfig.config.search.' . $filedSearch),['all']);
        $this->crudNotAccepted     = ['_token', 'btn_save','file-del','files','new_image_name'];
    }
    public function scopeOfUser($query)
    {
        if (\Session::has('user')){
            $user = \Session::get('user');
            if($user['is_admin']==1 || $user['is_admin']==2){
                return  $query;
            }else{
                return  $query->where('created_by',$user->user_id);
            }
        }
        return $query;
    }
    public function listItems($params = null, $options = null)
    {
        $result = null;
        $user = Session::get('user');
        if ($options['task'] == "user-list-items") {
            $query = $this::with('catPost')->select('id','title','meta_keywords','description','content','slug','image','cat_post_id','created_at', 'updated_at','approver_by','updated_by','alt_image','title_image','status_post','admin_approves','score_seo')->ofUser();
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if ((isset($params['filter']['status_post'])) && ($params['filter']['status_post'] != 'all')) {
                $query = $query->where('status_post',$params['filter']['status_post']);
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
            $query->orderBy('updated_at', 'desc');
            if (isset($params['pagination']['totalItemsPerPage'])){
                $result =  $query->paginate($params['pagination']['totalItemsPerPage']);
            }else{
                $result = $query->get();
            }
        }
        if ($options['task'] == "frontend-list-items") {
            $query = $this::with('catPost')->select('id','title','slug','image','cat_post_id','created_at', 'updated_at','alt_image','title_image','status_post')
            ->where('status_post','da_duyet');
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if (isset($params['cat_post_id'])){
                $query->where('cat_post_id',$params['cat_post_id']);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            $query->orderBy('id', 'desc');
            if(isset($params['limit'])){
                $result=$query->paginate($params['limit']);
            }else{
                $result =  $query->get();
            }
        }
        if ($options['task'] == "frontend-list-active-ingredients") {
            $query = $this::select(
                'id',
                'title',
                'slug',
                'image',
                'cat_post_id',
                'created_at',
                'updated_at',
                'alt_image',
                'title_image',
                'status_post'
            )->where('status_post', 'da_duyet');
            // Tìm kiếm theo tên hoạt chất
            if (!empty($params['keyword'])) {
                $keyword = trim($params['keyword']);
                $query->where('title', 'LIKE', '%' . $keyword . '%');
            }
            // Lọc theo chữ cái hoặc số đầu tiên
            if (!empty($params['letter'])) {
                $letter = strtoupper($params['letter']);
                if ($letter >= 'A' && $letter <= 'Z') {
                    $query->where('title', 'LIKE', $letter . '%');
                } elseif ($letter >= '0' && $letter <= '9') {
                    $query->whereRaw("title REGEXP '^[0-9]'");
                }
            }
            // Sắp xếp theo tên hoạt chất
            $query->orderBy('title', 'asc');
            if (isset($params['limit'])) {
                $result = $query->paginate($params['limit']);
            } else {
                $result = $query->get();
            }
        }
        if ($options['task'] == "frontend-list-items-api") {
            $query = $this::with('catPost')->select('id','title','image','cat_post_id','created_at', 'updated_at','status_post','slug','meta_keywords','description','title_short')
            ->where('status_post','da_duyet');
            if (isset($params['group_id'])){
                $query->whereIn('id',$params['group_id']);
            }
            if (isset($params['cat_post_id'])){
                $query->where('cat_post_id',$params['cat_post_id']);
            }
            if(isset($params['offset'])){
                $query->skip($params['offset']);
            }
            if(isset($params['take'])){
                $query->take($params['take']);
            }
            $query->orderBy('id', 'desc');
            if (isset($params['page'])) {
                $currentPage = isset($params['page']) ? (int)$params['page'] : 1;
                $perPage = isset($params['perPage']) ? (int)$params['perPage'] : 20;
                $result = $query->paginate($perPage, ['*'], 'page', $currentPage);
            } else {
                $result = $query->get();
            }
        }
        if($options['task'] == "admin-list-items-in-selectbox") {
            $query = $this->select('id', 'name')
                        ->where('id','>',1)
                        ->OfUser();
            if(isset($params['status_post'])){
                $query=$query->where('status_post',$params['status_post']);
            }
            $result = $query->orderBy('name', 'asc')->pluck('name', 'id')->toArray();
        }
        return $result;
    }
    public function getItem($params = null, $options = null)
    {
        $result = null;
        if ($options['task'] == 'get-item') {
            $query = self::select('id','title','meta_keywords','description','content','slug','image','cat_post_id','created_at', 'updated_at','alt_image','title_image','approver_by','status_post','title_short','score_seo','product_relate');
            if(isset($params['slug'])){
                $query->where('slug', $params['slug']);
            }else{
                $query->where('id', $params['id']);
            }  
             $result=$query ->first();
        }
        if ($options['task'] == 'frontend-get-item') {
            $query = self::select('id','title','meta_keywords','description','content','slug','image','cat_post_id','created_at', 'updated_at','alt_image','title_image','approver_by','status_post','score_seo','product_relate')
            ->where('status_post', 'da_duyet');
            if(isset($params['id'])){
                $query->where('id', $params['id']);
            }
            if(isset($params['slug'])){
                $query->where('slug', $params['slug']);
            }
            $result = $query->first();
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
        if($options['task'] == 'admin-count-items-group-by-status-post') {
            $query = $this::groupBy('status_post')
                            ->select(DB::raw('status_post , COUNT(id) as count') )
                            ->OfUser();

            $result = $query->get()->toArray();
        }
         if($options['task'] == 'count-items-post-frontend') {
            $query = $this::groupBy('status_post')
                    ->select(DB::raw('status_post, COUNT(id) as count'))
                    ->where('status_post', 'da_duyet');
            if (isset($params['type'])){
                $query->whereRaw("FIND_IN_SET('\"{$params['type']}\"',REPLACE(REPLACE(`featurer`, '[',''),']',''))");
            }
            $result = $query->get()->toArray();
        }
        
        return $result;
    }
    public function saveItem($params = null, $options = null)
    {
        Cache::forget('duoctot_cache_catalog_post');
        if ($options['task'] == 'add-item') {
            $this->setCreatedHistory($params);
            $params['status_post'] = 'cho_kiem_duyet';
            self::insertGetId ($this->prepareParams($params));
        }
        if ($options['task'] == 'edit-item') {
            $this->setModifiedHistory($params);
            $item = self::getItem($params,['task'=>'get-item']);
            if (!in_array(Session::get('user')['user_id'], [864108586, 864108757,1984152578])) {
                if ($item['status_post'] == 'da_duyet') {
                    $params['status_post'] = 'cho_kiem_duyet';
                }
            }
            self::where('id', $params['id'])->update($this->prepareParams($params));
        }
        if($options['task'] == 'update-status-item-of-admin'){
            self::where('id', $params['id'])
            ->update([
                'status_post' => $params['status_post'],
                'admin_approves' => $params['admin_approves']
                ]);
        }
    }
    public function deleteItem($params = null, $options = null)
    {
        if($options['task'] == 'delete-item') {
           self::where('id', $params['id'])->delete();
        }
    }
    public function catPost()
    {
        return $this->belongsTo('App\Model\Shop\CatalogModel', 'cat_post_id', 'id')
                    ->select('id', 'name', 'name_url');
    }
    public function userEditPost(){
        return $this->belongsTo('App\Model\Shop\UsersModel','updated_by','user_id');
    }
    public function userApproverPost(){
        return $this->belongsTo('App\Model\Shop\UsersModel','approver_by','user_id');
    }
    public function adminApproves(){
        return $this->belongsTo('App\Model\Shop\UsersModel','admin_approves','user_id');
    }
}
