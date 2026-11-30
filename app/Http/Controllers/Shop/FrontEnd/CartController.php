<?php

namespace App\Http\Controllers\Shop\FrontEnd;

use Illuminate\Http\Request;
use Session;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Shop\FrontEnd\ShopFrontEndController;
use App\Model\Shop\CatProductModel;
use App\Model\Shop\ProductModel;
use App\Model\Shop\ProvinceModel;
use App\Model\Shop\DistrictModel;
use App\Model\Shop\WardModel;
use App\Model\Shop\UsersModel;
use App\Model\Shop\WarehouseModel;
class CartController extends ShopFrontEndController
{
    public function __construct()
    {
        $this->controllerName     = 'cart';
        $this->pathViewController = "$this->moduleName.pages.$this->controllerName.";
        $this->pageTitle          = 'Giỏ hàng';
        parent::__construct();

    }
    public function view(Request $request)
    {
        $params['user_sell'] = intval($request->user_sell);
        $session = $request->session();
        $user = [];
        $details =[];
        if ($session->has('user')){
            $user = (new UsersModel())->getItem(['user_id'=>$session->get('user.user_id')],['task' => 'get-item']);
            $details = $user->detailValues->pluck('value','user_field')->toArray()??[];
        }
        $itemsProvince = (new ProvinceModel())->listItems(null,['task'=>'admin-list-items-in-selectbox']);
        $params['province_id'] = (isset($details['province_id']) && ($details['province_id']!=0))?$details['province_id']:((isset($user->province_id) && ($user->province_id != 0)) ? $user->province_id:0);
        $itemsDistrict = [];
        if ($params['province_id']  != 0){
            $itemsDistrict = (new DistrictModel())->listItems(['parentID' => $params['province_id']],['task'=>'admin-list-items-in-selectbox']);
        }
        $params['district_id'] = (isset($details['district_id']) && ($details['district_id'] != 0))?$details['district_id']:((isset($user->district_id) && ($user->district_id != 0)) ? $user->district_id:0);
        $itemsWard = [];
        if ($params['district_id']  != 0){
            $itemsWard = (new WardModel())->listItems(['parentID' => $params['district_id']],['task'=>'admin-list-items-in-selectbox']);
        }
        // if (!$session->has("cart." . $params['user_sell']) && isset($_COOKIE['cart'])){
        //     $cart = json_decode($_COOKIE['cart'], true);
        //     $session->put("cart", $cart);
        // }
        // $item = $session->has("cart." . $params['user_sell'])?$session->get("cart." . $params['user_sell']):[];
        $cart = $this->getCartData($request);
        $item = isset($cart[$params['user_sell']])
        ? $cart[$params['user_sell']]
        : [];
        $itemsStore = (new WarehouseModel())->listItems(['user_id'=>$params['user_sell']],['task' => 'frontend-list-items']);
        return view($this->pathViewController . 'view',
               compact('item','user','itemsProvince' ,'itemsDistrict','itemsWard','details','itemsStore'));
    }
    public function cartFull(Request $request)
    {

        return view($this->pathViewController . 'cart_full');
    }


