<?php

namespace App\Http\Controllers\Shop\FrontEnd;

use Illuminate\Http\Request;
use Session;
use DB;
use App\Http\Requests;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Shop\FrontEnd\ShopFrontEndController;
use App\Model\Shop\AffiliateModel;
use App\Model\Shop\AffiliateProductModel;
use App\Model\Shop\CatalogModel;
use App\Model\Shop\CatProductModel;
use App\Model\Shop\CommentModel;
use App\Model\Shop\ProductModel;
use App\Model\Shop\OrderModel;
use App\Model\Shop\ProvinceModel;
use App\Model\Shop\DistrictModel;
use App\Model\Shop\WardModel;
use App\Model\Shop\OrderProductModel;
use App\Model\Shop\MyTableModel;
use App\Model\Shop\PostModel;
use App\Users;
use App\Model\Shop\UsersModel;
use App\Model\Shop\UserValuesModel;
use App\Model\Shop\SearchModel as MainModel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
class SearchController extends ShopFrontEndController
{
    public function __construct()
    {
        $this->controllerName     = 'search';
        $this->pathViewController = "$this->moduleName.pages.$this->controllerName.";
        $this->pageTitle          = 'Tìm kiếm';
        $this->model = new MainModel();
        parent::__construct();
    }
    public function viewHome(Request $request, $keyword)
    {
        $params['keyword'] = $keyword;
        $itemSearch = (new ProductModel)->listItems($params, ['task' => 'list-items-search']);
        $title = 'Kết quả tìm kiếm';
        return view($this->pathViewController . 'view', ['keyword' => $keyword, 'itemSearch' => $itemSearch, 'title' => $title]);
    }
    public function saveHome(Request $request)
    {
        // save history keyword search
        if (!empty($request->input('btn_search')) && !empty($request->input('keyword')) && trim($request->input('keyword')) !== '') {
            $params = $request->all();
            $itemExist = $this->model->getItem($params, ['task' => 'get-item']);
            $keywordHistory  = (isset($_COOKIE["keywordHistory"])) ? json_decode($_COOKIE["keywordHistory"], true) : [];
            $keywordCurrent = [];
            if (isset($keywordCurrent[$params['keyword']])) {
                $keywordCurrent[$params['keyword']] = $keywordHistory[$params['keyword']];
                unset($keywordHistory[$params['keyword']]);
            } else {
                $keywordCurrent[$params['keyword']] = [
                    'keyword' => $params['keyword'],
                ];
            }
            $keywordHistory = $keywordCurrent + $keywordHistory;
            if (count($keywordHistory) > 5) {
                array_pop($keywordHistory);
            }
            setcookie("keywordHistory", json_encode($keywordHistory), time() + config('myconfig.time_cookie'), "/");
            $_COOKIE["keywordHistory"] = json_encode($keywordHistory);
            //save keyword search most
            if (isset($itemExist)) {
                $params['id'] = $itemExist['id'];
                $params['number_search'] = $itemExist['number_search'];
                $this->model->saveItem($params, ['task' => 'update-number-search-item']);
            } else {
                $this->model->saveItem($params, ['task' => 'add-item-home']);
            }
            $keyword=$params['keyword'];
            $itemSearch = (new ProductModel)->listItems($params, ['task' => 'list-items-search']);
            $title = 'Kết quả tìm kiếm';
            return view($this->pathViewController . 'view', ['keyword' => $keyword, 'itemSearch' => $itemSearch, 'title' => $title]);
        } else {
            return redirect()->back();
        }
    }
    // public function search(Request $request)
    // {
    //     $keyword = trim($request->input('keyword'));
    //     if (empty($keyword)) {
    //         return redirect()->back();
    //     }
    //     $params['keyword'] = $keyword;
    //     // Lưu lịch sử tìm kiếm
    //     $keywordHistory = isset($_COOKIE["keywordHistory"])
    //         ? json_decode($_COOKIE["keywordHistory"], true)
    //         : [];
    //     $keywordCurrent = [];
    //     $keywordCurrent[$keyword] = [
    //         'keyword' => $keyword
    //     ];
    //     unset($keywordHistory[$keyword]);
    //     $keywordHistory = $keywordCurrent + $keywordHistory;
    //     if (count($keywordHistory) > 5) {
    //         array_pop($keywordHistory);
    //     }
    //     setcookie(
    //         "keywordHistory",
    //         json_encode($keywordHistory),
    //         time() + config('myconfig.time_cookie'),
    //         "/"
    //     );
    //     $_COOKIE["keywordHistory"] = json_encode($keywordHistory);
    //     // Save keyword search most
    //     // $itemExist = $this->model->getItem($params, ['task' => 'get-item']);
    //     // if ($itemExist) {
    //     //     $params['id'] = $itemExist['id'];
    //     //     $params['number_search'] = $itemExist['number_search'];
    //     //     $this->model->saveItem($params, [
    //     //         'task' => 'update-number-search-item'
    //     //     ]);
    //     // } else {
    //     //     $this->model->saveItem($params, [
    //     //         'task' => 'add-item-home'
    //     //     ]);
    //     // }
    //     //Cache::forget('duoctot_search_login_'.$keyword);
    //     //Cache::forget('duoctot_search_guest_'.$keyword);
    //     // Lấy sản phẩm
    //     $session = $request->session();
    //     if ($session->has('user')) {
    //         $cacheKey = 'duoctot_search_login_'.$keyword;
    //         $itemSearch = Cache::tags('duoctot_search')->remember($cacheKey, 1800, function () use ($params) {
    //             return (new ProductModel)->listItems($params, [
    //                 'task' => 'list-items-search-user-has-login'
    //             ]);
    //         });
    //     } else {
    //         $cacheKey = 'duoctot_search_guest_'.$keyword;
    //         $itemSearch = Cache::tags('duoctot_search')->remember($cacheKey, 1800, function () use ($params) {
    //             return (new ProductModel)->listItems($params, [
    //                 'task' => 'list-items-search'
    //             ]);
    //         });
    //     }
    //     $title = 'Kết quả tìm kiếm';
    //     return view(
    //         $this->pathViewController . 'view',
    //         compact('keyword', 'itemSearch', 'title')
    //     );
    // }
    
    // public function search(Request $request)
    // {
    //     $keyword = trim($request->input('keyword'));

    //     if (empty($keyword)) {
    //         return redirect()->back();
    //     }

    //     $params['keyword'] = $keyword;

    //     // 1. Lưu lịch sử tìm kiếm
    //     $keywordHistory = isset($_COOKIE["keywordHistory"])
    //         ? json_decode($_COOKIE["keywordHistory"], true)
    //         : [];

    //     if (!is_array($keywordHistory)) {
    //         $keywordHistory = [];
    //     }

    //     $keywordCurrent = [
    //         $keyword => ['keyword' => $keyword]
    //     ];

    //     unset($keywordHistory[$keyword]);
    //     $keywordHistory = $keywordCurrent + $keywordHistory;

    //     if (count($keywordHistory) > 5) {
    //         array_pop($keywordHistory);
    //     }

    //     setcookie(
    //         "keywordHistory",
    //         json_encode($keywordHistory),
    //         time() + config('myconfig.time_cookie'),
    //         "/"
    //     );

    //     $_COOKIE["keywordHistory"] = json_encode($keywordHistory);

    //     // 2. Tìm sản phẩm - giữ nguyên logic hiện tại
    //     $session = $request->session();

    //     if ($session->has('user')) {
    //         $cacheKey = 'duoctot_search_login_' . $keyword;

    //         $itemSearch = Cache::tags('duoctot_search')->remember(
    //             $cacheKey,
    //             1800,
    //             function () use ($params) {
    //                 return (new ProductModel)->listItems($params, [
    //                     'task' => 'list-items-search-user-has-login'
    //                 ]);
    //             }
    //         );
    //     } else {
    //         $cacheKey = 'duoctot_search_guest_' . $keyword;

    //         $itemSearch = Cache::tags('duoctot_search')->remember(
    //             $cacheKey,
    //             1800,
    //             function () use ($params) {
    //                 return (new ProductModel)->listItems($params, [
    //                     'task' => 'list-items-search'
    //                 ]);
    //             }
    //         );
    //     }

    //     // 3. Tách từ khóa để tìm theo từng từ
    //     $words = preg_split('/\s+/u', $keyword);
    //     $words = array_values(array_unique(array_filter($words)));

    //     // 4. Tìm người dùng theo tên hoặc số điện thoại
    //     $userSearch = UsersModel::with('details')
    //         ->whereIn('user_type_id', [2, 3, 4, 5, 9])
    //         ->where(function ($query) use ($keyword, $words) {
    //             $query->where('fullname', 'like', '%' . $keyword . '%')
    //                 ->orWhere('phone', 'like', '%' . $keyword . '%');

    //             foreach ($words as $word) {
    //                 $query->orWhere('fullname', 'like', '%' . $word . '%');
    //             }
    //         })
    //         ->get();

    //     // 5. Xếp hạng: khớp đầy đủ trước, nhiều từ khớp hơn xếp cao hơn
    //     $keywordLower = mb_strtolower($keyword, 'UTF-8');

    //     $userSearch = $userSearch->map(function ($user) use ($keywordLower, $words) {
    //         $fullname = mb_strtolower(trim($user->fullname), 'UTF-8');
    //         $matchedWords = 0;

    //         foreach ($words as $word) {
    //             if (mb_stripos($fullname, $word, 0, 'UTF-8') !== false) {
    //                 $matchedWords++;
    //             }
    //         }

    //         if ($fullname === $keywordLower) {
    //             $user->searchRank = 1000;
    //         } elseif ($matchedWords > 0) {
    //             $user->searchRank = $matchedWords;
    //         } else {
    //             $user->searchRank = 0;
    //         }

    //         return $user;
    //     })->sortByDesc('searchRank')->take(20)->values();

    //     // 6. Chuẩn bị ảnh đại diện, đường dẫn và địa chỉ
    //     $userSearch->transform(function ($user) {
    //         // Ảnh đại diện
    //         if (!empty($user['details']['image'])) {
    //             $user->imgThumb = route('home') . '/public' . $user['details']['image'];
    //         } else {
    //             if ($user['user_type_id'] == 3) {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/6880e04c0fa57.jpg';
    //             } elseif ($user['user_type_id'] == 2) {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/6898c9b8bf789.jpg';
    //             } elseif ($user['user_type_id'] == 4) {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/nhathuocmau11.jpg';
    //             } elseif ($user['user_type_id'] == 8) {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/spa_tham_my_vien_mau.jpg';
    //             } elseif ($user['user_type_id'] == 11) {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/shop_me_va_be.jpg';
    //             } else {
    //                 $imageSrc = '/public/fileUpload/nhathuoc/nhathuocmau10.jpg';
    //             }

    //             $user->imgThumb = route('home') . $imageSrc;
    //         }

    //         // Đường dẫn trang người dùng/nhà thuốc
    //         $user->linkShop = route('fe.product.drugstore', $user['slug']);

    //         // Địa chỉ: sử dụng hàm buildAddress giống trang danh sách nhà thuốc
    //         $user->address = $this->buildAddress($user['details'] ?? null);

    //         return $user;
    //     });

    //     // 7. Trả dữ liệu ra giao diện
    //     $title = 'Kết quả tìm kiếm';