    // public function addproduct(Request $request)
    // {
    //     $id = intval($request->product_id);
    //     $quantity = intval($request->quantity);
    //     $user_sell = intval($request->user_sell);
    //     $unitId = intval($request->unit_id);
    //     $codeRef = $request->codeRef ?? '';
    //     $product = ProductModel::find($id);
    //     $priceCurrent = $product->price;
    //     if($product->unit_id != $unitId){
    //         if(!empty($product->list_prices)){
    //             foreach($product->list_prices as $unitPrice){
    //                 if($unitId == $unitPrice['unit_id']){
    //                     $priceCurrent = $unitPrice['price'];
    //                     break;
    //                 }
    //             }
    //         }
    //     }
    //     $image = $product->image;
    //     $cart = $request->session()->has('cart')?$request->session()->get('cart'):[];
    //     if (!isset($cart[$user_sell]))  {
    //         $cart[$user_sell]['user_sell'] = $user_sell;
    //         $cart[$user_sell]['name'] = (new UsersModel())->getItem(['user_id'=>$user_sell],['task'=>'get-item'])->fullname;
    //         $cart[$user_sell]['total_product'] = 0;
    //         $cart[$user_sell]['total']=0;
    //     }
    //     $cart[$user_sell]['total_product'] += $quantity;
    //     if (isset($cart[$user_sell]['product'][$id])){
    //         $cart[$user_sell]['product'][$id]['quantity'] += $quantity;
    //         $cart[$user_sell]['total'] =  $cart[$user_sell]['total'] -  $cart[$user_sell]['product'][$id]['total_money'] +  $priceCurrent * $quantity;
    //         $cart[$user_sell]['product'][$id]['total_money'] = $priceCurrent * $quantity;
    //     }else{
    //         $cart[$user_sell]['product'][$id] = [
    //             'product_id' => $id,
    //             'name' => $product->name,
    //             'price' => $priceCurrent,
    //             'total_money' => $priceCurrent * $quantity,
    //             'quantity' => $quantity,
    //             'image' => $image,
    //             'unit_id' => $unitId,
    //             'codeRef'=>$codeRef,
    //         ];
    //         $cart[$user_sell]['total'] += $priceCurrent * $quantity;
    //     }
    //     $request->session()->put('cart', $cart);
    //     setcookie("cart", json_encode($cart),time() + config('myconfig.time_cookie'), "/", $_SERVER['SERVER_NAME']);
    //     $result = [
    //         'message' => "Đã thêm sản phẩm thành công"
    //     ];
    //     $itemsCart = $cart;

    //     return view("$this->moduleName.templates.menu_cart",compact('itemsCart'));
    //    // return response()->json($result, 200);
    // }
    public function addproduct(Request $request)
    {
        $id = intval($request->product_id);
        $quantity = intval($request->quantity);
        $user_sell = intval($request->user_sell);
        $unitId = intval($request->unit_id);
        $codeRef = $request->codeRef ?? '';
        if ($id <= 0 || $quantity <= 0 || $user_sell <= 0) {
            return redirect()->back();
        }
        $product = ProductModel::find($id);
        if (!$product) {
            return redirect()->back();
        }
        $priceCurrent = $product->price;
        if ($product->unit_id != $unitId && !empty($product->list_prices)) {
            foreach ($product->list_prices as $unitPrice) {
                if ($unitId == $unitPrice['unit_id']) {
                    $priceCurrent = $unitPrice['price'];
                    break;
                }
            }
        }
        $image = $product->image;
        // Lấy giỏ hàng từ session hoặc cookie
        $cart = $this->getCartData($request);

        if (!isset($cart[$user_sell])) {
            $user = (new UsersModel())->getItem(
                ['user_id' => $user_sell],
                ['task' => 'get-item']
            );
            $cart[$user_sell] = [
                'user_sell' => $user_sell,
                'name' => $user ? $user->fullname : '',
                'total_product' => 0,
                'total' => 0,
                'product' => []
            ];
        }
        if (!isset($cart[$user_sell]['product'])) {
            $cart[$user_sell]['product'] = [];
        }
        if (!isset($cart[$user_sell]['total_product'])) {
            $cart[$user_sell]['total_product'] = 0;
        }
        if (!isset($cart[$user_sell]['total'])) {
            $cart[$user_sell]['total'] = 0;
        }
        // Thêm hoặc cập nhật sản phẩm
        if (isset($cart[$user_sell]['product'][$id])) {
            $oldProduct = $cart[$user_sell]['product'][$id];
            $newQuantity = $oldProduct['quantity'] + $quantity;
            $oldTotalMoney = $oldProduct['total_money'];
            $newTotalMoney = $priceCurrent * $newQuantity;
            $cart[$user_sell]['product'][$id]['quantity'] = $newQuantity;
            $cart[$user_sell]['product'][$id]['price'] = $priceCurrent;
            $cart[$user_sell]['product'][$id]['total_money'] = $newTotalMoney;
            $cart[$user_sell]['product'][$id]['unit_id'] = $unitId;
            $cart[$user_sell]['product'][$id]['codeRef'] = $codeRef;
            $cart[$user_sell]['total'] =
            $cart[$user_sell]['total'] - $oldTotalMoney + $newTotalMoney;
        } else {
            $totalMoney = $priceCurrent * $quantity;
            $cart[$user_sell]['product'][$id] = [
                'product_id' => $id,
                'name' => $product->name,
                'price' => $priceCurrent,
                'total_money' => $totalMoney,
                'quantity' => $quantity,
                'image' => $image,
                'unit_id' => $unitId,
                'codeRef' => $codeRef,
            ];
            $cart[$user_sell]['total'] += $totalMoney;
        }
        $cart[$user_sell]['total_product'] += $quantity;
        // Lưu đồng thời session và cookie
        $this->saveCartData($request, $cart);
        $itemsCart = $cart;
        return view("$this->moduleName.templates.menu_cart", compact('itemsCart'));
    }
    // public function changeQuatity(Request $request)
    // {
    //     $id = intval($request->id);
    //     $quantity = intval($request->quantity);
    //     $user_sell = intval($request->user_sell);
    //     $cart = $request->session()->get('cart');
    //     //$cart[$user_sell]['total_product'] = $cart[$user_sell]['total_product'] - $cart[$user_sell]['product'][$id]['quantity'] +  $quantity;
    //     if (isset($cart[$user_sell]['product'][$id]['quantity'])) {
    //         $cart[$user_sell]['total_product'] = $cart[$user_sell]['total_product'] - $cart[$user_sell]['product'][$id]['quantity'] + $quantity;
    //     }
    //     $cart[$user_sell]['product'][$id]['quantity'] =  $quantity;
    //     $cart[$user_sell]['total'] =   $cart[$user_sell]['total']  -  $cart[$user_sell]['product'][$id]['total_money'] + $cart[$user_sell]['product'][$id]['price'] * $quantity;
    //     $cart[$user_sell]['product'][$id]['total_money'] = $cart[$user_sell]['product'][$id]['price'] * $quantity;
    //     $request->session()->put('cart', $cart);
    //     setcookie("cart", json_encode($cart), time() + config('myconfig.time_cookie'), "/", $_SERVER['SERVER_NAME']);
    //     return response()->json($cart[$user_sell], 200);
    //     //    $result = array(
    //     //       'test'=>$cart[$user_sell]
    //     //    );
    //     //    return response()->json($result, 200);
    // }

    public function changeQuatity(Request $request)
    {
        $id = intval($request->id);
        $quantity = intval($request->quantity);
        $user_sell = intval($request->user_sell);
        if ($id <= 0 || $user_sell <= 0 || $quantity <= 0) {
            return response()->json(['error' => 'Dữ liệu không hợp lệ'], 400);
        }
        // Lấy dữ liệu từ session hoặc cookie
        $cart = $this->getCartData($request);
        if (!isset($cart[$user_sell]['product'][$id])) {
            return response()->json(['error' => 'Không tìm thấy sản phẩm trong giỏ hàng'], 404);
        }
        $product = $cart[$user_sell]['product'][$id];
        $oldQuantity = $product['quantity'];
        $oldTotalMoney = $product['total_money'];
        $newTotalMoney = $product['price'] * $quantity;
        // Cập nhật số lượng
        $cart[$user_sell]['product'][$id]['quantity'] = $quantity;
        // Cập nhật tổng số lượng
        $cart[$user_sell]['total_product'] =
        $cart[$user_sell]['total_product'] - $oldQuantity + $quantity;
        // Cập nhật tổng tiền
        $cart[$user_sell]['total'] =
        $cart[$user_sell]['total'] - $oldTotalMoney + $newTotalMoney;
        // Cập nhật thành tiền sản phẩm
        $cart[$user_sell]['product'][$id]['total_money'] = $newTotalMoney;
        // Lưu đồng thời session và cookie
        $this->saveCartData($request, $cart);
        return response()->json($cart[$user_sell], 200);
    }
    // public function delete(Request $request)
    // {
    //     $cart = $request->session()->get('cart');
    //     $id = intval($request->id);
    //     $user_sell = intval($request->user_sell);
    //     $product = $cart[$user_sell]['product'][$id];
    //     $cart[$user_sell]['total_product'] =    $cart[$user_sell]['total_product'] - $product['quantity'];
    //     $cart[$user_sell]['total'] =    $cart[$user_sell]['total'] - $product['total_money'];
    //     unset($cart[$user_sell]['product'][$id]);
    //     if (count($cart[$user_sell]['product']) == 0){
    //         unset($cart[$user_sell]);
    //     }
    //     $request->session()->put('cart', $cart);