    //     return view(
    //         $this->pathViewController . 'view',
    //         compact('keyword', 'itemSearch', 'userSearch', 'title')
    //     );
    // }
    public function search(Request $request)
    {
        $keyword = trim($request->input('keyword'));
        if (empty($keyword)) {
            return redirect()->back();
        }
        $params['keyword'] = $keyword;
        // 1. Lưu lịch sử tìm kiếm
        $keywordHistory = isset($_COOKIE["keywordHistory"])
            ? json_decode($_COOKIE["keywordHistory"], true)
            : [];
        if (!is_array($keywordHistory)) {
            $keywordHistory = [];
        }
        $keywordCurrent = [
            $keyword => ['keyword' => $keyword]
        ];
        unset($keywordHistory[$keyword]);
        $keywordHistory = $keywordCurrent + $keywordHistory;
        if (count($keywordHistory) > 5) {
            array_pop($keywordHistory);
        }
        setcookie(
            "keywordHistory",
            json_encode($keywordHistory),
            time() + config('myconfig.time_cookie'),
            "/"
        );
        $_COOKIE["keywordHistory"] = json_encode($keywordHistory);
        // AJAX riêng cho phân trang người dùng
        if ($request->ajax() && $request->input('ajax_users') == 1) {
            $userPage = max(1, (int) $request->input('user_page', 1));
            $userSearch = $this->searchUsers($keyword, $userPage);
            $html = view(
                $this->pathViewController . 'child_view.list_user',
                ['userSearch' => $userSearch]
            )->render();
            $pagination = view(
                $this->pathViewController . 'child_view.pagination_user',
                ['userSearch' => $userSearch]
            )->render();
            return response()->json([
                'html' => $html,
                'pagination' => $pagination,
                'currentPage' => $userSearch->currentPage(),
                'lastPage' => $userSearch->lastPage(),
                'totalUser' => $userSearch->total()
            ]);
        }
        // 2. Tìm sản phẩm - phân trang SQL
        $session = $request->session();
        $page = max(1, (int) $request->input('page', 1));
        $params['page'] = $page;
        // Khách đã đăng nhập
        if ($session->has('user')) {
            $cacheKey = 'duoctot_search_login_' . $keyword . '_page_' . $page;
            $itemSearch = Cache::tags('duoctot_search')->remember(
                $cacheKey,
                1800,
                function () use ($params) {
                    return (new ProductModel)->listItems($params, [
                        'task' => 'list-items-search-user-has-login'
                    ]);
                }
            );
        } else {
            // Khách chưa đăng nhập
            $cacheKey = 'duoctot_search_guest_' . $keyword . '_page_' . $page;
            $itemSearch = Cache::tags('duoctot_search')->remember(
                $cacheKey,
                1800,
                function () use ($params) {
                    return (new ProductModel)->listItems($params, [
                        'task' => 'list-items-search'
                    ]);
                }
            );
        }
        // Tổng số sản phẩm
        $totalProduct = $itemSearch->total();
        // 3. Nếu là AJAX thì chỉ trả HTML danh sách và phân trang
        if ($request->ajax()) {
            $html = view(
                $this->pathViewController . 'child_view.list_product',
                ['items' => $itemSearch]
            )->render();
            $pagination = view(
                $this->pathViewController . 'child_view.pagination',
                ['itemSearch' => $itemSearch]
            )->render();
            return response()->json([
                'html' => $html,
                'pagination' => $pagination,
                'totalProduct' => $totalProduct,
                'currentPage' => $itemSearch->currentPage(),
                'lastPage' => $itemSearch->lastPage()
            ]);
        }
        // Tìm người dùng - chỉ lấy 10 kết quả đầu tiên
        $userSearch = $this->searchUsers($keyword, 1);
        // 7. Trả dữ liệu ra giao diện
        $title = 'Kết quả tìm kiếm';
        $totalUser = $userSearch->total();
        $totalResult = $totalProduct + $totalUser;
        
        return view(
            $this->pathViewController . 'view',
            compact('keyword', 'itemSearch', 'userSearch', 'title','totalResult')
        );
    }
    private function searchUsers($keyword, $page = 1)
    {
        // Chuẩn hóa từ khóa FULLTEXT
        $keyword = strip_tags($keyword);
        $keyword = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $keyword);
        $keyword = trim($keyword);
        $searchString = collect(preg_split('/\s+/u', $keyword))
            ->map(function ($word) {
                return preg_replace('/[+\-<>()~*"@]+/', '', $word);
            })
            ->filter(function ($word) {
                return mb_strlen($word, 'UTF-8') >= 2;
            })
            ->unique()
            ->map(function ($word) {
                return '+' . $word . '*';
            })
            ->implode(' ');
        $query = UsersModel::with('details')
            ->whereIn('user_type_id', [2, 3, 4, 5, 9]);
        if ($searchString !== '') {
            // Tạo chuỗi LIKE, cho phép có dấu gạch nối hoặc ký tự xen giữa
            $likePattern = '%' . implode(
                '%',
                preg_split('/\s+/u', $keyword)
            ) . '%';
            // FULLTEXT hoặc LIKE đều được phép tìm thấy
            $query->where(function ($q) use ($searchString, $likePattern) {
                $q->whereRaw(
                    'MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE)',
                    [$searchString]
                )->orWhere(
                    'keyword_search',
                    'LIKE',
                    $likePattern
                );
            });
            // Ưu tiên kết quả khớp cụm từ theo thứ tự
            $query->orderByRaw(
                'CASE WHEN keyword_search LIKE ? THEN 0 ELSE 1 END',
                [$likePattern]
            );
            // Tiếp tục ưu tiên điểm FULLTEXT
            $query->orderByRaw(
                'MATCH(keyword_search) AGAINST(? IN BOOLEAN MODE) DESC',
                [$searchString]
            );
        } else {
            $query->whereRaw('1 = 0');
        }
        $query->orderBy('user_id', 'DESC');
        // SQL chỉ lấy 10 người dùng mỗi trang
        $userSearch = $query->paginate(
            10,
            ['*'],
            'user_page',
            max(1, (int) $page)
        );
        // Giữ nguyên cách tạo ảnh, link và địa chỉ
        $userSearch->getCollection()->transform(function ($user) {
            if (!empty($user['details']['image'])) {
                $user->imgThumb = route('home') . '/public' . $user['details']['image'];
            } else {
                if ($user['user_type_id'] == 3) {
                    $imageSrc = '/public/fileUpload/nhathuoc/6880e04c0fa57.jpg';
                } elseif ($user['user_type_id'] == 2) {
                    $imageSrc = '/public/fileUpload/nhathuoc/6898c9b8bf789.jpg';
                } elseif ($user['user_type_id'] == 4) {
                    $imageSrc = '/public/fileUpload/nhathuoc/nhathuocmau11.jpg';
                } elseif ($user['user_type_id'] == 8) {
                    $imageSrc = '/public/fileUpload/nhathuoc/spa_tham_my_vien_mau.jpg';
                } elseif ($user['user_type_id'] == 11) {
                    $imageSrc = '/public/fileUpload/nhathuoc/shop_me_va_be.jpg';
                } else {
                    $imageSrc = '/public/fileUpload/nhathuoc/nhathuocmau10.jpg';
                }
                $user->imgThumb = route('home') . $imageSrc;
            }
            $user->linkShop = route('fe.product.drugstore', $user['slug']);
            $user->address = $this->buildAddress($user['details'] ?? null);
            return $user;
        });
        return $userSearch;
    }
    private function buildAddress($details)
    {
        if (empty($details)) return '';
        $addressBase = trim($details['address'] ?? '');
        $wardId     = $details['ward_id'] ?? null;
        $districtId = $details['district_id'] ?? null;
        $provinceId = $details['province_id'] ?? null;
        $ward = '';
        $district = '';
        $province = '';
        // ===== 1. Ưu tiên ward =====
        if ($wardId) {
            $wardDetail = Cache::remember('ward_full_' . $wardId, 3600, function () use ($wardId) {
                return WardModel::with('district.province')->find($wardId) ?: '__null__';
            });
            if ($wardDetail !== '__null__' && $wardDetail) {
                $ward     = $wardDetail->name ?? '';
                $district = $wardDetail->district->name ?? '';
                $province = $wardDetail->district->province->name ?? '';
            }
        }
        // ===== 2. Fallback district =====
        if (empty($district) && $districtId) {
            $districtDetail = Cache::remember('district_full_' . $districtId, 3600, function () use ($districtId) {
                return DistrictModel::with('province')->find($districtId) ?: '__null__';
            });
            if ($districtDetail !== '__null__' && $districtDetail) {
                $district = $districtDetail->name ?? '';
                $province = $districtDetail->province->name ?? '';
            }
        }
        // ===== 3. Fallback province =====
        if (empty($province) && $provinceId) {
            $provinceDetail = Cache::remember('province_' . $provinceId, 3600, function () use ($provinceId) {
                return ProvinceModel::find($provinceId) ?: '__null__';
            });
            if ($provinceDetail !== '__null__' && $provinceDetail) {
                $province = $provinceDetail->name ?? '';
            }
        }
        // ===== 4. Build chuỗi =====
        $parts = [];
        if ($addressBase) $parts[] = $addressBase;
        if ($ward)        $parts[] = $ward;
        if ($district)    $parts[] = $district;
        if ($province)    $parts[] = $province;
        return !empty($parts) ? implode(', ', $parts) : '';
    }
    public function deleteHistory(Request $request)
    {
        $data = $request->all();
        setcookie("keywordHistory", "", time() - 60, "/", "", 0);
        return view("$this->moduleName.block.menu.child_menu_yes_search.list_history_keyword");
    }
    public function updateFieldSearchKeyword(Request $request)
    {
        // $newImage = '/laravel-filemanager/fileUpload/nhathuoc/6898c9b8bf789.jpg';
        // UsersModel::where('user_type_id', 2)
        //     ->orderBy('user_id') // Sắp xếp theo cột user_id để tránh lỗi
        //     ->chunk(500, function ($users) use ($newImage) {
        //         foreach ($users as $user) {
        //             $details = $user->details ?? [];
        //             $details['image'] = $newImage;
        //             UsersModel::where('user_id', $user->user_id)
        //                 ->update(['details' => json_encode($details, JSON_UNESCAPED_UNICODE)]);
        //         }
        //     });
        // return 'Đã cập nhật ảnh thành công';
        // $count = UsersModel::where('fullname', 'like', '%nam%')->where('user_type_id', 8)
        // ->update(['user_type_id' => 1]);

        // return "Đã cập nhật $count thẩm mỹ";
        // sửa comment
        // $comments = CommentModel::select('id', 'product_id')
        //     ->where('fullname', 'Nguyễn Văn Sanh')
        //     ->get();
        // $productIdUpdated = []; // Mảng lưu các product_id đã đổi rồi
        // foreach ($comments as $val) {
        //     if (in_array($val['product_id'], $productIdUpdated)) {
        //         continue; // Nếu sản phẩm đã đổi comment thì bỏ qua
        //     }
        //     $params = [
        //         'id'          => $val['id'],
        //         'fullname'    => 'Quyết Thắng',
        //         'user_id'     => '',
        //         'phone'       => '0983526438',
        //         'content'     => 'Đúng như mô tả',
        //         'rating'      => 5,
        //         'parent_id'   => 0,
        //         'product_id'  => $val['product_id'],
        //         'created_at'  => '2024-08-20 00:00:00', // Thay đổi ngày tạo comment
        //     ];
        //     (new CommentModel)->saveItem($params, ['task' => 'edit-item']);
        //     $productIdUpdated[] = $val['product_id']; // Ghi nhớ sản phẩm đã đổi
        // }
        // return 'Thay tên thành công';

        //xóa comment thừa
        // $fullnames = ['Đinh Văn Lượng', 'Duy Điều', 'Trần Thanh Sang', 'Lê Văn Sơn','Văn Thạch']; // danh sách tên cần xử lý
        // foreach ($fullnames as $fullname) {
        //     $comments = CommentModel::select('id', 'shop_id', 'product_id')
        //         ->where('fullname', $fullname)
        //         ->orderBy('id') // Giữ lại comment có id nhỏ nhất
        //         ->get();
        //     $grouped = [];
        //     foreach ($comments as $comment) {
        //         $key = $comment['shop_id'] . '_' . $comment['product_id'];
        //         if (!isset($grouped[$key])) {
        //             // Giữ lại comment đầu tiên cho mỗi shop_id và product_id
        //             $grouped[$key] = $comment['id'];
        //         }
        //     }
        //     $idsToKeep = array_values($grouped);
        //     CommentModel::where('fullname', $fullname)
        //         ->whereNotIn('id', $idsToKeep)
        //         ->delete();
        // }
        // return 'Đã xóa bớt các comment trùng lặp cho các tên trong danh sách.';
        // lấy sitemap product
        // $slugs = ProductModel::orderBy('id', 'asc')
        // ->whereIn('status_product', ['da_duyet', 'sp_an'])
        // ->skip(11000)
        // ->take(1000)
        // ->pluck('slug');
        // $urls = $slugs->map(function ($slug) {
        //     return 'https://duoctot.com/chi-tiet-san-pham/' . $slug.'.html';
        // });
        // foreach ($urls as $url) {
        //     echo $url . '<br>';
        // }
        // return 1;

        // lấy sitemap post
        // $slugs = PostModel::orderBy('id', 'asc')->where('status_post','da_duyet')
        // ->take(1000)
        // ->pluck('slug');
        // $urls = $slugs->map(function ($slug) {
        //     return 'https://duoctot.com/tin-tuc/' . $slug.'.html';
        // });
        // foreach ($urls as $url) {
        //     echo $url . '<br>';
        // }
        // return 1;

        // lấy sitemap user
        // $slugs = UsersModel::where('user_type_id',12)->orderBy('user_id', 'asc')
        // ->take(1000)
        // ->pluck('slug');
        // $urls = $slugs->map(function ($slug) {
        //     return 'https://duoctot.com/' . $slug.'.html';
        // });
        // foreach ($urls as $url) {
        //     echo $url . '<br>';
        // }
        // $orderAll = OrderModel::all();
        //     foreach ($orderAll as $order) {
        //         $receive = $order->receive;
        //         $province = ProvinceModel::find($receive['province_id']);
        //         $district = DistrictModel::find($receive['district_id']);
        //         $ward = WardModel::find($receive['ward_id']);
        //         $address = $receive['address'];
        //         if ($ward) {
        //             $address .= ', ' . $ward->name; 
        //         }
        //         if ($district) {
        //             $address .= ', ' . $district->name;
        //         }
        //         if ($province) {
        //             $address .= ', ' . $province->name;
        //         }
        //         $order->address_detail = $address;
        //         $order->save();
        //     }
        // return 'ok';
        //add products AffiliateProductModel
        // try {
        //     // Bắt đầu giao dịch
        //     DB::beginTransaction();
        //     // Lấy tất cả người dùng affiliate
        //     $usersAffilate = AffiliateModel::all();
        //     $listProductNeedAdd = [1909, 1910];
        //     $insertData = [];
        //     foreach ($usersAffilate as $user) {
        //         foreach ($listProductNeedAdd as $idProduct) {
        //             $insertData[] = [
        //                 'code_ref'   => $user->code_ref,
        //                 'product_id' => $idProduct,
        //                 'sum_click'  => 0,
        //                 'active'     => 1,
        //                 'user_id'    => $user->user_id,
        //             ];
        //         }
        //     }
        //     // Thực hiện batch insert
        //     AffiliateProductModel::insert($insertData);
        //     // Commit giao dịch nếu không có lỗi
        //     DB::commit();
        //     echo "Dữ liệu đã được thêm thành công.";
        // } catch (\Exception $e) {
        //     // Rollback giao dịch nếu có lỗi
        //     DB::rollback();
        //     // Xử lý lỗi
        //     echo "Đã xảy ra lỗi: " . $e->getMessage();
        // }

        //remove products AffiliateProductModel
        // $listProductNeedRemove = [1894, 1895, 1899, 1910];
        // try {
        //     $deletedRows = AffiliateProductModel::whereIn('product_id', $listProductNeedRemove)->delete();

        //     if ($deletedRows > 0) {
        //         echo "Đã xóa $deletedRows bản ghi thành công.";
        //     } else {
        //         echo "Không có bản ghi nào được xóa.";
        //     }
        // } catch (\Exception $e) {
        //     echo "Có lỗi xảy ra: " . $e->getMessage();
        // }
        //add keywords product search
        if($request->product){
            try {
                $batchSize = 2000;
                ProductModel::with('trademarkProduct')
                    ->select('id', 'name', 'benefit', 'trademark_id', 'user_id', 'cat_product_id', 'elements', 'approver_by')
                    ->chunkById($batchSize, function ($products) {
                        DB::beginTransaction();
                        try {
                            foreach ($products as $product) {
                                $trademarkName = $product->trademarkProduct ? $product->trademarkProduct->name : '';
                                $userSell = $product->userProduct ? $product->userProduct->fullname : '';
                                $userApprover = $product->userApproverProduct ? $product->userApproverProduct->fullname : '';
                                $catProduct = $product->catProduct ? $product->catProduct->name : '';
                                $keywordSearch = implode(' ', [
                                    $trademarkName,
                                    Str::ascii($trademarkName),
                                    $userSell,
                                    $userApprover,
                                    Str::ascii($userSell),
                                    $catProduct,
                                    Str::ascii($catProduct),
                                    Str::ascii($product->name),
                                    Str::ascii($product->benefit),
                                    Str::ascii($product->elements),
                                ]);

                                ProductModel::where('id', $product->id)->update(['keyword_search' => $keywordSearch]);
                            }
                            DB::commit();
                        } catch (\Exception $e) {
                            DB::rollBack();
                            throw $e; // ném ra ngoài để dừng toàn bộ tiến trình, tránh chạy tiếp khi có lỗi
                        }
                    });
                return response()->json(['success' => true, 'message' => 'Cập nhật keyword product thành công']);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }else if($request->cat){
            try {
                DB::beginTransaction();

                $products = ProductModel::select('id', 'name','user_id','cat_product_id','show_price')->get();
                $arrIdCatThuoc = [139,149,150,162,151,152,153,154,184,157,158,159,163,181,187,188,161,164,165,197,203,204,178,148,160,183,175,189,205,207,209]; // đã loại bỏ trùng
                foreach ($products as $product) {
                    $catId = (int)$product['cat_product_id']; // Ép kiểu int
                    $showPrice = in_array($catId, $arrIdCatThuoc) ? 1 : 1;
                    ProductModel::where('id', $product['id'])->update(['show_price' => $showPrice]);
                }
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Ẩn giá thuốc thành công']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }else if ($request->thay_ncc) {
            $LsIdProductChange = range(8922,8922);
            $idNCCNew = 1984152952;
            $newWarehouseId = 398;

            // Cập nhật bảng products
            ProductModel::whereIn('id', $LsIdProductChange)->update([
                'user_id'    => $idNCCNew,
                'created_by' => $idNCCNew,
            ]);

            // Cập nhật bảng product_warehouse
            DB::table('product_warehouse')
                ->whereIn('product_id', $LsIdProductChange)
                ->update(['warehouse_id' => $newWarehouseId]);

            return 'Đã thay đổi NCC và kho thành công';
        }
        else if ($request->an_ncc) {
            $idNCCHideProduct = 1984151214;
            $products = ProductModel::where('user_id', $idNCCHideProduct)->get();
            foreach ($products as $product) {
                $slug = $product->slug;
                Cache::forget('duoctot_product_guest_' . $slug);
                Cache::forget('duoctot_product_login_' . $slug);
            }
            ProductModel::where('user_id', $idNCCHideProduct)->update([
                'status_product' => 'tu_choi'
            ]);
            return 'Ẩn sp + clear cache thành công';
        }else if($request->hienlai_sp_thuoc){
        $file = storage_path('app/restore_product_statuses.json');

if (!file_exists($file)) {
    return 'Không tìm thấy file lưu trạng thái cũ!';
}

$restoreStatuses = json_decode(file_get_contents($file), true);

if (empty($restoreStatuses) || !is_array($restoreStatuses)) {
    return 'Danh sách khôi phục không hợp lệ!';
}

$count = 0;

foreach (array_chunk($restoreStatuses, 500, true) as $chunk) {

    $case = 'CASE id ';

    foreach ($chunk as $id => $status) {
        if (!in_array($status, array('da_duyet', 'tu_choi'))) {
            continue;
        }

        $case .= 'WHEN ' . (int) $id . " THEN '" . $status . "' ";
    }

    $case .= 'ELSE status_product END';

    $ids = array_map('intval', array_keys($chunk));

    // Cập nhật dữ liệu
    DB::table('products')->whereIn('id', $ids)->update(array(
        'prescription_drug' => 2,
        'hidden_cart' => 2
    ));

    // Xóa cache sản phẩm
    $products = DB::table('products')
        ->select('slug')
        ->whereIn('id', $ids)
        ->get();

    foreach ($products as $product) {
        if ($product->slug) {
            Cache::forget('duoctot_product_guest_' . $product->slug);
            Cache::forget('duoctot_product_login_' . $product->slug);
        }
    }

    $count += count($ids);
}

return 'Đã khôi phục trạng thái và cập nhật 3 cột cho ' . $count . ' sản phẩm thành công!';
        }
        else if($request->an_sp_thuoc){
            // Danh sách ID danh mục cần ẩn sản phẩm
            $catProductIds = [33,143,144,139, 149,150,162,151,152,152,154,184,157,158,159,163,187,153,188,161,164,165,197,203,178,148,160,183,175,189,205,207,209];
            //$catProductIds = [143,144,197];
            // Chỉ lấy sản phẩm đúng điều kiện và đang được duyệt
            $query = ProductModel::where('status_product', 'da_duyet')
                ->where(function ($q) use ($catProductIds) {
                    $q->whereIn('cat_product_id', $catProductIds)
                    ->orWhere('name', 'LIKE', '%điều trị ung thư%')
                    ->orWhere('name', 'LIKE', '%thuốc%');
                });
            // Lưu ID và trạng thái cũ để sau này khôi phục
            $restoreStatuses = array();
            $query->select('id', 'slug', 'status_product')
                ->chunk(500, function ($products) use (&$restoreStatuses) {
                    foreach ($products as $product) {
                        $restoreStatuses[$product->id] = $product->status_product;

                        Cache::forget('duoctot_product_guest_' . $product->slug);
                        Cache::forget('duoctot_product_login_' . $product->slug);
                    }
                });
            // Lưu danh sách ID và trạng thái cũ vào file JSON
            $file = storage_path('app/restore_product_statuses2.json');
            file_put_contents(
                $file,
                json_encode($restoreStatuses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
            // Chỉ cập nhật các ID vừa lưu
            if (!empty($restoreStatuses)) {
                ProductModel::whereIn('id', array_keys($restoreStatuses))
                    ->update(array('status_product' => 'sp_an'));
            }
            return 'Đã ẩn ' . count($restoreStatuses) .
                ' sản phẩm. Đã lưu ID và trạng thái cũ tại storage/app/restore_product_statuses2.json';
        }else if($request->an_sp_ungthu){
            $catProductIds = [143,144,197];
            // Chỉ lấy sản phẩm đúng điều kiện và đang được duyệt
            $query = ProductModel::where('status_product', 'da_duyet')
                ->where(function ($q) use ($catProductIds) {
                    $q->whereIn('cat_product_id', $catProductIds)
                    ->orWhere('name', 'LIKE', '%điều trị ung thư%');
                });
            // Lưu ID và trạng thái cũ để sau này khôi phục
            $restoreStatuses = array();
            $query->select('id', 'slug', 'status_product')
                ->chunk(500, function ($products) use (&$restoreStatuses) {
                    foreach ($products as $product) {
                        $restoreStatuses[$product->id] = $product->status_product;

                        Cache::forget('duoctot_product_guest_' . $product->slug);
                        Cache::forget('duoctot_product_login_' . $product->slug);
                    }
                });
            // Lưu danh sách ID và trạng thái cũ vào file JSON
            $file = storage_path('app/restore_product_statuses4.json');
            file_put_contents(
                $file,
                json_encode($restoreStatuses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );
            // Chỉ cập nhật các ID vừa lưu
            if (!empty($restoreStatuses)) {
                ProductModel::whereIn('id', array_keys($restoreStatuses))
                    ->update(array('status_product' => 'sp_an'));
            }
            return 'Đã ẩn ' . count($restoreStatuses) .
                ' sản phẩm. Đã lưu ID và trạng thái cũ tại storage/app/restore_product_statuses4.json';
        }
        else if ($request->gia_0ncc) {
            $idNCC0Product = 1144150836;
            $products = ProductModel::where('user_id', $idNCC0Product)->get();
            foreach ($products as $product) {
                $slug = $product->slug;
            }
            ProductModel::where('user_id', $idNCC0Product)->update([
                'show_price' => '2'
            ]);
            return 'giá 0d thành công';
        }else if ($request->khoi_phuc2file) {

    // Hai file lưu trạng thái cũ
    $files = array(
        storage_path('app/restore_product_statuses1.json'),
        storage_path('app/restore_product_statuses.json')
    );

    $restoreStatuses = array();

    // Đọc và gộp dữ liệu từ hai file
    foreach ($files as $file) {

        if (!file_exists($file)) {
            return 'Không tìm thấy file: ' . basename($file);
        }

        $data = json_decode(file_get_contents($file), true);

        if (!is_array($data)) {
            return 'Dữ liệu JSON không hợp lệ tại file: ' . basename($file);
        }

        // Gộp danh sách ID và trạng thái
        $restoreStatuses = array_merge($restoreStatuses, $data);
    }

    if (empty($restoreStatuses)) {
        return 'Danh sách khôi phục không có dữ liệu!';
    }

    // Chỉ chấp nhận các trạng thái hợp lệ
    $validStatuses = array('da_duyet', 'tu_choi');
    $restoreStatuses = array_filter($restoreStatuses, function ($status) use ($validStatuses) {
        return in_array($status, $validStatuses);
    });

    if (empty($restoreStatuses)) {
        return 'Không có trạng thái hợp lệ để khôi phục!';
    }

    $count = 0;

    // Cập nhật từng nhóm 500 sản phẩm
    foreach (array_chunk($restoreStatuses, 500, true) as $chunk) {

        $case = 'CASE id ';
        $ids = array();

        foreach ($chunk as $id => $status) {

            $id = (int) $id;

            if ($id <= 0) {
                continue;
            }

            $case .= 'WHEN ' . $id . " THEN '" . $status . "' ";

            $ids[] = $id;
        }

        if (empty($ids)) {
            continue;
        }

        $case .= 'ELSE status_product END';

        // Lấy slug để xóa cache
        $products = DB::table('products')
            ->select('slug')
            ->whereIn('id', $ids)
            ->get();

        // Khôi phục trạng thái sản phẩm
        DB::table('products')
            ->whereIn('id', $ids)
            ->update(array(
                'status_product' => DB::raw($case)
            ));

        // Xóa cache sản phẩm
        foreach ($products as $product) {

            if (!empty($product->slug)) {
                Cache::forget('duoctot_product_guest_' . $product->slug);
                Cache::forget('duoctot_product_login_' . $product->slug);
            }
        }

        $count += count($ids);
    }

    return 'Đã khôi phục trạng thái sản phẩm thành công cho ' . $count . ' ID từ 2 file JSON!';
}
        else if ($request->khoi_phuc) {
            $file = storage_path('app/restore_product_statuses.json');

if (!file_exists($file)) {
    return 'Không tìm thấy file lưu trạng thái cũ!';
}

$restoreStatuses = json_decode(file_get_contents($file), true);

if (empty($restoreStatuses) || !is_array($restoreStatuses)) {
    return 'Danh sách khôi phục không hợp lệ!';
}

$count = 0;

foreach (array_chunk($restoreStatuses, 500, true) as $chunk) {

    $case = 'CASE id ';

    foreach ($chunk as $id => $status) {
        if (!in_array($status, array('da_duyet', 'tu_choi'))) {
            continue;
        }

        $case .= 'WHEN ' . (int) $id . " THEN '" . $status . "' ";
    }

    $case .= 'ELSE status_product END';

    $ids = array_map('intval', array_keys($chunk));

    // Cập nhật dữ liệu
    DB::table('products')->whereIn('id', $ids)->update(array(
        'status_product' => DB::raw($case),
        'show_price' => 2,
        'prescription_drug' => 1,
        'hidden_cart' => 1
    ));

    // Xóa cache sản phẩm
    $products = DB::table('products')
        ->select('slug')
        ->whereIn('id', $ids)
        ->get();

    foreach ($products as $product) {
        if ($product->slug) {
            Cache::forget('duoctot_product_guest_' . $product->slug);
            Cache::forget('duoctot_product_login_' . $product->slug);
        }
    }

    $count += count($ids);
}

return 'Đã khôi phục trạng thái và cập nhật 3 cột cho ' . $count . ' sản phẩm thành công!';
        }
        else if ($request->thay_image) {
            $start = 178;
            $end = 813;
            $table = 'post';
            $contentColumn = 'content';
            $imageColumn = 'image';
            $domain = 'https://duoctot.com';
            // Đặt true để LƯU THẬT vào DB, để false để chỉ xem trước (không lưu)
            $apply = $request->apply ? true : false;
            $rows = DB::table($table)
                ->whereBetween('id', [$start, $end])
                ->select('id', $contentColumn, $imageColumn)
                ->orderBy('id')
                ->get();
            $logLines = [];
            $countChanged = 0;
            $countSkippedNoImage = 0;
            $countSkippedZeroImg = 0;
            $countSkippedMultiImg = 0;
            $countSkippedSameAlready = 0;
            foreach ($rows as $row) {
                $id = $row->id;
                $content = $row->{$contentColumn} ?? '';
                $imagePath = $row->{$imageColumn} ?? '';
                if (empty($imagePath)) {
                    $countSkippedNoImage++;
                    continue;
                }
                if (empty($content)) {
                    $countSkippedZeroImg++;
                    continue;
                }
                // Đếm số thẻ <img> trong content
                preg_match_all('/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches);
                $imgCount = count($matches[0]);
                if ($imgCount === 0) {
                    $countSkippedZeroImg++;
                    continue;
                }
                if ($imgCount > 1) {
                    $countSkippedMultiImg++;
                    continue;
                }
                // Chỉ có đúng 1 ảnh -> lấy src hiện tại
                $oldSrc = $matches[1][0];
                // Xây link mới: full URL = domain + path (path trong cột image)
                $normalizedPath = '/' . ltrim($imagePath, '/');
                $newSrc = $domain . $normalizedPath;
                if ($oldSrc === $newSrc) {
                    $countSkippedSameAlready++;
                    continue;
                }
                // Thay src cũ bằng src mới trong content
                $oldImgTag = $matches[0][0];
                $newImgTag = str_replace($oldSrc, $newSrc, $oldImgTag);
                $newContent = str_replace($oldImgTag, $newImgTag, $content);
                $logLines[] = "ID {$id} | OLD: {$oldSrc} | NEW: {$newSrc}";
                $countChanged++;
                if ($apply) {
                    DB::table($table)->where('id', $id)->update([$contentColumn => $newContent]);
                }
            }
            return response()->json([
                'mode' => $apply ? 'APPLIED (đã lưu vào DB)' : 'PREVIEW (chưa lưu, thêm ?apply=1 để lưu thật)',
                'total_rows_scanned' => $rows->count(),
                'will_change_or_changed' => $countChanged,
                'skipped_no_image_column' => $countSkippedNoImage,
                'skipped_zero_img_in_content' => $countSkippedZeroImg,
                'skipped_multi_img_in_content' => $countSkippedMultiImg,
                'skipped_already_same' => $countSkippedSameAlready,
                'detail' => $logLines,
            ]);
        }
        else if($request->shop){
            // add comment shop
            $comments = CommentModel::select('id', 'shop_id')->get()->groupBy('shop_id');
            $users = UsersModel::where('user_type_id','=',9)->pluck('user_id');
            $names = ['Đinh Văn Lượng', 'Duy Điều', 'Trần Thanh Sang', 'Lê Văn Sơn', 'Văn Thạch'];
            $phones = ['0936766560', '0988776655', '0911223344', '0977888999', '0909000001'];
            $contents = [
                'Cảm ơn sản phẩm của Shop, tôi đã dùng và thấy tốt',
                'Đã nhận hàng và dùng ổn Shop tư vấn nhiệt tình',
                'Dịch vụ giao hàng chu đáo',
                'Dịch vụ quá tốt có tư vấn miễn phí qua app Tdoctor',
                'Sản phẩm tốt. Cám ơn đã phân phối'
            ];
            $ratings = [4, 5, 5, 4, 5];
            $created_at = ['2020-04-24 00:00:00', '2023-06-15 00:00:00', '2022-01-05 00:00:00', '2024-07-09 00:00:00', '2022-09-14 00:00:00'];
            foreach ($users as $userId) {
                // Nếu shop này CHƯA có comment thì mới thêm
                    for ($i = 0; $i < 5; $i++) {
                        $params = [
                            'fullname'   => $names[$i],
                            'user_id'    => '',
                            'phone'      => $phones[$i],
                            'content'    => $contents[$i],
                            'rating'     => $ratings[$i],
                            'parent_id'  => 0,
                            'shop_id' => $userId,
                            'created_at' => $created_at[$i]
                        ];
                        (new CommentModel)->saveItem($params, ['task' => 'add-item']);
                    }
            }
            return 'Đã thêm 5 comment cho các Shop chưa có comment';
        }else{
            try {
                DB::beginTransaction();
                $affiliates = AffiliateModel::with('userRef')->select('id', 'code_ref', 'user_id', 'info_user')->get();
                foreach ($affiliates as $affiliate) {
                    $fullname = $affiliate->userRef ? $affiliate->userRef->fullname : '';
                    $phone = $affiliate->userRef ? $affiliate->userRef->phone : '';
                    $email = $affiliate->userRef ? $affiliate->userRef->email : '';
                    $infoUser = implode(' ', [
                        $fullname,
                        $phone,
                        $email
                    ]);
                    AffiliateModel::where('id', $affiliate['id'])->update(['info_user' => $infoUser]);
                }
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Cập nhật info user affiliate thành công']);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }

        // add infomation for table order_product
        // $listOrders = OrderModel::all();
        // try {
        //     foreach ($listOrders as $order) {
        //         foreach ($order['info_product'] as $product) {
        //             $paramsOrderProduct['order_id'] = $order['id']??'';
        //             $paramsOrderProduct['product_id'] = $product['product_id']??'';
        //             $paramsOrderProduct['code_order'] = $order['code_order']??'';
        //             $paramsOrderProduct['status_order'] = $order['status_order']??'dangXuLy';
        //             $paramsOrderProduct['quantity'] = $product['quantity']??0;
        //             $paramsOrderProduct['price'] = $product['price']?? 0;
        //             $paramsOrderProduct['unit'] = $product['unit_id']??'';
        //             $paramsOrderProduct['code_ref'] = $product['codeRef']??'';
        //             (new OrderProductModel)->saveItem($paramsOrderProduct, ['task' => 'add-item']);
        //         }
        //     }
        //     return "Thêm dữ liệu vào order_product ok!";
        // } catch (\Exception $e) {
        //     return "Đã xảy ra lỗi khi thêm dữ liệu vào cơ sở dữ liệu: " . $e->getMessage();
        // }

        //validate data nha thuoc len database mytable ở local
        // $userNeedAdd = MyTableModel::all();
        // foreach ($userNeedAdd as $record) {
        //     if (isset($record->D) && $record->D !== null) {
        //         if (strpos($record->D, '0') !== 0) {
        //             $record->D = '0' . $record->D;
        //         }
        //     }
        //     $record->save();
        // }
        // return 'ok';
        //add lên bảng user
        //$userNeedAdd = MyTableModel::orderBy('A')->skip(3000)->take(1000)->get();
        // $userNeedAdd = MyTableModel::orderBy('A')->take(173)->get();
        // $count = 1;
        // try {
        //     $successCount = 0;
        //     $failureCount = 0;
        //     $maxRecords = 173; // Giới hạn số bản ghi tối đa cần thêm
        //     foreach ($userNeedAdd as $val) {
        //         if ($successCount >= $maxRecords) {
        //             break; 
        //         }
        //         $params = [
        //             'domain_register' => 'shop.tdoctor.vn',
        //             'fullname' => $val['C'],
        //             'phone' => $val['D'],
        //             'password' => 1234567,
        //             'province_id' => $val['E'],
        //             'district_id' => '',
        //             'user_type_id' => $val['F'],
        //             'gender' => 3,
        //             'paid' => 1,
        //             'type_account'=>'code_import',
        //             'details' => [
        //                 'member_id' => $val['A'],
        //                 'province_id' => $val['E'],
        //                 'district_id' => '',
        //                 'ward_id' => '',
        //                 'address' => $val['B'],
        //                 'sell_area' => 0,
        //                 'tax_code' => '',
        //                 'person_represent' => '',
        //                 'map' => $val['G'],
        //                 'slug' => Str::slug($val['C']),
        //                 'image' => "/laravel-filemanager/fileUpload/nhathuoc/nhathuocmau" . $count . ".jpg",
        //             ]
        //         ];
        //         $count++;
        //         if ($count > 10) {
        //             $count = 1;
        //         }
        //         $currentIdUser = (new UsersModel())->saveItem($params, ['task' => 'register']);
        //         $userCurrent = UsersModel::select('user_id','fullname')->where('user_id', $currentIdUser)->first();
        //         $slugInName = Str::slug($userCurrent['fullname']);
        //         $codeRef = 'T'. $userCurrent['user_id'];
        //         UsersModel::where('user_id', $currentIdUser)->update(['slug' => $slugInName,'codeRef' => $codeRef]);
        //         if ($currentIdUser) {
        //             //$currentIdDelete = UserValuesModel::where('user_id', $currentIdUser)->delete();
        //             foreach ($params['details'] as $key => $value) {
        //                 $paramsUserValue = [
        //                     'user_id' => $currentIdUser,
        //                     'user_field' => $key,
        //                     'value' => $value
        //                 ];
        //                 UserValuesModel::insert((new UsersModel())->prepareParams($paramsUserValue));
        //             }
        //             echo "Thêm người dùng thành công: " . $val['A'] . "<br>";
        //             $successCount++;
        //         } else {
        //             echo "Thêm người dùng thất bại: " . $val['A'] . "<br>";
        //             $failureCount++;
        //         }
        //     }
        //     return "Thêm dữ liệu thành công! Số bản ghi thành công: $successCount, Số bản ghi thất bại: $failureCount.";
        // } catch (\Exception $e) {
        //     return "Đã xảy ra lỗi khi thêm dữ liệu vào cơ sở dữ liệu: " . $e->getMessage();
        // }        
        // return 1;
        
    }
}