    //     if (empty($cart)){
    //         setcookie("cart",null, time() -3600, "/", $_SERVER['SERVER_NAME']);
    //     }else{
    //         setcookie("cart", json_encode($cart), time() + config('myconfig.time_cookie'), "/", $_SERVER['SERVER_NAME']);
    //     }
    //     return redirect()->back();
    //     $result = [
    //         'redirect_url' =>route("fe.product.viewcart",['user_sell' => $user_sell]),
    //     ];
    //     return response()->json($result, 200);
    // }

    public function delete(Request $request)
    {
        $id = intval($request->id);
        $user_sell = intval($request->user_sell);
        // Lấy giỏ hàng từ session
        $cart = $request->session()->get('cart', []);
        // Lấy giỏ hàng từ cookie dự phòng
        $cookieCart = json_decode($request->cookie('cart', ''), true);
        if (!is_array($cart)) {
            $cart = [];
        }
        if (!is_array($cookieCart)) {
            $cookieCart = [];
        }
        // Kiểm tra sản phẩm trong session
        if (
            !isset($cart[$user_sell]['product'][$id]) &&
            isset($cookieCart[$user_sell]['product'][$id])
        ) {
            // Session không có sản phẩm thì khôi phục từ cookie
            $cart[$user_sell] = $cookieCart[$user_sell];
        }
        // Nếu cả session và cookie đều không có sản phẩm
        if (!isset($cart[$user_sell]['product'][$id])) {
            return redirect()->back();
        }
        // Lấy thông tin sản phẩm cần xóa
        $product = $cart[$user_sell]['product'][$id];
        // Cập nhật tổng số lượng và tổng tiền
        $cart[$user_sell]['total_product'] -= $product['quantity'];
        $cart[$user_sell]['total'] -= $product['total_money'];
        // Xóa sản phẩm
        unset($cart[$user_sell]['product'][$id]);
        // Nếu người bán không còn sản phẩm thì xóa người bán khỏi giỏ
        if (empty($cart[$user_sell]['product'])) {
            unset($cart[$user_sell]);
        }
        // Lưu lại session
        $request->session()->put('cart', $cart);
        // Đồng bộ cookie
        if (empty($cart)) {
            setcookie("cart", "", time() - 3600, "/", $_SERVER['SERVER_NAME']);
        } else {
            setcookie(
                "cart",
                json_encode($cart),
                time() + config('myconfig.time_cookie'),
                "/",
                $_SERVER['SERVER_NAME']
            );
        }
        return redirect()->back();
    }

    /**
     * Lấy giỏ hàng từ session và cookie.
     * Ưu tiên dữ liệu session, dùng cookie để khôi phục phần còn thiếu.
     */
    private function getCartData(Request $request)
    {
        $sessionCart = $request->session()->get('cart', []);
        $cookieCart = json_decode($request->cookie('cart', ''), true);
        if (!is_array($sessionCart)) {
            $sessionCart = [];
        }
        if (!is_array($cookieCart)) {
            $cookieCart = [];
        }
        $cart = array_replace($cookieCart, $sessionCart);
        // Đồng bộ lại session sau khi khôi phục từ cookie
        $request->session()->put('cart', $cart);
        return $cart;
    }
    /**
     * Lưu giỏ hàng đồng thời vào session và cookie.
     */
    private function saveCartData(Request $request, $cart)
    {
        $request->session()->put('cart', $cart);
        if (empty($cart)) {
            setcookie(
                "cart",
                "",
                time() - 3600,
                "/",
                $_SERVER['SERVER_NAME']
            );
        } else {
            setcookie(
                "cart",
                json_encode($cart),
                time() + config('myconfig.time_cookie'),
                "/",
                $_SERVER['SERVER_NAME']
            );
        }
    }
}
